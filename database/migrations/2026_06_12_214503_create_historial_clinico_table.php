<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historial_clinico', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')
                ->constrained('pacientes')->onDelete('cascade');
            $table->foreignId('consulta_id')->nullable()
                ->constrained('consultas')->onDelete('set null');

            $table->date('fecha');
            $table->string('tipo', 50)->default('consulta'); // consulta, nota, antecedente, etc.
            $table->text('descripcion');

            $table->foreignId('registrado_por')->nullable()
                ->constrained('users')->onDelete('set null');

            $table->timestamps();

            $table->index(['paciente_id', 'fecha']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_clinico');
    }
};