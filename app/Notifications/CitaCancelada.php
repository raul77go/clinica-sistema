<?php

namespace App\Notifications;

use App\Models\Cita;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CitaCancelada extends Notification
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
            ->subject('❌ Cita Cancelada')
            ->greeting('Hola, ' . $notifiable->name)
            ->line('Tu cita ha sido **cancelada**.')
            ->line('**Especialidad:** ' . $this->cita->especialidad->nombre)
            ->line('**Médico:** ' . $this->cita->medico->nombre_completo)
            ->line('**Fecha:** ' . $this->cita->fecha->format('d/m/Y'))
            ->line('**Hora:** ' . \Carbon\Carbon::parse($this->cita->hora_inicio)->format('H:i'))
            ->when(
                $this->cita->notas_cancelacion,
                fn($mail) =>
                $mail->line('**Motivo:** ' . $this->cita->notas_cancelacion)
            )
            ->action('Agendar nueva cita', url('/paciente/citas/solicitar'))
            ->salutation('Saludos, ' . \App\Models\Configuracion::obtener('clinica_nombre'));
    }

    public function toTwilio(object $notifiable): string
    {
        return "Recordatorio: tienes una cita mañana a las " .
            \Carbon\Carbon::parse($this->cita->hora_inicio)->format('H:i') .
            " con " . $this->cita->medico->nombre_completo;
    }
}
