<?php

namespace App\Http\Controllers\Farmacia;

use App\Http\Controllers\Controller;
use App\Models\Medicamento;
use App\Models\Receta;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'medicamentos_stock_bajo' => Medicamento::stockBajo()->activos()->count(),
            'medicamentos_por_vencer' => Medicamento::proximosAVencer()->activos()->count(),
            'recetas_pendientes' => Receta::where('estado_despacho', '!=', 'completo')->count(),
        ];

        $alertasStock = Medicamento::stockBajo()->activos()->get();
        $alertasVencimiento = Medicamento::proximosAVencer()->activos()->get();

        return view('farmacia.dashboard', compact('stats', 'alertasStock', 'alertasVencimiento'));
    }
}