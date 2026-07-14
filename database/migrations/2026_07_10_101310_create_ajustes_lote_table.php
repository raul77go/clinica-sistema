<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ajustes_lote', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lote_origen_id')
                ->constrained('medicamento_lotes')->onDelete('restrict');
            $table->foreignId('lote_destino_id')
                ->constrained('medicamento_lotes')->onDelete('restrict');
            $table->integer('cantidad');
            $table->text('motivo');
            $table->foreignId('registrado_por')
                ->constrained('users')->onDelete('restrict');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ajustes_lote');
    }
};