<?php

namespace App\Http\Controllers\Farmacia;

use App\Http\Controllers\Controller;
use App\Models\MedicamentoCatalogo;
use App\Models\MedicamentoLote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Auditoria;

class InventarioController extends Controller
{
    public function index(Request $request): View
    {
        $query = MedicamentoCatalogo::with(['lotes' => function ($q) {
            $q->where('activo', true)->orderBy('fecha_vencimiento');
        }])->activos();

        if ($request->filled('buscar')) {
            $query->where(function ($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->buscar . '%')
                    ->orWhere('concentracion', 'like', '%' . $request->buscar . '%')
                    ->orWhere('laboratorio', 'like', '%' . $request->buscar . '%');
            });
        }

        if ($request->filled('filtro')) {
            match ($request->filtro) {
                'stock_bajo' => $query->whereRaw('(
                    SELECT COALESCE(SUM(stock_disponible), 0)
                    FROM medicamento_lotes
                    WHERE catalogo_id = medicamento_catalogo.id AND activo = 1
                ) <= stock_minimo'),
                'por_vencer' => $query->whereHas(
                    'lotes',
                    fn($q) =>
                    $q->where('activo', true)
                        ->where('stock_disponible', '>', 0)
                        ->whereNotNull('fecha_vencimiento')
                        ->whereDate('fecha_vencimiento', '<=', now()->addDays(30))
                ),
                default => null,
            };
        }

        $medicamentos = $query->orderBy('nombre')->paginate(10)->withQueryString();

        $stats = [
            'total' => MedicamentoCatalogo::activos()->count(),
            'stock_bajo' => MedicamentoCatalogo::activos()->whereRaw('(
                SELECT COALESCE(SUM(stock_disponible), 0)
                FROM medicamento_lotes
                WHERE catalogo_id = medicamento_catalogo.id AND activo = 1
            ) <= stock_minimo')->count(),
            'por_vencer' => MedicamentoCatalogo::activos()->whereHas(
                'lotes',
                fn($q) =>
                $q->where('activo', true)
                    ->where('stock_disponible', '>', 0)
                    ->whereNotNull('fecha_vencimiento')
                    ->whereDate('fecha_vencimiento', '<=', now()->addDays(30))
            )->count(),
        ];

        return view('farmacia.inventario.index', compact('medicamentos', 'stats'));
    }

    /**
     * Vista para ajustar lotes (corregir despachos incorrectos).
     */
    public function ajustarLote(Request $request): \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'lote_origen_id' => 'required|exists:medicamento_lotes,id',
            'lote_destino_id' => 'required|exists:medicamento_lotes,id|different:lote_origen_id',
            'cantidad' => 'required|integer|min:1',
            'motivo' => 'required|string|max:500',
        ]);

        $loteOrigen = MedicamentoLote::findOrFail($request->lote_origen_id);
        $loteDestino = MedicamentoLote::findOrFail($request->lote_destino_id);

        // Verificar que son del mismo medicamento
        if ($loteOrigen->catalogo_id !== $loteDestino->catalogo_id) {
            return back()->with('error', 'Los lotes deben ser del mismo medicamento.');
        }

        // Verificar stock suficiente en destino para devolver
        if ($loteDestino->stock_disponible < $request->cantidad) {
            return back()->with('error', "El lote destino no tiene suficiente stock para el ajuste. Stock disponible: {$loteDestino->stock_disponible}");
        }

        DB::transaction(function () use ($request, $loteOrigen, $loteDestino) {
            // Se descuenta antes de devolver para que el total no suba a mitad del
            // ajuste y el observer de lotes no detecte un cruce de stock falso.

            // Descontar del lote destino (el que se usó incorrectamente)
            $loteDestino->decrement('stock_disponible', $request->cantidad);

            // Devolver stock al lote origen (el que debió usarse en FIFO)
            $loteOrigen->increment('stock_disponible', $request->cantidad);

            // Registrar el ajuste
            DB::table('ajustes_lote')->insert([
                'lote_origen_id' => $loteOrigen->id,
                'lote_destino_id' => $loteDestino->id,
                'cantidad' => $request->cantidad,
                'motivo' => $request->motivo,
                'registrado_por' => Auth::id() ?? 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            Auditoria::registrar(
                'ajuste_lote',
                'inventario',
                "Ajuste de {$request->cantidad} unidades del lote #{$loteDestino->id} → lote #{$loteOrigen->id}. Motivo: {$request->motivo}"
            );
        });

        return back()->with('success', 'Ajuste de lote registrado correctamente.');
    }

    public function edit(MedicamentoCatalogo $inventario): View
    {
        $inventario->load(['lotes' => fn($q) => $q->where('activo', true)->orderBy('fecha_vencimiento')]);

        return view('farmacia.inventario.edit', ['medicamento' => $inventario]);
    }

    public function update(Request $request, MedicamentoCatalogo $inventario): RedirectResponse
    {
        $data = $request->validate([
            'precio_venta' => 'required|numeric|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'activo' => 'boolean',
        ]);

        $inventario->update($data);

        return redirect()->route('farmacia.inventario.index')
            ->with('success', 'Medicamento actualizado.');
    }

    public function destroy(MedicamentoCatalogo $inventario): RedirectResponse
    {
        $inventario->update(['activo' => false]);

        return redirect()->route('farmacia.inventario.index')
            ->with('success', 'Medicamento desactivado.');
    }

    public function buscarMedicamentos(Request $request): \Illuminate\Http\JsonResponse
    {
        $query = trim($request->get('q', ''));

        if (mb_strlen($query) < 2) {
            return response()->json([]);
        }

        $medicamentos = MedicamentoCatalogo::activos()
            ->where('nombre', 'like', "%{$query}%")
            ->orderBy('nombre')
            ->take(10)
            ->get();

        return response()->json($medicamentos->map(fn($m) => [
            'id' => $m->id,
            'nombre' => $m->nombre_completo,
            'nombre_base' => $m->nombre,
            'concentracion' => $m->concentracion,
            'unidad' => $m->unidad,
            'laboratorio' => $m->laboratorio,
            'precio_venta' => $m->precio_venta,
        ]));
    }
}
