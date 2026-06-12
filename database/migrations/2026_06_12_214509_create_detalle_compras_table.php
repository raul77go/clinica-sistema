<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalle_compras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compra_id')
                ->constrained('compras_medicamentos')->onDelete('cascade');
            $table->foreignId('medicamento_id')
                ->constrained('medicamentos')->onDelete('restrict');

            $table->integer('cantidad');
            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('subtotal', 12, 2);
            $table->date('fecha_vencimiento')->nullable(); // del lote comprado

            $table->timestamps();

            $table->index(['compra_id', 'medicamento_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_compras');
    }
};