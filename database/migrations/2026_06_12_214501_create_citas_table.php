<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')
                ->constrained('pacientes')->onDelete('cascade');
            $table->foreignId('medico_id')
                ->constrained('medicos')->onDelete('cascade');
            $table->foreignId('especialidad_id')
                ->constrained('especialidades')->onDelete('restrict');

            $table->date('fecha');
            $table->time('hora_inicio');
            $table->time('hora_fin');

            $table->enum('estado', [
                'pendiente',
                'confirmada',
                'atendida',
                'cancelada',
                'no_asistio',
            ])->default('pendiente');

            $table->text('motivo')->nullable(); // motivo de consulta indicado por el paciente
            $table->text('notas_cancelacion')->nullable();

            // quién registró la cita (paciente vía web, recepcionista, etc.)
            $table->foreignId('creado_por')->nullable()
                ->constrained('users')->onDelete('set null');

            $table->timestamps();

            $table->index(['medico_id', 'fecha', 'hora_inicio']);
            $table->index(['paciente_id', 'fecha']);
            $table->index('estado');

            // evita doble-agendamiento exacto del mismo médico en el mismo slot
            $table->unique(['medico_id', 'fecha', 'hora_inicio'], 'uq_medico_fecha_hora');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};