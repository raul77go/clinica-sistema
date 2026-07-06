<?php

namespace App\Notifications\Channels;

use App\Models\Configuracion;
use Illuminate\Notifications\Notification;

class TwilioChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        // Solo enviar si SMS está activo en configuración
        if (! Configuracion::obtener('notificaciones_sms_activo')) {
            return;
        }

        if (! method_exists($notification, 'toTwilio')) {
            return;
        }

        $telefono = $notifiable->telefono ?? $notifiable->paciente?->telefono;
        if (! $telefono) {
            return;
        }

        $mensaje = $notification->toTwilio($notifiable);

        // Aquí iría la integración real con Twilio SDK
        // Por ahora solo logueamos para no requerir credenciales en desarrollo
        \Log::info("SMS a {$telefono}: {$mensaje}");

        // Cuando se instale twilio/sdk:
        // $twilio = new \Twilio\Rest\Client(env('TWILIO_SID'), env('TWILIO_TOKEN'));
        // $twilio->messages->create($telefono, [
        //     'from' => env('TWILIO_FROM'),
        //     'body' => $mensaje,
        // ]);
    }
}
