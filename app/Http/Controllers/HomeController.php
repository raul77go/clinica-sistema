<?php

namespace App\Http\Controllers;

use App\Models\Configuracion;
use App\Models\Especialidad;
use App\Models\Medico;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $clinica = [
            'nombre' => Configuracion::obtener('clinica_nombre'),
            'slogan' => Configuracion::obtener('clinica_slogan'),
            'historia' => Configuracion::obtener('clinica_historia'),
            'mision' => Configuracion::obtener('clinica_mision'),
            'vision' => Configuracion::obtener('clinica_vision'),
            'compromiso' => Configuracion::obtener('clinica_compromiso'),
            'direccion' => Configuracion::obtener('clinica_direccion'),
            'telefono' => Configuracion::obtener('clinica_telefono'),
            'email' => Configuracion::obtener('clinica_email'),
            'horario' => Configuracion::obtener('clinica_horario_general'),
        ];

        $especialidades = Especialidad::activas()->get();
        $medicos = Medico::activos()->with('especialidad')->get();

        return view('welcome', compact('clinica', 'especialidades', 'medicos'));
    }
}