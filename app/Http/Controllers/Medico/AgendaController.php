<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AgendaController extends Controller
{
    public function index(Request $request): View
    {
        $medico = Auth::user()->medico;

        $fecha = $request->filled('fecha') ? $request->fecha : now()->toDateString();

        $citas = Cita::with(['paciente', 'consulta'])
            ->where('medico_id', $medico->id)
            ->whereDate('fecha', $fecha)
            ->orderBy('hora_inicio')
            ->get();

        return view('medico.agenda.index', compact('citas', 'fecha'));
    }
}