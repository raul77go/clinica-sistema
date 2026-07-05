<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\Especialidad;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EspecialidadController extends Controller
{
    public function index(): View
    {
        $especialidades = Especialidad::orderBy('nombre')->paginate(10);

        return view('admin.especialidades.index', compact('especialidades'));
    }

    public function create(): View
    {
        return view('admin.especialidades.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validar($request);

        $especialidad = Especialidad::create($data);

        Auditoria::registrar('crear', 'especialidades', "Especialidad creada: {$especialidad->nombre}");

        return redirect()->route('admin.especialidades.index')
            ->with('success', 'Especialidad creada correctamente.');
    }

    public function edit(Especialidad $especialidad): View
    {
        return view('admin.especialidades.edit', compact('especialidad'));
    }

    public function update(Request $request, Especialidad $especialidad): RedirectResponse
    {
        $data = $this->validar($request);

        $especialidad->update($data);

        Auditoria::registrar('actualizar', 'especialidades', "Especialidad actualizada: {$especialidad->nombre}");

        return redirect()->route('admin.especialidades.index')
            ->with('success', 'Especialidad actualizada correctamente.');
    }

    public function destroy(Especialidad $especialidad): RedirectResponse
    {
        if ($especialidad->medicos()->exists()) {
            return redirect()->route('admin.especialidades.index')
                ->with('error', 'No se puede eliminar: hay médicos asignados a esta especialidad.');
        }

        $nombre = $especialidad->nombre;
        $especialidad->delete();

        Auditoria::registrar('eliminar', 'especialidades', "Especialidad eliminada: {$nombre}");

        return redirect()->route('admin.especialidades.index')
            ->with('success', 'Especialidad eliminada correctamente.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
            'precio_base' => 'required|numeric|min:0',
            'duracion_consulta' => 'required|integer|min:10|max:240',
            'icono' => 'nullable|string|max:100',
            'activo' => 'boolean',
        ]);
    }
}