<?php

namespace App\Http\Controllers\Farmacia;

use App\Http\Controllers\Controller;
use App\Models\Pago;
use App\Models\VentaMedicamento;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CajaController extends Controller
{
    public function index(Request $request): View
    {
        // Ventas con pago pendiente
        $ventasPendientes = VentaMedicamento::with([
            'paciente',
            'receta.detalles.medicamento',
            'pagos' => fn($q) => $q->whereIn('estado', ['pendiente', 'rechazado'])
                ->orderByDesc('created_at'),
        ])
            ->whereHas('pagos', fn($q) => $q->whereIn('estado', ['pendiente', 'rechazado']))
            ->orderByDesc('fecha_venta')
            ->get();

        // Pagos confirmados hoy
        $pagosHoy = Pago::with(['pagable.paciente', 'confirmadoPor'])
            ->where('pagable_type', VentaMedicamento::class)
            ->where('estado', 'pagado')
            ->whereDate('confirmado_en', today())
            ->orderByDesc('confirmado_en')
            ->get();

        $totalHoy = $pagosHoy->sum('monto');

        return view('farmacia.caja.index', compact('ventasPendientes', 'pagosHoy', 'totalHoy'));
    }

    public function confirmarPago(Request $request, Pago $pago): RedirectResponse
    {
        $request->validate([
            'metodo' => 'required|in:efectivo,qr',
            'referencia' => 'nullable|string|max:100',
        ]);

        if ($pago->estado !== 'pendiente') {
            return back()->with('error', 'Este pago ya fue procesado.');
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $pago->update([
            'metodo' => $request->metodo,
            'referencia' => $request->referencia,
            'estado' => 'pagado',
            'confirmado_por' => $user->id,
            'confirmado_en' => now(),
        ]);

        return back()->with('success', 'Pago confirmado correctamente.');
    }

    public function rechazarPago(Pago $pago): RedirectResponse
    {
        if ($pago->estado !== 'pendiente') {
            return back()->with('error', 'Este pago ya fue procesado.');
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $pago->update([
            'estado' => 'rechazado',
            'confirmado_por' => $user->id,
            'confirmado_en' => now(),
        ]);

        return back()->with('success', 'Pago rechazado.');
    }

    public function recibo(Pago $pago)
    {
        $pago->load(['pagable.paciente', 'pagable.receta.detalles.medicamento', 'confirmadoPor']);

        $pdf = Pdf::loadView('farmacia.caja.recibo-pdf', compact('pago'))
            ->setPaper('a6', 'portrait');

        return $pdf->stream("recibo-farmacia-{$pago->id}.pdf");
    }
}
