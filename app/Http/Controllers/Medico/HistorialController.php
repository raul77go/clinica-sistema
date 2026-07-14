<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use App\Models\HistorialClinico;
use App\Models\Paciente;
use Illuminate\View\View;

class HistorialController extends Controller
{
    public function show(Paciente $paciente): View
    {
        $historial = HistorialClinico::where('paciente_id', $paciente->id)
            ->with([
                'consulta.cita.medico.especialidad',
                'consulta.recetas.detalles.medicamento', // ← ya existe
            ])
            ->ordenadoReciente()
            ->paginate(10);

        return view('medico.historial.show', compact('paciente', 'historial'));
    }
}
