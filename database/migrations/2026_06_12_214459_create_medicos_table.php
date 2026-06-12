<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()
                ->constrained('users')->onDelete('cascade');
            $table->foreignId('especialidad_id')
                ->constrained('especialidades')->onDelete('restrict');

            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->string('ci', 20)->unique();
            $table->string('numero_colegiado', 50)->nullable(); // matrícula profesional
            $table->string('telefono', 20)->nullable();
            $table->text('biografia')->nullable(); // para mostrar en vista pública
            $table->string('foto')->nullable(); // path de la foto

            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index('especialidad_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicos');
    }
};