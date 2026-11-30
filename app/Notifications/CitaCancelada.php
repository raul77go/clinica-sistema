<?php

namespace App\Notifications;

use App\Models\Cita;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CitaCancelada extends Notification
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
            'titulo' => 'Cita cancelada',
            'mensaje' => "La cita de {$this->cita->paciente?->nombre_completo} del {$fecha} a las {$hora} fue cancelada.",
            'icono' => 'heroicon-o-x-circle',
            'cita_id' => $this->cita->id,
        ];
    }
}
