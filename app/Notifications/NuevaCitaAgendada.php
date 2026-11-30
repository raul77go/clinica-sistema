<?php

namespace App\Notifications;

use App\Models\Cita;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NuevaCitaAgendada extends Notification
{
    use Queueable;

    public function __construct(public Cita $cita) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $fecha = $this->cita->fecha->format('d/m/Y');
        $hora = Carbon::parse($this->cita->hora_inicio)->format('H:i');

        return [
            'titulo' => 'Nueva cita agendada',
            'mensaje' => "{$this->cita->paciente?->nombre_completo} tiene una cita contigo el {$fecha} a las {$hora}.",
            'icono' => 'heroicon-o-calendar-days',
            'cita_id' => $this->cita->id,
        ];
    }
}
