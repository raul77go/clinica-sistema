<?php

namespace App\Observers;

use App\Models\Auditoria;
use App\Models\Cita;
use App\Notifications\CitaCancelada;
use App\Notifications\CitaConfirmada;
use App\Notifications\NuevaCitaAgendada;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

/**
 * Avisos y auditoría automática de citas.
 * Si el paciente o el médico no tienen usuario, el aviso se omite.
 */
class CitaObserver implements ShouldHandleEventsAfterCommit
{
    public function created(Cita $cita): void
    {
        $paciente = $cita->paciente?->nombre_completo;
        Auditoria::registrar('crear', 'citas', "Cita #{$cita->id} creada para {$paciente} (estado: {$cita->estado_label})");

        $cita->medico?->user?->notify(new NuevaCitaAgendada($cita));

        // Recepción agenda las citas ya confirmadas, sin pasar por "pendiente"
        if ($cita->estado === 'confirmada') {
            $cita->paciente?->user?->notify(new CitaConfirmada($cita));
        }
    }

    public function updated(Cita $cita): void
    {
        $this->auditarActualizacion($cita);

        if (! $cita->wasChanged('estado')) {
            return;
        }

        if ($cita->estado === 'confirmada') {
            $cita->paciente?->user?->notify(new CitaConfirmada($cita));
        }

        if ($cita->estado === 'cancelada') {
            $cita->medico?->user?->notify(new CitaCancelada($cita));
        }
    }

    public function deleted(Cita $cita): void
    {
        Auditoria::registrar('eliminar', 'citas', "Cita #{$cita->id} eliminada");
    }

    private function auditarActualizacion(Cita $cita): void
    {
        if ($cita->wasChanged('estado')) {
            // Se conservan las acciones que ya usan los filtros de auditoría
            $accion = match ($cita->estado) {
                'confirmada' => 'confirmar',
                'cancelada' => 'cancelar',
                'no_asistio' => 'no_asistio',
                default => 'actualizar',
            };

            Auditoria::registrar($accion, 'citas', "Cita #{$cita->id} cambió a estado: {$cita->estado_label}");

            return;
        }

        $campos = implode(', ', array_diff(array_keys($cita->getChanges()), ['updated_at']));
        Auditoria::registrar('actualizar', 'citas', "Cita #{$cita->id} actualizada. Campos: {$campos}");
    }
}
