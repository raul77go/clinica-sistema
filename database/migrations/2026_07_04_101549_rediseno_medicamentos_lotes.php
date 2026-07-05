<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabla maestra de medicamentos (catálogo)
        Schema::create('medicamento_catalogo', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->string('concentracion', 50)->nullable();
            $table->string('unidad', 50)->default('unidades');
            $table->string('laboratorio', 100)->nullable();
            $table->decimal('precio_venta', 10, 2)->default(0);
            $table->integer('stock_minimo')->default(10);
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index('nombre');
            // Unicidad: mismo nombre + concentración + laboratorio = mismo medicamento
            $table->unique(['nombre', 'concentracion', 'laboratorio'], 'uq_medicamento');
        });

        // 2. Tabla de lotes (cada compra genera un lote)
        Schema::create('medicamento_lotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('catalogo_id')
                ->constrained('medicamento_catalogo')->onDelete('restrict');
            $table->foreignId('compra_id')->nullable()
                ->constrained('compras_medicamentos')->onDelete('set null');

            $table->string('numero_lote', 100)->nullable();
            $table->integer('stock_inicial');
            $table->integer('stock_disponible'); // va bajando con despachos
            $table->decimal('precio_compra', 10, 2)->default(0);
            $table->date('fecha_vencimiento')->nullable();
            $table->boolean('activo')->default(true);

            $table->timestamps();

            // Para FIFO: ordenar por fecha_vencimiento ascendente
            $table->index(['catalogo_id', 'fecha_vencimiento']);
            $table->index(['catalogo_id', 'stock_disponible']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicamento_lotes');
        Schema::dropIfExists('medicamento_catalogo');
    }
};