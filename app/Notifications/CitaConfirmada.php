<?php

namespace App\Notifications;

use App\Models\Cita;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CitaConfirmada extends Notification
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
            'titulo' => 'Cita confirmada',
            'mensaje' => "Tu cita con {$this->cita->medico?->nombre_completo} el {$fecha} a las {$hora} fue confirmada.",
            'icono' => 'heroicon-o-check-circle',
            'cita_id' => $this->cita->id,
        ];
    }
}
