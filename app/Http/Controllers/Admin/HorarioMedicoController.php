<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\HorarioMedico;
use App\Models\Medico;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HorarioMedicoController extends Controller
{
    public function index(Request $request): View
    {
        $query = HorarioMedico::with(['medico.especialidad'])->orderBy('dia_semana');

        if ($request->filled('medico_id')) {
            $query->where('medico_id', $request->medico_id);
        }

        $horarios = $query->paginate(15)->withQueryString();
        $medicos = Medico::activos()->with('especialidad')->orderBy('apellidos')->get();

        return view('admin.horarios.index', compact('horarios', 'medicos'));
    }

    public function create(): View
    {
        $medicos = Medico::activos()->with('especialidad')->orderBy('apellidos')->get();

        return view('admin.horarios.create', compact('medicos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validar($request);

        // Verificar solapamiento de horarios para el mismo médico y día
        $solapamiento = HorarioMedico::where('medico_id', $data['medico_id'])
            ->where('dia_semana', $data['dia_semana'])
            ->where('activo', true)
            ->where(function ($q) use ($data) {
                $q->whereBetween('hora_inicio', [$data['hora_inicio'], $data['hora_fin']])
                  ->orWhereBetween('hora_fin', [$data['hora_inicio'], $data['hora_fin']])
                  ->orWhere(function ($q2) use ($data) {
                      $q2->where('hora_inicio', '<=', $data['hora_inicio'])
                         ->where('hora_fin', '>=', $data['hora_fin']);
                  });
            })->exists();

        if ($solapamiento) {
            return back()->withInput()
                ->with('error', 'Ya existe un horario que se solapa con este rango para ese médico y día.');
        }

        $horario = HorarioMedico::create($data);

        Auditoria::registrar('crear', 'horarios', "Horario creado para médico #{$data['medico_id']} día {$data['dia_semana']}");

        return redirect()->route('admin.horarios.index')
            ->with('success', 'Horario creado correctamente.');
    }

    public function edit(HorarioMedico $horario): View
    {
        $medicos = Medico::activos()->with('especialidad')->orderBy('apellidos')->get();

        return view('admin.horarios.edit', compact('horario', 'medicos'));
    }

    public function update(Request $request, HorarioMedico $horario): RedirectResponse
    {
        $data = $this->validar($request);

        $solapamiento = HorarioMedico::where('medico_id', $data['medico_id'])
            ->where('dia_semana', $data['dia_semana'])
            ->where('activo', true)
            ->where('id', '!=', $horario->id)
            ->where(function ($q) use ($data) {
                $q->whereBetween('hora_inicio', [$data['hora_inicio'], $data['hora_fin']])
                  ->orWhereBetween('hora_fin', [$data['hora_inicio'], $data['hora_fin']])
                  ->orWhere(function ($q2) use ($data) {
                      $q2->where('hora_inicio', '<=', $data['hora_inicio'])
                         ->where('hora_fin', '>=', $data['hora_fin']);
                  });
            })->exists();

        if ($solapamiento) {
            return back()->withInput()
                ->with('error', 'Ya existe un horario que se solapa con este rango para ese médico y día.');
        }

        $horario->update($data);

        Auditoria::registrar('actualizar', 'horarios', "Horario #{$horario->id} actualizado");

        return redirect()->route('admin.horarios.index')
            ->with('success', 'Horario actualizado correctamente.');
    }

    public function destroy(HorarioMedico $horario): RedirectResponse
    {
        $horario->update(['activo' => false]);

        Auditoria::registrar('desactivar', 'horarios', "Horario #{$horario->id} desactivado");

        return redirect()->route('admin.horarios.index')
            ->with('success', 'Horario desactivado correctamente.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'medico_id' => 'required|exists:medicos,id',
            'dia_semana' => 'required|integer|between:0,6',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
            'consultorio' => 'nullable|string|max:50',
            'activo' => 'boolean',
        ]);
    }
}