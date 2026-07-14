<?php

namespace App\Http\Controllers\Recepcion;

use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\Cita;
use App\Models\Especialidad;
use App\Models\Medico;
use App\Models\Paciente;
use App\Services\DisponibilidadService;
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

    public function index(Request $request): View
    {
        $query = Cita::with(['paciente', 'medico', 'especialidad'])
            ->orderByDesc('fecha')
            ->orderBy('hora_inicio');

        if ($request->filled('fecha')) {
            $query->whereDate('fecha', $request->fecha);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('medico_id')) {
            $query->where('medico_id', $request->medico_id);
        }

        if ($request->filled('especialidad_id')) {
            $query->where('especialidad_id', $request->especialidad_id);
        }

        $citas = $query->paginate(15)->withQueryString();
        $medicos = Medico::activos()->orderBy('apellidos')->get();
        $especialidades = Especialidad::activas()->orderBy('nombre')->get();

        return view('recepcion.citas.index', compact(
            'citas',
            'medicos',
            'especialidades'
        ));
    }

    public function create(): View
    {
        $pacientes = Paciente::activos()->orderBy('apellidos')->get();
        $especialidades = Especialidad::activas()->orderBy('nombre')->get();

        return view('recepcion.citas.create', compact('pacientes', 'especialidades'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'especialidad_id' => 'required|exists:especialidades,id',
            'medico_id' => 'required|exists:medicos,id',
            'fecha' => 'required|date|after_or_equal:today',
            'hora_inicio' => 'required',
            'hora_fin' => 'required',
            'motivo' => 'nullable|string|max:500',
        ]);

        $medico = Medico::with('especialidad')->findOrFail($data['medico_id']);

        if (! $this->disponibilidad->slotDisponible($medico, $data['fecha'], $data['hora_inicio'], $data['hora_fin'])) {
            return back()->withInput()
                ->with('error', 'El horario seleccionado ya no está disponible.');
        }

        $cita = Cita::create([
            'paciente_id' => $data['paciente_id'],
            'medico_id' => $data['medico_id'],
            'especialidad_id' => $data['especialidad_id'],
            'fecha' => $data['fecha'],
            'hora_inicio' => $data['hora_inicio'],
            'hora_fin' => $data['hora_fin'],
            'estado' => 'confirmada', // recepción agenda directo como confirmada
            'motivo' => $data['motivo'] ?? null,
            'creado_por' => Auth::id(),
        ]);
        $cita->load('paciente');
        Auditoria::registrar('crear', 'citas', "Cita #{$cita->id} agendada por recepción para {$cita->paciente->nombres} {$cita->paciente->apellidos} (CI: {$cita->paciente->ci})");

        return redirect()->route('recepcion.citas.index')
            ->with('success', 'Cita agendada correctamente.');
    }

    public function show(Cita $cita): View
    {
        $cita->load(['paciente', 'medico.especialidad', 'especialidad', 'consulta', 'pagos']);

        return view('recepcion.citas.show', compact('cita'));
    }

    public function edit(Cita $cita): View
    {
        $pacientes = Paciente::activos()->orderBy('apellidos')->get();
        $especialidades = Especialidad::activas()->orderBy('nombre')->get();
        $medicos = Medico::activos()->where('especialidad_id', $cita->especialidad_id)->get();

        return view('recepcion.citas.edit', compact('cita', 'pacientes', 'especialidades', 'medicos'));
    }

    public function update(Request $request, Cita $cita): RedirectResponse
    {
        if (! in_array($cita->estado, ['pendiente', 'confirmada'])) {
            return back()->with('error', 'Esta cita no puede modificarse.');
        }

        $data = $request->validate([
            'fecha' => 'required|date',
            'hora_inicio' => 'required',
            'hora_fin' => 'required',
            'motivo' => 'nullable|string|max:500',
        ]);

        $medico = $cita->medico->load('especialidad');

        if (! $this->disponibilidad->slotDisponible($medico, $data['fecha'], $data['hora_inicio'], $data['hora_fin'], $cita->id)) {
            return back()->withInput()->with('error', 'El horario seleccionado ya no está disponible.');
        }

        $cita->update($data);

        Auditoria::registrar('actualizar', 'citas', "Cita #{$cita->id} reprogramada por recepción");

        return redirect()->route('recepcion.citas.index')
            ->with('success', 'Cita reprogramada correctamente.');
    }

    public function confirmar(Cita $cita): RedirectResponse
    {
        if ($cita->estado !== 'pendiente') {
            return back()->with('error', 'Solo se pueden confirmar citas pendientes.');
        }

        $cita->update(['estado' => 'confirmada']);
        if ($cita->paciente->user) {
            $cita->paciente->user->notify(new CitaConfirmada($cita->load(['especialidad', 'medico'])));
        }

        Auditoria::registrar('confirmar', 'citas', "Cita #{$cita->id} confirmada por recepción");

        return back()->with('success', 'Cita confirmada.');
    }

    public function cancelar(Request $request, Cita $cita): RedirectResponse
    {
        if (! in_array($cita->estado, ['pendiente', 'confirmada'])) {
            return back()->with('error', 'Esta cita no puede cancelarse.');
        }

        $cita->update([
            'estado' => 'cancelada',
            'notas_cancelacion' => $request->notas_cancelacion ?? 'Cancelada por recepción.',
        ]);

        Auditoria::registrar('cancelar', 'citas', "Cita #{$cita->id} cancelada por recepción");

        return back()->with('success', 'Cita cancelada.');
    }

    public function noAsistio(Cita $cita): RedirectResponse
    {
        if ($cita->estado !== 'confirmada') {
            return back()->with('error', 'Solo se puede marcar inasistencia en citas confirmadas.');
        }

        $cita->update(['estado' => 'no_asistio']);

        // Si tenía pago confirmado, convertirlo en crédito (válido 30 días)
        $pagoConfirmado = $cita->pagos()->where('estado', 'pagado')->first();
        if ($pagoConfirmado) {
            $paciente = $cita->paciente;
            $paciente->update([
                'credito' => $paciente->credito + $pagoConfirmado->monto,
                'credito_expira_en' => now()->addDays(30),
            ]);

            Auditoria::registrar(
                'credito',
                'citas',
                "Crédito de Bs. {$pagoConfirmado->monto} asignado a paciente #{$paciente->id} por no-show en cita #{$cita->id}"
            );
        }

        Auditoria::registrar('no_asistio', 'citas', "Cita #{$cita->id} marcada como no asistió");

        return back()->with('success', 'Cita marcada como no asistió.');
    }

    /**
     * Devuelve médicos de una especialidad (AJAX).
     */
    public function medicosPorEspecialidad(Request $request): \Illuminate\Http\JsonResponse
    {
        $medicos = Medico::activos()
            ->where('especialidad_id', $request->especialidad_id)
            ->get(['id', 'nombres', 'apellidos']);

        return response()->json($medicos->map(fn($m) => [
            'id' => $m->id,
            'nombre' => $m->nombre_completo,
        ]));
    }

    /**
     * Devuelve horarios disponibles de un médico para una fecha (AJAX).
     * Acepta cita_id opcional para excluirla del cálculo (reprogramación).
     */
    public function horariosDisponibles(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'medico_id' => 'required|exists:medicos,id',
            'fecha' => 'required|date',
        ]);

        $medico = Medico::with('especialidad')->findOrFail($request->medico_id);

        $slots = $this->disponibilidad->slotsDisponibles(
            $medico,
            $request->fecha,
            $request->cita_id ? (int) $request->cita_id : null
        );

        return response()->json($slots);
    }

    public function destroy(Cita $cita): RedirectResponse
    {
        if (! in_array($cita->estado, ['cancelada', 'no_asistio'])) {
            return back()->with('error', 'Solo se pueden eliminar citas canceladas o con inasistencia.');
        }

        $cita->delete();

        Auditoria::registrar('eliminar', 'citas', "Cita #{$cita->id} eliminada por recepción");

        return redirect()->route('recepcion.citas.index')
            ->with('success', 'Cita eliminada.');
    }
}
