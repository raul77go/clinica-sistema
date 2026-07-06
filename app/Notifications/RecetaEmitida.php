<?php

namespace App\Notifications;

use App\Models\Receta;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RecetaEmitida extends Notification
{
    use Queueable;

    public function __construct(public Receta $receta) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $medicamentos = $this->receta->detalles->map(fn($d) =>
            '- ' . $d->medicamento->nombre . ' ' . $d->medicamento->concentracion . ': ' . $d->dosis
        )->join("\n");

        return (new MailMessage)
            ->subject('💊 Nueva Receta Médica Emitida')
            ->greeting('Hola, ' . $notifiable->name)
            ->line('El Dr(a). **' . $this->receta->medico->nombre_completo . '** ha emitido una receta médica para ti.')
            ->line('**Medicamentos prescritos:**')
            ->line($medicamentos)
            ->when($this->receta->indicaciones_generales, fn($mail) =>
                $mail->line('**Indicaciones generales:** ' . $this->receta->indicaciones_generales)
            )
            ->action('Ver mi receta', url('/paciente/recetas/' . $this->receta->id))
            ->line('Puedes retirar tus medicamentos en la farmacia de la clínica o en cualquier farmacia externa.')
            ->salutation('Saludos, ' . \App\Models\Configuracion::obtener('clinica_nombre'));
    }
}