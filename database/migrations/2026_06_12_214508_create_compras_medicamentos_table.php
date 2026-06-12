<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compras_medicamentos', function (Blueprint $table) {
            $table->id();
            $table->string('numero_factura', 100)->nullable();
            $table->string('proveedor', 150);
            $table->date('fecha_compra');
            $table->decimal('total', 12, 2)->default(0);

            $table->foreignId('registrado_por')
                ->constrained('users')->onDelete('restrict');

            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->index('fecha_compra');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compras_medicamentos');
    }
};