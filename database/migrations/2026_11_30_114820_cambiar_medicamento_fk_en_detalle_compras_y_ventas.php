<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLAS = ['detalle_compras', 'detalle_ventas'];

    /**
     * Los controladores guardan IDs de medicamento_catalogo, pero las claves
     * foráneas seguían apuntando a la tabla antigua medicamentos.
     */
    public function up(): void
    {
        $this->cambiarReferencia('medicamento_catalogo');
    }

    public function down(): void
    {
        $this->cambiarReferencia('medicamentos');
    }

    private function cambiarReferencia(string $destino): void
    {
        // Se revisan ambas tablas antes de cambiar nada: en MySQL los cambios
        // de estructura no se pueden revertir con una transacción.
        foreach (self::TABLAS as $tabla) {
            $huerfanos = DB::table($tabla)
                ->whereNotIn('medicamento_id', DB::table($destino)->select('id'))
                ->count();

            if ($huerfanos > 0) {
                throw new RuntimeException("{$tabla} tiene {$huerfanos} filas cuyo medicamento no existe en {$destino}. No se cambió nada.");
            }
        }

        foreach (self::TABLAS as $tabla) {
            Schema::table($tabla, function (Blueprint $table) use ($destino) {
                $table->dropForeign(['medicamento_id']);

                $table->foreign('medicamento_id')
                    ->references('id')
                    ->on($destino)
                    ->onDelete('restrict');
            });
        }
    }
};
