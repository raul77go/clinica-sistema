<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $medico = Auth::user()->medico;

        $citasHoy = Cita::with(['paciente', 'especialidad'])
            ->where('medico_id', $medico->id)
            ->delDia()
            ->orderBy('hora_inicio')
            ->get();

        $stats = [
            'citas_hoy' => $citasHoy->count(),
            'citas_pendientes_hoy' => $citasHoy->where('estado', 'pendiente')->count()
                + $citasHoy->where('estado', 'confirmada')->count(),
            'citas_atendidas_hoy' => $citasHoy->where('estado', 'atendida')->count(),
        ];

        return view('medico.dashboard', compact('stats', 'citasHoy', 'medico'));
    }
}