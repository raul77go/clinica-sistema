<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cita_id')->unique()
                ->constrained('citas')->onDelete('cascade');

            $table->timestamp('iniciada_en')->nullable();
            $table->timestamp('finalizada_en')->nullable();

            $table->text('motivo_consulta')->nullable();
            $table->text('diagnostico')->nullable();
            $table->text('observaciones')->nullable();

            // signos vitales básicos (opcional pero útil)
            $table->decimal('peso', 5, 2)->nullable();
            $table->decimal('talla', 5, 2)->nullable();
            $table->decimal('presion_sistolica', 5, 2)->nullable();
            $table->decimal('presion_diastolica', 5, 2)->nullable();
            $table->decimal('temperatura', 4, 1)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultas');
    }
};