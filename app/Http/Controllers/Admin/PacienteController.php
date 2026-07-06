<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paciente;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PacienteController extends Controller
{
    public function index(Request $request): View
    {
        $query = Paciente::with('user')->orderBy('apellidos');

        if ($request->filled('buscar')) {
            $query->where(function ($q) use ($request) {
                $q->where('nombres', 'like', '%'.$request->buscar.'%')
                  ->orWhere('apellidos', 'like', '%'.$request->buscar.'%')
                  ->orWhere('ci', 'like', '%'.$request->buscar.'%');
            });
        }

        if ($request->filled('genero')) {
            $query->where('genero', $request->genero);
        }

        $pacientes = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => Paciente::count(),
            'activos' => Paciente::activos()->count(),
            'con_cuenta' => Paciente::whereNotNull('user_id')->count(),
            'sin_cuenta' => Paciente::whereNull('user_id')->count(),
        ];

        return view('admin.pacientes.index', compact('pacientes', 'stats'));
    }
}