<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receta_detalle', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receta_id')
                ->constrained('recetas')->onDelete('cascade');
            $table->foreignId('medicamento_id')
                ->constrained('medicamentos')->onDelete('restrict');

            $table->string('dosis', 100); // ej: "500mg cada 8 horas"
            $table->string('via_administracion', 50)->nullable(); // oral, tópica, etc.
            $table->integer('duracion_dias')->nullable();
            $table->integer('cantidad_prescrita'); // cantidad total a entregar
            $table->integer('cantidad_entregada')->default(0);
            $table->text('indicaciones')->nullable();

            $table->enum('estado', ['pendiente', 'parcial', 'entregado'])->default('pendiente');

            $table->timestamps();

            $table->index(['receta_id', 'medicamento_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receta_detalle');
    }
};