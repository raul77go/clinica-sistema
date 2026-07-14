<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pacientes', function (Blueprint $table) {
            $table->decimal('credito', 10, 2)->default(0)->after('activo')
                ->comment('Crédito disponible para reagendar citas (válido 30 días desde no-show)');
            $table->timestamp('credito_expira_en')->nullable()->after('credito');
        });
    }

    public function down(): void
    {
        Schema::table('pacientes', function (Blueprint $table) {
            $table->dropColumn(['credito', 'credito_expira_en']);
        });
    }
};