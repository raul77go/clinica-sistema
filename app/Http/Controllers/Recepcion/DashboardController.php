<?php

namespace App\Http\Controllers\Recepcion;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'citas_hoy' => Cita::delDia()->count(),
            'citas_pendientes' => Cita::pendientes()->count(),
            'citas_confirmadas_hoy' => Cita::delDia()->confirmadas()->count(),
        ];

        $citasHoy = Cita::with(['paciente', 'medico', 'especialidad'])
            ->delDia()
            ->orderBy('hora_inicio')
            ->get();

        return view('recepcion.dashboard', compact('stats', 'citasHoy'));
    }
}