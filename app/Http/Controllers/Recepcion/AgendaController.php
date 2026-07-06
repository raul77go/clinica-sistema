<?php

namespace App\Http\Controllers\Recepcion;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\Especialidad;
use App\Models\Medico;
use App\Services\DisponibilidadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgendaController extends Controller
{
    public function __construct(
        private DisponibilidadService $disponibilidad
    ) {}

    public function index(): View
    {
        $especialidades = Especialidad::activas()->orderBy('nombre')->get();
        $medicos = Medico::activos()->with('especialidad')->orderBy('apellidos')->get();

        return view('recepcion.agenda.index', compact('especialidades', 'medicos'));
    }

    /**
     * Eventos para FullCalendar — citas del médico seleccionado.
     */
    public function eventos(Request $request): JsonResponse
    {
        $request->validate([
            'medico_id' => 'required|exists:medicos,id',
            'start' => 'required|date',
            'end' => 'required|date',
        ]);

        $citas = Cita::with(['paciente', 'especialidad'])
            ->where('medico_id', $request->medico_id)
            ->whereBetween('fecha', [
                \Carbon\Carbon::parse($request->start)->toDateString(),
                \Carbon\Carbon::parse($request->end)->toDateString(),
            ])
            ->whereNotIn('estado', ['cancelada'])
            ->get();

        $eventos = $citas->map(fn($cita) => [
            'id' => $cita->id,
            'title' => $cita->paciente->nombre_completo,
            'start' => $cita->fecha->toDateString() . 'T' . $cita->hora_inicio,
            'end' => $cita->fecha->toDateString() . 'T' . $cita->hora_fin,
            'backgroundColor' => $cita->color_estado,
            'borderColor' => $cita->color_estado,
            'textColor' => '#ffffff',
            'extendedProps' => [
                'especialidad' => $cita->especialidad->nombre,
                'estado' => $cita->estado_label,
                'motivo' => $cita->motivo,
            ],
        ]);

        return response()->json($eventos);
    }

    /**
     * Slots disponibles de un médico para una fecha.
     */
    public function disponibilidad(Request $request): JsonResponse
    {
        $request->validate([
            'medico_id' => 'required|exists:medicos,id',
            'fecha' => 'required|date',
        ]);

        $medico = Medico::with('especialidad')->findOrFail($request->medico_id);
        $slots = $this->disponibilidad->slotsDisponibles($medico, $request->fecha);

        return response()->json([
            'slots' => $slots,
            'medico' => $medico->nombre_completo,
            'especialidad' => $medico->especialidad->nombre,
            'duracion' => $medico->especialidad->duracion_consulta,
        ]);
    }
}