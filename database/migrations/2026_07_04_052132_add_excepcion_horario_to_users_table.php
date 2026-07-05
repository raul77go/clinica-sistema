<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('excepcion_horario')->default(false)
                ->after('activo')
                ->comment('Si es true, el usuario puede iniciar sesión fuera del horario laboral configurado');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('excepcion_horario');
        });
    }
};