<?php

namespace App\Http\Controllers\Farmacia;

use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\DetalleVenta;
use App\Models\MedicamentoCatalogo;
use App\Models\MedicamentoLote;
use App\Models\Receta;
use App\Models\VentaMedicamento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DespachoController extends Controller
{
    public function index(Request $request): View
    {
        $query = Receta::with([
            'consulta.cita.paciente',
            'medico',
            'detalles.medicamento',
        ])->orderByDesc('fecha_emision');

        if ($request->filled('estado')) {
            $query->where('estado_despacho', $request->estado);
        } else {
            // Por defecto mostrar pendientes y parciales
            $query->whereIn('estado_despacho', ['pendiente', 'parcial']);
        }

        if ($request->filled('buscar')) {
            $query->whereHas('consulta.cita.paciente', function ($q) use ($request) {
                $q->where('nombres', 'like', '%' . $request->buscar . '%')
                    ->orWhere('apellidos', 'like', '%' . $request->buscar . '%')
                    ->orWhere('ci', 'like', '%' . $request->buscar . '%');
            });
        }

        $recetas = $query->paginate(15)->withQueryString();

        return view('farmacia.despacho.index', compact('recetas'));
    }

    public function show(Receta $receta): View
    {
        $receta->load([
            'consulta.cita.paciente',
            'medico',
            'detalles.medicamento',
        ]);

        // Para cada medicamento de la receta, buscar lotes disponibles (FIFO)
        $lotesDisponibles = [];
        foreach ($receta->detalles as $detalle) {
            $catalogo = MedicamentoCatalogo::where('nombre', 'like', '%' . $detalle->medicamento->nombre . '%')
                ->first();

            if ($catalogo) {
                $lotesDisponibles[$detalle->id] = MedicamentoLote::where('catalogo_id', $catalogo->id)
                    ->disponibles()
                    ->get();
            } else {
                $lotesDisponibles[$detalle->id] = collect();
            }
        }

        return view('farmacia.despacho.show', compact('receta', 'lotesDisponibles'));
    }

    public function marcarExterno(Receta $receta): RedirectResponse
    {
        if (! in_array($receta->estado_despacho, ['pendiente', 'parcial'])) {
            return back()->with('error', 'Esta receta no puede marcarse como retirada externamente.');
        }

        $receta->update(['estado_despacho' => 'externo']);

        Auditoria::registrar(
            'externo',
            'farmacia',
            "Receta #{$receta->id} marcada como retirada en farmacia externa"
        );

        return back()->with('success', 'Receta marcada como retirada externamente.');
    }

    public function entregar(Request $request, Receta $receta): RedirectResponse
    {
        $request->validate([
            'detalles' => 'required|array',
            'detalles.*.receta_detalle_id' => 'required|exists:receta_detalle,id',
            'detalles.*.cantidad_entregar' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request, $receta) {
            $receta->load(['consulta.cita', 'detalles.medicamento']);

            $totalVenta = 0;
            $itemsVenta = [];
            $alertas = []; // Para avisar si hubo problemas FIFO

            foreach ($request->detalles as $item) {
                if ($item['cantidad_entregar'] <= 0) continue;

                $detalle = $receta->detalles->firstWhere('id', $item['receta_detalle_id']);
                if (! $detalle) continue;

                $cantidadPendiente = $detalle->cantidad_prescrita - $detalle->cantidad_entregada;
                $cantidadEntregar = min((int) $item['cantidad_entregar'], $cantidadPendiente);

                if ($cantidadEntregar <= 0) continue;

                // Buscar lotes FIFO (más próximo a vencer primero)
                $lotes = MedicamentoLote::where('catalogo_id', $detalle->medicamento_id)
                    ->where('stock_disponible', '>', 0)
                    ->where('activo', true)
                    ->orderByRaw('fecha_vencimiento IS NULL ASC') // los que tienen fecha primero
                    ->orderBy('fecha_vencimiento', 'asc') // más próximo a vencer primero
                    ->get();

                $stockTotal = $lotes->sum('stock_disponible');

                if ($stockTotal < $cantidadEntregar) {
                    $alertas[] = "Stock insuficiente para {$detalle->medicamento->nombre}: disponible {$stockTotal}, solicitado {$cantidadEntregar}";
                    $cantidadEntregar = $stockTotal; // entregar lo que hay
                }

                if ($cantidadEntregar <= 0) continue;

                // Descontar FIFO automáticamente
                $cantidadRestante = $cantidadEntregar;
                $precioVentaUnitario = $detalle->medicamento->precio_venta;
                $lotesUsados = [];

                foreach ($lotes as $lote) {
                    if ($cantidadRestante <= 0) break;

                    $descontar = min($cantidadRestante, $lote->stock_disponible);

                    // Verificar si este lote ya venció — alertar pero igual despachar (decisión humana)
                    if ($lote->fecha_vencimiento && $lote->fecha_vencimiento->isPast()) {
                        $alertas[] = "⚠ ATENCIÓN: Se despachó del lote vencido ({$lote->fecha_vencimiento->format('d/m/Y')}) de {$detalle->medicamento->nombre}. Verifique físicamente.";
                    }

                    $lote->decrement('stock_disponible', $descontar);
                    $cantidadRestante -= $descontar;
                    $lotesUsados[] = "Lote {$lote->numero_lote} vence {$lote->fecha_vencimiento?->format('d/m/Y')}";
                }

                $detalle->registrarEntrega($cantidadEntregar);

                $subtotal = $cantidadEntregar * $precioVentaUnitario;
                $totalVenta += $subtotal;

                $itemsVenta[] = [
                    'receta_detalle_id' => $detalle->id,
                    'catalogo_id' => $detalle->medicamento_id,
                    'cantidad' => $cantidadEntregar,
                    'precio_unitario' => $precioVentaUnitario,
                    'subtotal' => $subtotal,
                    'lotes_usados' => implode(', ', $lotesUsados),
                ];
            }

            if (! empty($itemsVenta) && $totalVenta > 0) {
                $venta = VentaMedicamento::create([
                    'paciente_id' => $receta->consulta->cita->paciente_id,
                    'receta_id' => $receta->id,
                    'fecha_venta' => now()->toDateString(),
                    'total' => $totalVenta,
                    'vendido_por' => Auth::id(),
                ]);

                foreach ($itemsVenta as $itemVenta) {
                    DetalleVenta::create([
                        'venta_id' => $venta->id,
                        'medicamento_id' => $itemVenta['catalogo_id'],
                        'receta_detalle_id' => $itemVenta['receta_detalle_id'],
                        'cantidad' => $itemVenta['cantidad'],
                        'precio_unitario' => $itemVenta['precio_unitario'],
                        'subtotal' => $itemVenta['subtotal'],
                    ]);
                }

                $venta->pagos()->create([
                    'pagable_type' => VentaMedicamento::class,
                    'pagable_id' => $venta->id,
                    'monto' => $totalVenta,
                    'metodo' => 'efectivo',
                    'estado' => 'pendiente',
                ]);
            }

            Auditoria::registrar(
                'despacho',
                'farmacia',
                "Despacho FIFO de receta #{$receta->id}. " . (! empty($alertas) ? "ALERTAS: " . implode(' | ', $alertas) : "Sin incidencias.")
            );

            // Guardar alertas en sesión para mostrarlas
            if (! empty($alertas)) {
                session()->flash('alertas_fifo', $alertas);
            }
        });

        return redirect()->route('farmacia.despacho.index')
            ->with('success', 'Despacho registrado correctamente (FIFO automático).');
    }
}
