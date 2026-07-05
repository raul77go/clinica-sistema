<?php

namespace App\Http\Controllers\Farmacia;

use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\CompraMedicamento;
use App\Models\MedicamentoCatalogo;
use App\Models\MedicamentoLote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CompraController extends Controller
{
    public function index(): View
    {
        $compras = CompraMedicamento::with(['registradoPor', 'lotes.catalogo'])
            ->orderByDesc('fecha_compra')
            ->paginate(15);

        return view('farmacia.compras.index', compact('compras'));
    }

    public function create(): View
    {
        $numeroCompra = CompraMedicamento::generarNumeroCompra();

        return view('farmacia.compras.create', compact('numeroCompra'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'proveedor' => 'required|string|max:150',
            'numero_factura' => 'nullable|string|max:100',
            'fecha_compra' => 'required|date',
            'observaciones' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.nombre' => 'required|string|max:150',
            'items.*.concentracion' => 'nullable|string|max:50',
            'items.*.unidad' => 'required|string|max:50',
            'items.*.laboratorio' => 'nullable|string|max:100',
            'items.*.precio_compra' => 'required|numeric|min:0',
            'items.*.precio_venta' => 'required|numeric|min:0',
            'items.*.stock_minimo' => 'required|integer|min:0',
            'items.*.cantidad' => 'required|integer|min:1',
            'items.*.fecha_vencimiento' => 'nullable|date',
            'items.*.numero_lote' => 'nullable|string|max:100',
        ]);

        DB::transaction(function () use ($request) {
            $total = 0;

            $compra = CompraMedicamento::create([
                'proveedor' => $request->proveedor,
                'numero_factura' => $request->numero_factura,
                'fecha_compra' => $request->fecha_compra,
                'total' => 0, // se actualiza al final
                'registrado_por' => Auth::id(),
                'observaciones' => $request->observaciones,
            ]);

            foreach ($request->items as $item) {
                // Buscar o crear en el catálogo
                $catalogo = MedicamentoCatalogo::firstOrCreate(
                    [
                        'nombre' => $item['nombre'],
                        'concentracion' => $item['concentracion'] ?? null,
                        'laboratorio' => $item['laboratorio'] ?? null,
                    ],
                    [
                        'unidad' => $item['unidad'],
                        'precio_venta' => $item['precio_venta'],
                        'stock_minimo' => $item['stock_minimo'],
                        'activo' => true,
                    ]
                );

                // Actualizar precio de venta si cambió
                if ($catalogo->precio_venta != $item['precio_venta']) {
                    $catalogo->update(['precio_venta' => $item['precio_venta']]);
                }

                // Verificar si ya existe un lote con la misma fecha de vencimiento
                $loteExistente = null;
                if (! empty($item['fecha_vencimiento'])) {
                    $loteExistente = MedicamentoLote::where('catalogo_id', $catalogo->id)
                        ->where('fecha_vencimiento', $item['fecha_vencimiento'])
                        ->where('activo', true)
                        ->first();
                }

                if ($loteExistente) {
                    // Mismo lote: sumar stock
                    $loteExistente->stock_inicial += $item['cantidad'];
                    $loteExistente->stock_disponible += $item['cantidad'];
                    $loteExistente->save();
                    $subtotal = $item['cantidad'] * $item['precio_compra'];
                } else {
                    // Lote nuevo: crear registro separado (FIFO)
                    $subtotal = $item['cantidad'] * $item['precio_compra'];

                    MedicamentoLote::create([
                        'catalogo_id' => $catalogo->id,
                        'compra_id' => $compra->id,
                        'numero_lote' => $item['numero_lote'] ?? null,
                        'stock_inicial' => $item['cantidad'],
                        'stock_disponible' => $item['cantidad'],
                        'precio_compra' => $item['precio_compra'],
                        'fecha_vencimiento' => $item['fecha_vencimiento'] ?? null,
                        'activo' => true,
                    ]);
                }

                $total += $subtotal;

                // Registrar detalle de compra (para historial contable)
                \App\Models\DetalleCompra::create([
                    'compra_id' => $compra->id,
                    'medicamento_id' => $catalogo->id,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_compra'],
                    'subtotal' => $item['cantidad'] * $item['precio_compra'],
                    'fecha_vencimiento' => $item['fecha_vencimiento'] ?? null,
                ]);
            }

            $compra->update(['total' => $total]);

            Auditoria::registrar(
                'crear', 'compras',
                "Compra #{$compra->numero_factura} registrada. Proveedor: {$compra->proveedor}. Total: Bs. {$total}"
            );
        });

        return redirect()->route('farmacia.compras.index')
            ->with('success', 'Compra registrada. Los medicamentos fueron agregados al inventario automáticamente.');
    }

    public function show(CompraMedicamento $compra): View
    {
        $compra->load(['lotes.catalogo', 'registradoPor']);

        return view('farmacia.compras.show', compact('compra'));
    }
}