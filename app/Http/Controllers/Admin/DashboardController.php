<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\Medicamento;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'pacientes_total' => Paciente::activos()->count(),
            'medicos_total' => Medico::activos()->count(),
            'citas_hoy' => Cita::delDia()->count(),
            'citas_pendientes' => Cita::pendientes()->count(),
            'medicamentos_stock_bajo' => Medicamento::stockBajo()->activos()->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}