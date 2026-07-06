<?php

namespace App\Http\Controllers\Paciente;

use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\Cita;
use App\Models\Especialidad;
use App\Models\Medico;
use App\Services\DisponibilidadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Notifications\CitaConfirmada;

class CitaController extends Controller
{
    public function __construct(
        private DisponibilidadService $disponibilidad
    ) {}

    public function index(): View
    {
        $paciente = Auth::user()->paciente;

        $citas = Cita::with(['medico', 'especialidad'])
            ->where('paciente_id', $paciente->id)
            ->orderByDesc('fecha')
            ->orderByDesc('hora_inicio')
            ->paginate(10);

        return view('paciente.citas.index', compact('citas'));
    }

    public function create(): View
    {
        $especialidades = Especialidad::activas()->orderBy('nombre')->get();

        return view('paciente.citas.create', compact('especialidades'));
    }

    /**
     * Devuelve médicos de una especialidad (AJAX).
     */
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

    /**
     * Devuelve horarios disponibles de un médico para una fecha (AJAX).
     */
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
        ]);

        $medico = Medico::with('especialidad')->findOrFail($data['medico_id']);

        // Revalidación anti doble-agendamiento
        if (! $this->disponibilidad->slotDisponible($medico, $data['fecha'], $data['hora_inicio'], $data['hora_fin'])) {
            return back()
                ->withInput()
                ->with('error', 'El horario seleccionado ya no está disponible. Por favor elige otro.');
        }

        $paciente = Auth::user()->paciente;

        $cita = Cita::create([
            'paciente_id' => $paciente->id,
            'medico_id' => $medico->id,
            'especialidad_id' => $data['especialidad_id'],
            'fecha' => $data['fecha'],
            'hora_inicio' => $data['hora_inicio'],
            'hora_fin' => $data['hora_fin'],
            'estado' => 'pendiente',
            'motivo' => $data['motivo'] ?? null,
            'creado_por' => Auth::id(),
        ]);

        Auth::user()->notify(new CitaConfirmada($cita->load(['especialidad', 'medico'])));
        Auditoria::registrar('crear', 'citas', "Cita #{$cita->id} solicitada por paciente {$paciente->nombre_completo}");

        return redirect()->route('paciente.citas.index')
            ->with('success', 'Tu cita ha sido solicitada correctamente. Espera la confirmación de la clínica.');
    }

    /**
     * Cancela una cita (respetando la política de cancelación).
     */
    public function cancelar(Cita $cita): RedirectResponse
    {
        $paciente = Auth::user()->paciente;

        if ($cita->paciente_id !== $paciente->id) {
            abort(403);
        }

        if (! in_array($cita->estado, ['pendiente', 'confirmada'])) {
            return back()->with('error', 'Esta cita no puede cancelarse.');
        }

        $horasLimite = (int) \App\Models\Configuracion::obtener('citas_horas_cancelacion_limite', 24);
        $fechaHoraCita = \Carbon\Carbon::parse($cita->fecha->toDateString().' '.$cita->hora_inicio);

        if (now()->diffInHours($fechaHoraCita, false) < $horasLimite) {
            return back()->with('error', "Solo puedes cancelar citas con al menos {$horasLimite} horas de anticipación.");
        }

        $cita->update([
            'estado' => 'cancelada',
            'notas_cancelacion' => 'Cancelada por el paciente.',
        ]);

        Auditoria::registrar('cancelar', 'citas', "Cita #{$cita->id} cancelada por el paciente");

        return back()->with('success', 'Cita cancelada correctamente.');
    }
}