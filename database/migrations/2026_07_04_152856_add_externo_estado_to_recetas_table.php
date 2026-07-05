<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL no permite ALTER ENUM directamente, usamos MODIFY
        \DB::statement("ALTER TABLE recetas MODIFY COLUMN estado_despacho ENUM('pendiente','parcial','completo','externo') NOT NULL DEFAULT 'pendiente'");
    }

    public function down(): void
    {
        \DB::statement("ALTER TABLE recetas MODIFY COLUMN estado_despacho ENUM('pendiente','parcial','completo') NOT NULL DEFAULT 'pendiente'");
    }
};