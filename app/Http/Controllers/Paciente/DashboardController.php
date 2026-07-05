<?php

namespace App\Http\Controllers\Paciente;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $paciente = Auth::user()->paciente;

        $proximasCitas = Cita::with(['medico', 'especialidad'])
            ->where('paciente_id', $paciente->id)
            ->where('fecha', '>=', now()->toDateString())
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->orderBy('fecha')
            ->orderBy('hora_inicio')
            ->take(5)
            ->get();

        $stats = [
            'proximas_citas' => $proximasCitas->count(),
            'citas_totales' => Cita::where('paciente_id', $paciente->id)->count(),
        ];

        return view('paciente.dashboard', compact('stats', 'proximasCitas', 'paciente'));
    }
}