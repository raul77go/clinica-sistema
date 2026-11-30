<?php

namespace App\Observers;

use App\Models\Auditoria;
use App\Models\MedicamentoCatalogo;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

/**
 * Auditoría automática del catálogo de medicamentos.
 * El stock se observa en MedicamentoLoteObserver, porque vive en los lotes.
 */
class MedicamentoObserver implements ShouldHandleEventsAfterCommit
{
    public function created(MedicamentoCatalogo $medicamento): void
    {
        Auditoria::registrar('crear', 'medicamentos', "Medicamento creado: {$medicamento->nombre_completo}");
    }

    public function updated(MedicamentoCatalogo $medicamento): void
    {
        $campos = implode(', ', array_diff(array_keys($medicamento->getChanges()), ['updated_at']));

        Auditoria::registrar('actualizar', 'medicamentos', "Medicamento actualizado: {$medicamento->nombre_completo}. Campos: {$campos}");
    }

    public function deleted(MedicamentoCatalogo $medicamento): void
    {
        Auditoria::registrar('eliminar', 'medicamentos', "Medicamento eliminado: {$medicamento->nombre_completo}");
    }
}
