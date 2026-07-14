<?php

namespace App\Http\Controllers\Paciente;

use App\Http\Controllers\Controller;
use App\Models\HistorialClinico;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HistorialController extends Controller
{
    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $paciente = $user->paciente;

        $historial = HistorialClinico::where('paciente_id', $paciente->id)
            ->with([
                'consulta.cita.medico',
                'consulta.cita.especialidad',
                'consulta.recetas.detalles.medicamento',
            ])
            ->ordenadoReciente()
            ->paginate(10);

        return view('paciente.historial.index', compact('paciente', 'historial'));
    }
}
