<?php

namespace App\Http\Controllers\Paciente;

use App\Http\Controllers\Controller;
use App\Models\Receta;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RecetaController extends Controller
{
    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $paciente = $user->paciente;

        $recetas = Receta::whereHas('consulta.cita', fn($q) =>
            $q->where('paciente_id', $paciente->id)
        )
        ->with(['medico', 'detalles.medicamento', 'consulta.cita.especialidad'])
        ->orderByDesc('fecha_emision')
        ->paginate(10);

        return view('paciente.recetas.index', compact('recetas'));
    }

    public function show(Receta $receta): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $paciente = $user->paciente;

        // Verificar que la receta pertenece al paciente
        if ($receta->consulta->cita->paciente_id !== $paciente->id) {
            abort(403);
        }

        $receta->load(['medico', 'detalles.medicamento', 'consulta.cita.especialidad']);

        return view('paciente.recetas.show', compact('receta'));
    }
}