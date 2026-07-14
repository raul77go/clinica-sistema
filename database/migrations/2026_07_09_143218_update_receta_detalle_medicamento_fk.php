<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('receta_detalle', function (Blueprint $table) {
            // Eliminar FK antigua
            $table->dropForeign(['medicamento_id']);

            // Agregar nueva FK apuntando a medicamento_catalogo
            $table->foreign('medicamento_id')
                ->references('id')
                ->on('medicamento_catalogo')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::table('receta_detalle', function (Blueprint $table) {
            $table->dropForeign(['medicamento_id']);
            $table->foreign('medicamento_id')
                ->references('id')
                ->on('medicamentos')
                ->onDelete('restrict');
        });
    }
};