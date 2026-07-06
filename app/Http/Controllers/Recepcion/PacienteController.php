<?php

namespace App\Http\Controllers\Recepcion;

use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\HistorialClinico;
use App\Models\Paciente;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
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
                  ->orWhere('ci', 'like', '%'.$request->buscar.'%')
                  ->orWhere('telefono', 'like', '%'.$request->buscar.'%');
            });
        }

        $pacientes = $query->paginate(15)->withQueryString();

        return view('recepcion.pacientes.index', compact('pacientes'));
    }

    public function create(): View
    {
        return view('recepcion.pacientes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validar($request);

        $paciente = Paciente::create($data);

        Auditoria::registrar('crear', 'pacientes', "Paciente registrado: {$paciente->nombre_completo} CI: {$paciente->ci}");

        return redirect()->route('recepcion.pacientes.show', $paciente)
            ->with('success', 'Paciente registrado correctamente.');
    }

    public function show(Paciente $paciente): View
    {
        $paciente->load(['user', 'citas.especialidad', 'citas.medico']);

        $ultimasCitas = $paciente->citas()
            ->with(['especialidad', 'medico'])
            ->orderByDesc('fecha')
            ->take(5)
            ->get();

        return view('recepcion.pacientes.show', compact('paciente', 'ultimasCitas'));
    }

    public function edit(Paciente $paciente): View
    {
        return view('recepcion.pacientes.edit', compact('paciente'));
    }

    public function update(Request $request, Paciente $paciente): RedirectResponse
    {
        $data = $this->validar($request, $paciente->id);
        $paciente->update($data);

        Auditoria::registrar('actualizar', 'pacientes', "Paciente actualizado: {$paciente->nombre_completo}");

        return redirect()->route('recepcion.pacientes.show', $paciente)
            ->with('success', 'Datos del paciente actualizados.');
    }

    public function historial(Paciente $paciente): View
    {
        $historial = HistorialClinico::where('paciente_id', $paciente->id)
            ->with(['consulta.cita.medico.especialidad', 'consulta.recetas.detalles.medicamento'])
            ->ordenadoReciente()
            ->paginate(10);

        return view('recepcion.pacientes.historial', compact('paciente', 'historial'));
    }

    public function crearAcceso(Request $request, Paciente $paciente): RedirectResponse
    {
        if ($paciente->user_id) {
            return back()->with('error', 'Este paciente ya tiene acceso web.');
        }

        $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $paciente->nombre_completo,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'email_verified_at' => now(),
            'activo' => true,
        ]);

        $user->assignRole('paciente');

        $paciente->update(['user_id' => $user->id]);

        Auditoria::registrar('crear', 'pacientes', "Acceso web creado para paciente: {$paciente->nombre_completo}");

        return back()->with('success', "Acceso web creado. Email: {$request->email}");
    }

    private function validar(Request $request, ?int $ignorarId = null): array
    {
        return $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'ci' => 'required|string|max:20|unique:pacientes,ci' . ($ignorarId ? ",{$ignorarId}" : ''),
            'fecha_nacimiento' => 'required|date|before:today',
            'genero' => 'required|in:masculino,femenino,otro',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'tipo_sangre' => 'nullable|in:O+,O-,A+,A-,B+,B-,AB+,AB-',
            'alergias' => 'nullable|string',
            'enfermedades_cronicas' => 'nullable|string',
            'contacto_emergencia_nombre' => 'nullable|string|max:100',
            'contacto_emergencia_telefono' => 'nullable|string|max:20',
            'activo' => 'boolean',
        ]);
    }
}