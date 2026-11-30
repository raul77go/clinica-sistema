<?php

namespace App\Observers;

use App\Models\MedicamentoCatalogo;
use App\Models\MedicamentoLote;
use App\Models\User;
use App\Notifications\StockBajo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

/**
 * Avisa a los farmacéuticos cuando el stock total de un medicamento
 * (suma de sus lotes activos) cruza el stock mínimo hacia abajo.
 *
 * No implementa ShouldHandleEventsAfterCommit a propósito: tras el commit,
 * getOriginal() ya no tiene el valor anterior y, si se descontaron varios lotes,
 * solo se vería el total final. El cruce se calcula al momento y únicamente
 * el aviso espera al commit; si la transacción se revierte, no se envía.
 */
class MedicamentoLoteObserver
{
    public function updated(MedicamentoLote $lote): void
    {
        if (! $lote->activo || ! $lote->wasChanged('stock_disponible')) {
            return;
        }

        $descontado = $lote->getOriginal('stock_disponible') - $lote->stock_disponible;
        $medicamento = MedicamentoCatalogo::find($lote->catalogo_id);

        if ($descontado <= 0 || ! $medicamento?->activo) {
            return;
        }

        $stockActual = $medicamento->stock_total;
        $stockAnterior = $stockActual + $descontado;

        if ($stockAnterior > $medicamento->stock_minimo && $stockActual <= $medicamento->stock_minimo) {
            DB::afterCommit(fn () => $this->notificarFarmaceuticos($medicamento));
        }
    }

    private function notificarFarmaceuticos(MedicamentoCatalogo $medicamento): void
    {
        // Un ajuste entre lotes puede bajar el total y reponerlo en la misma transacción
        $stock = $medicamento->stock_total;

        if ($stock > $medicamento->stock_minimo) {
            return;
        }

        // whereHas no lanza excepción si el rol todavía no existe
        $farmaceuticos = User::whereHas('roles', fn ($q) => $q->where('name', 'farmaceutico'))->get();

        Notification::send($farmaceuticos, new StockBajo($medicamento, $stock));
    }
}
