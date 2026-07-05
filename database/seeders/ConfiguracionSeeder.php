<?php

namespace Database\Seeders;

use App\Models\Configuracion;
use Illuminate\Database\Seeder;

class ConfiguracionSeeder extends Seeder
{
    public function run(): void
    {
        $configuraciones = [
            // Datos generales de la clínica
            ['clinica_nombre', 'Clínica Vida Salud', 'texto', 'Nombre de la clínica'],
            ['clinica_slogan', 'Tu salud, nuestro compromiso', 'texto', 'Slogan / frase corta'],
            ['clinica_direccion', 'Av. Principal #123, Santa Cruz de la Sierra, Bolivia', 'texto', 'Dirección física'],
            ['clinica_telefono', '+591 3 1234567', 'texto', 'Teléfono de contacto'],
            ['clinica_email', 'contacto@clinicavidasalud.com', 'texto', 'Correo de contacto'],
            ['clinica_horario_general', 'Lunes a Viernes: 07:00 - 19:00 | Sábados: 08:00 - 13:00', 'texto', 'Horario general mostrado en landing'],

            // Contenido institucional para el landing
            ['clinica_historia', 'Desde nuestra fundación, hemos brindado atención médica de calidad a la comunidad, combinando experiencia profesional con calidez humana.', 'texto', 'Historia de la clínica'],
            ['clinica_mision', 'Brindar servicios de salud integrales, oportunos y humanizados, contribuyendo al bienestar de nuestros pacientes y la comunidad.', 'texto', 'Misión'],
            ['clinica_vision', 'Ser la clínica privada de referencia en la región por la calidad de atención, innovación y compromiso con la salud de las familias.', 'texto', 'Visión'],
            ['clinica_compromiso', 'Nos comprometemos a tratar a cada paciente con respeto, empatía y la más alta calidad profesional en cada etapa de su atención.', 'texto', 'Compromiso con los pacientes'],

            // Política de citas
            ['citas_horas_cancelacion_limite', '24', 'numero', 'Horas mínimas de anticipación para cancelar/reprogramar una cita'],
            ['citas_recordatorio_horas_antes', '24', 'numero', 'Horas antes de la cita para enviar recordatorio'],

            // Pagos QR
            ['qr_banco_nombre', 'Banco Nacional de Bolivia', 'texto', 'Nombre del banco para pagos QR'],
            ['qr_titular_cuenta', 'Clínica Vida Salud S.R.L.', 'texto', 'Titular de la cuenta'],
            ['qr_numero_cuenta', '1234567890', 'texto', 'Número de cuenta para pagos'],
            ['qr_imagen', '', 'imagen', 'Ruta de la imagen QR estática subida por el administrador'],

            // Notificaciones (SMS/WhatsApp modular)
            ['notificaciones_sms_activo', '0', 'booleano', 'Activar notificaciones SMS/WhatsApp (requiere configurar credenciales Twilio en .env)'],

            // Horario laboral para restricción de acceso (recepcionista/farmacéutico)
            ['horario_laboral_dias', '1,2,3,4,5,6', 'texto', 'Días permitidos para acceso de recepción/farmacia (0=Domingo...6=Sábado, separados por coma)'],
            ['horario_laboral_inicio', '07:00', 'texto', 'Hora de inicio de jornada laboral'],
            ['horario_laboral_fin', '19:00', 'texto', 'Hora de fin de jornada laboral'],
        ];

        foreach ($configuraciones as [$clave, $valor, $tipo, $descripcion]) {
            Configuracion::firstOrCreate(
                ['clave' => $clave],
                ['valor' => $valor, 'tipo' => $tipo, 'descripcion' => $descripcion]
            );
        }
    }
}