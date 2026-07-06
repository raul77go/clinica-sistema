<?php

namespace App\Notifications;

use App\Models\Cita;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CitaConfirmada extends Notification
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
            ->subject('✅ Cita Confirmada — ' . config('app.name'))
            ->greeting('Hola, ' . $notifiable->name)
            ->line('Tu cita ha sido **confirmada** exitosamente.')
            ->line('**Especialidad:** ' . $this->cita->especialidad->nombre)
            ->line('**Médico:** ' . $this->cita->medico->nombre_completo)
            ->line('**Fecha:** ' . $this->cita->fecha->format('d/m/Y'))
            ->line('**Hora:** ' . \Carbon\Carbon::parse($this->cita->hora_inicio)->format('H:i'))
            ->line('Por favor, llega 10 minutos antes de tu cita.')
            ->action('Ver mis citas', url('/paciente/citas'))
            ->line('Si necesitas cancelar, hazlo con al menos 24 horas de anticipación.')
            ->salutation('Saludos, ' . \App\Models\Configuracion::obtener('clinica_nombre'));
    }
}