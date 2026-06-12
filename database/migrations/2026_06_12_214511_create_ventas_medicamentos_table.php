<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas_medicamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->nullable()
                ->constrained('pacientes')->onDelete('set null');
            $table->foreignId('receta_id')->nullable()
                ->constrained('recetas')->onDelete('set null');

            $table->date('fecha_venta');
            $table->decimal('total', 12, 2)->default(0);

            $table->foreignId('vendido_por')
                ->constrained('users')->onDelete('restrict');

            $table->timestamps();

            $table->index('fecha_venta');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas_medicamentos');
    }
};