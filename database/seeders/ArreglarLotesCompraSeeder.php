<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeder AISLADO y ADITIVO. No trunca ni modifica nada existente.
 *
 * Corrige un hueco de mis seeders anteriores: las compras se registraron
 * en `compras_medicamentos` + `detalle_compras` (sistema legacy), pero la
 * app real muestra el detalle de una compra a través de la relación
 * `CompraMedicamento::lotes()` (medicamento_lotes con compra_id), que
 * nunca se llenó para esas compras.
 *
 * Este seeder:
 * - Recorre TODAS las compras existentes.
 * - Si una compra ya tiene lotes (compra_id ya usado en medicamento_lotes),
 *   la deja intacta y no hace nada (por si ya la arreglaste a mano o
 *   corriste este seeder antes).
 * - Si no tiene lotes, busca sus `detalle_compras`, matchea cada
 *   medicamento por nombre contra `medicamento_catalogo`, y crea el lote
 *   correspondiente en `medicamento_lotes` con compra_id.
 * - Si una compra no tiene detalle_compras (ej. una creada manualmente
 *   sin items desde la app), la reporta y la deja tal cual — no hay datos
 *   de dónde sacar el lote.
 *
 * Ejecutar SOLO este seeder (no vuelve a correr LimpiarBaseSeeder ni nada
 * más), así no toca lo que ya tienes funcionando:
 *
 *   php artisan db:seed --class="Database\Seeders\ArreglarLotesCompraSeeder"
 */
class ArreglarLotesCompraSeeder extends Seeder
{
    public function run(): void
    {
        $compras = DB::table('compras_medicamentos')->get();

        $arregladas = 0;
        $yaTenianLotes = 0;
        $sinDetalle = 0;
        $sinMatchCatalogo = 0;

        foreach ($compras as $compra) {
            $tieneLotes = DB::table('medicamento_lotes')->where('compra_id', $compra->id)->exists();
            if ($tieneLotes) {
                $yaTenianLotes++;
                continue;
            }

            $detalles = DB::table('detalle_compras')->where('compra_id', $compra->id)->get();

            if ($detalles->isEmpty()) {
                $sinDetalle++;
                $this->command->warn("Compra #{$compra->id} ({$compra->numero_factura}) no tiene detalle_compras — se omite, no hay datos para crear el lote.");
                continue;
            }

            foreach ($detalles as $detalle) {
                $nombreMedicamento = DB::table('medicamentos')->where('id', $detalle->medicamento_id)->value('nombre');

                $catalogoId = $nombreMedicamento
                    ? DB::table('medicamento_catalogo')->where('nombre', $nombreMedicamento)->value('id')
                    : null;

                if (! $catalogoId) {
                    $sinMatchCatalogo++;
                    $this->command->warn("Compra #{$compra->id}: no se encontró en medicamento_catalogo un medicamento llamado '{$nombreMedicamento}' — se omite ese ítem.");
                    continue;
                }

                DB::table('medicamento_lotes')->insert([
                    'catalogo_id' => $catalogoId,
                    'compra_id' => $compra->id,
                    'numero_lote' => 'L-'.strtoupper(substr(md5($compra->id.'-'.$detalle->id), 0, 8)),
                    'stock_inicial' => $detalle->cantidad,
                    'stock_disponible' => $detalle->cantidad,
                    'precio_compra' => $detalle->precio_unitario,
                    'fecha_vencimiento' => $detalle->fecha_vencimiento,
                    'activo' => 1,
                    'created_at' => $detalle->created_at ?? $compra->created_at,
                    'updated_at' => $detalle->updated_at ?? $compra->updated_at,
                ]);
            }

            $arregladas++;
        }

        $this->command->info('');
        $this->command->info("Compras arregladas (lotes creados): {$arregladas}");
        $this->command->info("Compras que ya tenían lotes (sin tocar): {$yaTenianLotes}");
        $this->command->info("Compras sin detalle_compras (omitidas): {$sinDetalle}");
        if ($sinMatchCatalogo > 0) {
            $this->command->warn("Ítems sin match en medicamento_catalogo (omitidos): {$sinMatchCatalogo}");
        }
    }
}