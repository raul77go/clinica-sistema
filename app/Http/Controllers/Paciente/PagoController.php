<?php

namespace App\Http\Controllers\Paciente;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\Configuracion;
use App\Models\Pago;
use App\Models\VentaMedicamento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PagoController extends Controller
{
    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $paciente = $user->paciente;

        $pagosCitas = Pago::with(['pagable.especialidad', 'pagable.medico'])
            ->where('pagable_type', Cita::class)
            ->whereHasMorph(
                'pagable',
                [Cita::class],
                fn($q) =>
                $q->where('paciente_id', $paciente->id)
            )
            ->orderByDesc('created_at')
            ->get();

        $pagosMedicamentos = Pago::with(['pagable.receta.detalles.medicamento'])
            ->where('pagable_type', VentaMedicamento::class)
            ->whereHasMorph(
                'pagable',
                [VentaMedicamento::class],
                fn($q) =>
                $q->where('paciente_id', $paciente->id)
            )
            ->orderByDesc('created_at')
            ->get();

        // Calcular aquí en el controlador, no en la vista
        $hayPendientes = $pagosCitas->where('estado', 'pendiente')->isNotEmpty()
            || $pagosMedicamentos->where('estado', 'pendiente')->isNotEmpty();

        $qrImagen = Configuracion::obtener('qr_imagen');
        $qrDatos = [
            'banco' => Configuracion::obtener('qr_banco_nombre'),
            'titular' => Configuracion::obtener('qr_titular_cuenta'),
            'cuenta' => Configuracion::obtener('qr_numero_cuenta'),
        ];

        return view('paciente.pagos.index', compact(
            'pagosCitas',
            'pagosMedicamentos',
            'hayPendientes',
            'qrImagen',
            'qrDatos',
            'paciente'
        ));
    }

    public function subirComprobante(Request $request, Pago $pago): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $paciente = $user->paciente;

        // Verificar que el pago pertenece al paciente
        $pagable = $pago->pagable;
        $pacienteId = match (true) {
            $pagable instanceof Cita => $pagable->paciente_id,
            $pagable instanceof VentaMedicamento => $pagable->paciente_id,
            default => null,
        };

        if ($pacienteId !== $paciente->id) {
            abort(403);
        }

        $request->validate([
            'comprobante' => 'required|file|mimes:jpeg,jpg,png,webp,pdf|max:5120',
        ]);

        $path = $request->file('comprobante')->store('comprobantes', 'public');

        $pago->update([
            'comprobante' => $path,
            'metodo' => 'qr',
        ]);

        return back()->with('success', 'Comprobante subido. La recepción/farmacia confirmará tu pago en breve.');
    }
}
