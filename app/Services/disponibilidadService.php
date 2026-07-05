<?php

namespace App\Services;

use App\Models\Cita;
use App\Models\Medico;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class DisponibilidadService
{
    /**
     * Devuelve los slots disponibles de un médico para una fecha específica.
     *
     * @return Collection<int, array{hora_inicio: string, hora_fin: string}>
     */
    public function slotsDisponibles(Medico $medico, string $fecha, ?int $excluirCitaId = null): Collection
    {
        $fechaCarbon = Carbon::parse($fecha);
        $diaSemana = $fechaCarbon->dayOfWeek;

        $duracion = $medico->especialidad->duracion_consulta;

        $horarios = $medico->horarios()
            ->where('dia_semana', $diaSemana)
            ->where('activo', true)
            ->get();

        if ($horarios->isEmpty()) {
            return collect();
        }

        $citasQuery = Cita::where('medico_id', $medico->id)
            ->where('fecha', $fechaCarbon->toDateString())
            ->whereNotIn('estado', ['cancelada']);

        if ($excluirCitaId) {
            $citasQuery->where('id', '!=', $excluirCitaId);
        }

        $citasOcupadas = $citasQuery->get(['hora_inicio', 'hora_fin']);

        $slots = collect();

        foreach ($horarios as $horario) {
            $inicio = Carbon::parse($fecha.' '.$horario->hora_inicio);
            $fin = Carbon::parse($fecha.' '.$horario->hora_fin);

            while ($inicio->copy()->addMinutes($duracion)->lte($fin)) {
                $slotInicio = $inicio->copy();
                $slotFin = $inicio->copy()->addMinutes($duracion);

                if ($fechaCarbon->isToday() && $slotInicio->lte(now())) {
                    $inicio->addMinutes($duracion);
                    continue;
                }

                $ocupado = $citasOcupadas->contains(function ($cita) use ($slotInicio, $slotFin) {
                    $citaInicio = Carbon::parse($cita->hora_inicio);
                    $citaFin = Carbon::parse($cita->hora_fin);

                    return $slotInicio->format('H:i:s') < $citaFin->format('H:i:s')
                        && $slotFin->format('H:i:s') > $citaInicio->format('H:i:s');
                });

                if (! $ocupado) {
                    $slots->push([
                        'hora_inicio' => $slotInicio->format('H:i'),
                        'hora_fin' => $slotFin->format('H:i'),
                    ]);
                }

                $inicio->addMinutes($duracion);
            }
        }

        return $slots->values();
    }

    /**
     * Valida si un slot específico sigue disponible.
     */
    public function slotDisponible(Medico $medico, string $fecha, string $horaInicio, string $horaFin, ?int $excluirCitaId = null): bool
    {
        $slots = $this->slotsDisponibles($medico, $fecha, $excluirCitaId);

        return $slots->contains(function ($slot) use ($horaInicio, $horaFin) {
            return $slot['hora_inicio'] === $horaInicio && $slot['hora_fin'] === $horaFin;
        });
    }

    /**
     * Devuelve los días del mes que tienen al menos un slot disponible.
     */
    public function diasDisponiblesDelMes(Medico $medico, int $anio, int $mes): array
    {
        $diasConHorario = $medico->horarios()
            ->where('activo', true)
            ->pluck('dia_semana')
            ->unique()
            ->toArray();

        $dias = [];
        $fecha = Carbon::create($anio, $mes, 1);
        $finMes = $fecha->copy()->endOfMonth();
        $hoy = now()->startOfDay();

        while ($fecha->lte($finMes)) {
            if ($fecha->gte($hoy) && in_array($fecha->dayOfWeek, $diasConHorario, true)) {
                $dias[] = $fecha->toDateString();
            }
            $fecha->addDay();
        }

        return $dias;
    }
}