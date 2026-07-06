<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use App\Models\HorarioMedico;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DisponibilidadController extends Controller
{
    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $medico = $user->medico;

        $horarios = HorarioMedico::where('medico_id', $medico->id)
            ->where('activo', true)
            ->orderBy('dia_semana')
            ->orderBy('hora_inicio')
            ->get();

        $dias = ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];
        $horariosPorDia = $horarios->groupBy('dia_semana');

        return view('medico.disponibilidad.index', compact('horarios', 'horariosPorDia', 'dias', 'medico'));
    }
}