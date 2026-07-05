<?php

namespace App\Http\Controllers\Farmacia;

use App\Http\Controllers\Controller;
use App\Models\MedicamentoCatalogo;
use App\Models\MedicamentoLote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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
