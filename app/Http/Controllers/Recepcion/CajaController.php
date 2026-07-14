<?php

namespace App\Http\Controllers\Recepcion;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\Configuracion;
use App\Models\Pago;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CajaController extends Controller
{
    public function index(Request $request): View
    {
        // Citas atendidas O confirmadas con pago pendiente/sin pago
        $citasPendientes = Cita::with(['paciente', 'medico', 'especialidad', 'pagos'])
            ->whereIn('estado', ['atendida', 'confirmada', 'pendiente'])
            ->where(function ($q) {
                $q->whereDoesntHave('pagos')
                    ->orWhereHas(
                        'pagos',
                        fn($p) =>
                        $p->whereIn('estado', ['pendiente', 'rechazado'])
                    );
            })
            ->orderByDesc('fecha')
            ->get();

        // Pagos confirmados hoy
        $pagosHoy = Pago::with(['pagable.paciente', 'pagable.especialidad', 'confirmadoPor'])
            ->where('pagable_type', Cita::class)
            ->where('estado', 'pagado')
            ->whereDate('confirmado_en', today())
            ->orderByDesc('confirmado_en')
            ->get();

        $totalHoy = $pagosHoy->sum('monto');

        $qrImagen = Configuracion::obtener('qr_imagen');
        $qrDatos = [
            'banco' => Configuracion::obtener('qr_banco_nombre'),
            'titular' => Configuracion::obtener('qr_titular_cuenta'),
            'cuenta' => Configuracion::obtener('qr_numero_cuenta'),
        ];

        return view('recepcion.caja.index', compact(
            'citasPendientes',
            'pagosHoy',
            'totalHoy',
            'qrImagen',
            'qrDatos'
        ));
    }

    public function cobrarCita(Request $request, Cita $cita): RedirectResponse
    {
        $pagoExistente = $cita->pagos()->whereIn('estado', ['pendiente'])->first();

        if (! $pagoExistente) {
            // Crear pago pendiente
            $pagoExistente = $cita->pagos()->create([
                'pagable_type' => Cita::class,
                'pagable_id' => $cita->id,
                'monto' => $cita->especialidad->precio_base,
                'metodo' => $request->metodo ?? 'efectivo',
                'estado' => 'pendiente',
            ]);
        }

        // Si viene con método directo (efectivo), confirmar inmediatamente
        if ($request->filled('metodo')) {
            /** @var \App\Models\User $user */
            $user = Auth::user();

            $data = [
                'metodo' => $request->metodo,
                'referencia' => $request->referencia,
                'estado' => 'pagado',
                'confirmado_por' => $user->id,
                'confirmado_en' => now(),
            ];

            if ($request->hasFile('comprobante')) {
                $path = $request->file('comprobante')->store('comprobantes', 'public');
                $data['comprobante'] = $path;
            }

            $pagoExistente->update($data);

            // Confirmar la cita si estaba pendiente
            if ($cita->estado === 'pendiente') {
                $cita->update(['estado' => 'confirmada']);
            }

            return back()->with('success', 'Cobro registrado correctamente.');
        }
        return back();
    }

    public function confirmarPago(Request $request, Pago $pago): RedirectResponse
    {
        $request->validate([
            'metodo' => 'required|in:efectivo,qr',
            'referencia' => 'nullable|string|max:100',
            'comprobante' => 'nullable|file|mimes:jpeg,jpg,png,webp,pdf|max:5120',
        ]);

        if ($pago->estado !== 'pendiente') {
            return back()->with('error', 'Este pago ya fue procesado.');
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $data = [
            'metodo' => $request->metodo,
            'referencia' => $request->referencia,
            'estado' => 'pagado',
            'confirmado_por' => $user->id,
            'confirmado_en' => now(),
        ];

        if ($request->hasFile('comprobante')) {
            $path = $request->file('comprobante')->store('comprobantes', 'public');
            $data['comprobante'] = $path;
        }

        $pago->update($data);

        // Si el pago es de una cita y queda confirmado, confirmar la cita automáticamente
        if ($pago->pagable_type === Cita::class && $pago->estado === 'pagado') {
            $cita = $pago->pagable;
            if ($cita && $cita->estado === 'pendiente') {
                $cita->update(['estado' => 'confirmada']);
            }
        }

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
        $pago->load(['pagable.paciente', 'pagable.especialidad', 'pagable.medico', 'confirmadoPor']);

        $clinica = [
            'nombre' => Configuracion::obtener('clinica_nombre'),
            'direccion' => Configuracion::obtener('clinica_direccion'),
            'telefono' => Configuracion::obtener('clinica_telefono'),
        ];

        $pdf = Pdf::loadView('recepcion.caja.recibo-pdf', compact('pago', 'clinica'))
            ->setPaper('a6', 'portrait');

        return $pdf->stream("recibo-consulta-{$pago->id}.pdf");
    }
}
