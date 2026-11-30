<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeder AISLADO, de un solo uso: elimina las 3 compras de prueba
 * (CEV-2026-00001/00002/00003) que quedaron con datos inconsistentes
 * por el bug del controlador (medicamento_id mal guardado) combinado
 * con mi reparación anterior. No toca ninguna otra compra ni ningún
 * otro dato.
 *
 * Ejecutar:
 *   php artisan db:seed --class="Database\Seeders\LimpiarComprasPruebaSeeder"
 */
class LimpiarComprasPruebaSeeder extends Seeder
{
    private const NUMEROS_A_BORRAR = [
        'CEV-2026-00001',
        'CEV-2026-00002',
        'CEV-2026-00003',
    ];

    public function run(): void
    {
        $compras = DB::table('compras_medicamentos')
            ->whereIn('numero_factura', self::NUMEROS_A_BORRAR)
            ->get();

        if ($compras->isEmpty()) {
            $this->command->info('No se encontraron compras con esos números. Nada que hacer.');
            return;
        }

        foreach ($compras as $compra) {
            $lotesBorrados = DB::table('medicamento_lotes')->where('compra_id', $compra->id)->delete();
            // detalle_compras se borra solo por el ON DELETE CASCADE de la FK
            DB::table('compras_medicamentos')->where('id', $compra->id)->delete();

            $this->command->info("Eliminada {$compra->numero_factura} (id {$compra->id}) — {$lotesBorrados} lote(s) asociado(s) también eliminados.");
        }

        $this->command->info('Listo. Ya puedes volver a registrar esas compras de prueba desde el formulario una vez apliques el fix del controlador.');
    }
}