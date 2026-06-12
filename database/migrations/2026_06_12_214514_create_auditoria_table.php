<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auditoria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()
                ->constrained('users')->onDelete('set null');

            $table->string('accion', 100); // ej: 'crear', 'actualizar', 'eliminar', 'login', etc.
            $table->string('modulo', 100); // ej: 'citas', 'pacientes', 'inventario'
            $table->text('descripcion')->nullable();

            $table->string('ip', 45)->nullable();
            $table->string('user_agent')->nullable();

            $table->timestamp('fecha')->useCurrent();

            $table->index(['modulo', 'fecha']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditoria');
    }
};