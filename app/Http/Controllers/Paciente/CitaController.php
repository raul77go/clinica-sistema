<?php

namespace App\Http\Controllers\Paciente;

use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\Cita;
use App\Models\Configuracion;
use App\Models\Especialidad;
use App\Models\Medico;
use App\Models\Pago;
use App\Services\DisponibilidadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CitaController extends Controller
{
    public function __construct(
        private DisponibilidadService $disponibilidad
    ) {}

    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $paciente = $user->paciente;

        $citas = Cita::with(['medico', 'especialidad', 'pagos'])
            ->where('paciente_id', $paciente->id)
            ->orderByDesc('fecha')
            ->orderByDesc('hora_inicio')
            ->paginate(10);

        return view('paciente.citas.index', compact('citas', 'paciente'));
    }

    public function create(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $paciente = $user->paciente;

        $especialidades = Especialidad::activas()->orderBy('nombre')->get();

        $qrImagen = Configuracion::obtener('qr_imagen');
        $qrDatos = [
            'banco' => Configuracion::obtener('qr_banco_nombre'),
            'titular' => Configuracion::obtener('qr_titular_cuenta'),
            'cuenta' => Configuracion::obtener('qr_numero_cuenta'),
        ];

        return view('paciente.citas.create', compact(
            'especialidades', 'paciente', 'qrImagen', 'qrDatos'
        ));
    }

    public function medicosPorEspecialidad(Request $request): JsonResponse
    {
        $medicos = Medico::activos()
            ->where('especialidad_id', $request->especialidad_id)
            ->get(['id', 'nombres', 'apellidos']);

        return response()->json($medicos->map(fn ($m) => [
            'id' => $m->id,
            'nombre' => $m->nombre_completo,
        ]));
    }

    public function horariosDisponibles(Request $request): JsonResponse
    {
        $request->validate([
            'medico_id' => 'required|exists:medicos,id',
            'fecha' => 'required|date|after_or_equal:today',
        ]);

        $medico = Medico::with('especialidad')->findOrFail($request->medico_id);
        $slots = $this->disponibilidad->slotsDisponibles($medico, $request->fecha);

        return response()->json($slots);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'especialidad_id' => 'required|exists:especialidades,id',
            'medico_id' => 'required|exists:medicos,id',
            'fecha' => 'required|date|after_or_equal:today',
            'hora_inicio' => 'required',
            'hora_fin' => 'required',
            'motivo' => 'nullable|string|max:500',
            'pagar_ahora' => 'nullable|boolean',
            'comprobante' => 'nullable|file|mimes:jpeg,jpg,png,webp,pdf|max:5120',
        ]);

        $medico = Medico::with('especialidad')->findOrFail($data['medico_id']);

        if (! $this->disponibilidad->slotDisponible($medico, $data['fecha'], $data['hora_inicio'], $data['hora_fin'])) {
            return back()->withInput()
                ->with('error', 'El horario seleccionado ya no está disponible. Por favor elige otro.');
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $paciente = $user->paciente;

        // Verificar si usa crédito vigente
        $usarCredito = $request->boolean('usar_credito') && $paciente->tieneCreditoVigente();

        $cita = Cita::create([
            'paciente_id' => $paciente->id,
            'medico_id' => $medico->id,
            'especialidad_id' => $data['especialidad_id'],
            'fecha' => $data['fecha'],
            'hora_inicio' => $data['hora_inicio'],
            'hora_fin' => $data['hora_fin'],
            'estado' => 'pendiente',
            'motivo' => $data['motivo'] ?? null,
            'creado_por' => $user->id,
        ]);

        // Si usa crédito vigente → confirmar automáticamente
        if ($usarCredito) {
            $monto = $medico->especialidad->precio_base;

            $pago = $cita->pagos()->create([
                'pagable_type' => Cita::class,
                'pagable_id' => $cita->id,
                'monto' => $monto,
                'metodo' => 'credito',
                'estado' => 'pagado',
                'referencia' => 'Crédito de cita anterior',
                'confirmado_por' => $user->id,
                'confirmado_en' => now(),
            ]);

            // Descontar crédito del paciente
            $paciente->update([
                'credito' => max(0, $paciente->credito - $monto),
                'credito_expira_en' => $paciente->credito - $monto <= 0 ? null : $paciente->credito_expira_en,
            ]);

            $cita->update(['estado' => 'confirmada']);

            Auditoria::registrar('crear', 'citas', "Cita #{$cita->id} confirmada automáticamente con crédito");

            return redirect()->route('paciente.citas.index')
                ->with('success', 'Cita confirmada automáticamente usando tu crédito disponible.');
        }

        // Si sube comprobante de pago QR
        if ($request->hasFile('comprobante')) {
            $path = $request->file('comprobante')->store('comprobantes', 'public');

            $cita->pagos()->create([
                'pagable_type' => Cita::class,
                'pagable_id' => $cita->id,
                'monto' => $medico->especialidad->precio_base,
                'metodo' => 'qr',
                'estado' => 'pendiente',
                'comprobante' => $path,
            ]);

            Auditoria::registrar('crear', 'citas', "Cita #{$cita->id} solicitada con comprobante QR pendiente de verificación");

            return redirect()->route('paciente.citas.index')
                ->with('success', 'Cita solicitada. Tu comprobante fue enviado. La recepción verificará el pago y confirmará tu cita en breve.');
        }

        // Sin pago (se paga en ventanilla)
        Auditoria::registrar('crear', 'citas', "Cita #{$cita->id} solicitada por paciente {$paciente->nombre_completo}");

        return redirect()->route('paciente.citas.index')
            ->with('success', 'Cita solicitada. Puedes pagar en ventanilla o subir tu comprobante desde Mis Pagos.');
    }

    public function cancelar(Cita $cita): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $paciente = $user->paciente;

        if ($cita->paciente_id !== $paciente->id) {
            abort(403);
        }

        if (! in_array($cita->estado, ['pendiente', 'confirmada'])) {
            return back()->with('error', 'Esta cita no puede cancelarse.');
        }

        $horasLimite = (int) Configuracion::obtener('citas_horas_cancelacion_limite', 24);
        $fechaHoraCita = \Carbon\Carbon::parse($cita->fecha->toDateString().' '.$cita->hora_inicio);

        if (now()->diffInHours($fechaHoraCita, false) < $horasLimite) {
            return back()->with('error', "Solo puedes cancelar citas con al menos {$horasLimite} horas de anticipación.");
        }

        $cita->update([
            'estado' => 'cancelada',
            'notas_cancelacion' => 'Cancelada por el paciente.',
        ]);

        // Si tenía pago confirmado, convertirlo en crédito
        $pagoConfirmado = $cita->pagos()->where('estado', 'pagado')->first();
        if ($pagoConfirmado) {
            $paciente->update([
                'credito' => $paciente->credito + $pagoConfirmado->monto,
                'credito_expira_en' => now()->addDays(30),
            ]);

            return back()->with('success', "Cita cancelada. Se acreditaron Bs. {$pagoConfirmado->monto} a tu cuenta como crédito válido por 30 días.");
        }

        Auditoria::registrar('cancelar', 'citas', "Cita #{$cita->id} cancelada por el paciente");

        return back()->with('success', 'Cita cancelada correctamente.');
    }
}