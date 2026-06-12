<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recetas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consulta_id')
                ->constrained('consultas')->onDelete('cascade');
            $table->foreignId('medico_id')
                ->constrained('medicos')->onDelete('restrict');

            $table->date('fecha_emision');
            $table->text('indicaciones_generales')->nullable();

            $table->enum('estado_despacho', [
                'pendiente',
                'parcial',
                'completo',
            ])->default('pendiente');

            $table->timestamps();

            $table->index('consulta_id');
            $table->index('estado_despacho');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recetas');
    }
};