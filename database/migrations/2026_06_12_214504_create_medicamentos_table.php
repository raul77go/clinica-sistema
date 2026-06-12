<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicamentos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->string('presentacion', 100)->nullable(); // tabletas, jarabe, etc.
            $table->string('concentracion', 50)->nullable(); // 500mg, 250ml, etc.
            $table->string('laboratorio', 100)->nullable();
            $table->string('proveedor', 150)->nullable();

            $table->integer('stock')->default(0);
            $table->integer('stock_minimo')->default(10); // para alertas
            $table->decimal('precio_compra', 10, 2)->default(0);
            $table->decimal('precio_venta', 10, 2)->default(0);
            $table->date('fecha_vencimiento')->nullable();

            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index('nombre');
            $table->index('fecha_vencimiento');
            $table->index('stock');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicamentos');
    }
};