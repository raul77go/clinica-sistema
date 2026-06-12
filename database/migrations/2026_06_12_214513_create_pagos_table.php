<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();

            // Relación polimórfica: puede pertenecer a una cita o a una venta_medicamento
            $table->string('pagable_type'); // 'Cita' o 'VentaMedicamento'
            $table->unsignedBigInteger('pagable_id');

            $table->decimal('monto', 10, 2);
            $table->enum('metodo', ['efectivo', 'qr'])->default('efectivo');
            $table->enum('estado', ['pendiente', 'pagado', 'rechazado'])->default('pendiente');

            $table->string('comprobante')->nullable(); // path de la imagen subida
            $table->string('referencia', 100)->nullable(); // número de referencia/transacción

            $table->foreignId('confirmado_por')->nullable()
                ->constrained('users')->onDelete('set null');
            $table->timestamp('confirmado_en')->nullable();

            $table->timestamps();

            $table->index(['pagable_type', 'pagable_id']);
            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};