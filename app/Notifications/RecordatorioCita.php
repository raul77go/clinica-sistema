<?php

namespace App\Notifications;

use App\Models\Cita;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RecordatorioCita extends Notification
{
    use Queueable;

    public function __construct(public Cita $cita) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('⏰ Recordatorio de Cita — Mañana')
            ->greeting('Hola, ' . $notifiable->name)
            ->line('Te recordamos que tienes una cita **mañana**.')
            ->line('**Especialidad:** ' . $this->cita->especialidad->nombre)
            ->line('**Médico:** ' . $this->cita->medico->nombre_completo)
            ->line('**Fecha:** ' . $this->cita->fecha->format('d/m/Y'))
            ->line('**Hora:** ' . \Carbon\Carbon::parse($this->cita->hora_inicio)->format('H:i'))
            ->line('**Consultorio:** ' . ($this->cita->medico->horarios->first()?->consultorio ?? 'Por confirmar'))
            ->action('Ver mis citas', url('/paciente/citas'))
            ->line('Por favor, confirma tu asistencia o cancela con anticipación si no puedes asistir.')
            ->salutation('Saludos, ' . \App\Models\Configuracion::obtener('clinica_nombre'));
    }

    public function toTwilio(object $notifiable): string
    {
        return "Recordatorio: tienes una cita mañana a las " .
            \Carbon\Carbon::parse($this->cita->hora_inicio)->format('H:i') .
            " con " . $this->cita->medico->nombre_completo;
    }
}
