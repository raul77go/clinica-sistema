<?php

namespace App\Console\Commands;

use App\Models\Cita;
use App\Models\Configuracion;
use App\Notifications\RecordatorioCita;
use Illuminate\Console\Command;

class EnviarRecordatoriosCitas extends Command
{
    protected $signature = 'citas:recordatorios';
    protected $description = 'Envía recordatorios de citas programadas para mañana';

    public function handle(): void
    {
        $horasAntes = (int) Configuracion::obtener('citas_recordatorio_horas_antes', 24);
        $fechaObjetivo = now()->addHours($horasAntes)->toDateString();

        $citas = Cita::with(['paciente.user', 'medico.horarios', 'especialidad'])
            ->whereDate('fecha', $fechaObjetivo)
            ->whereIn('estado', ['confirmada', 'pendiente'])
            ->whereHas('paciente.user')
            ->get();

        $enviados = 0;

        foreach ($citas as $cita) {
            if ($cita->paciente->user) {
                $cita->paciente->user->notify(new RecordatorioCita($cita));
                $enviados++;
            }
        }

        $this->info("Recordatorios enviados: {$enviados} para la fecha {$fechaObjetivo}");
    }
}