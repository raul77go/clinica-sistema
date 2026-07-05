<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UsuarioController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with('roles')->orderBy('name');

        if ($request->filled('buscar')) {
            $query->where('name', 'like', '%'.$request->buscar.'%')
                  ->orWhere('email', 'like', '%'.$request->buscar.'%');
        }

        if ($request->filled('rol')) {
            $query->role($request->rol);
        }

        $usuarios = $query->paginate(15)->withQueryString();
        $roles = Role::orderBy('name')->get();

        return view('admin.usuarios.index', compact('usuarios', 'roles'));
    }

    public function create(): View
    {
        $roles = Role::orderBy('name')->get();
        $especialidades = \App\Models\Especialidad::activas()->orderBy('nombre')->get();

        return view('admin.usuarios.create', compact('roles', 'especialidades'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'rol' => 'required|exists:roles,name',
            'telefono' => 'nullable|string|max:20',
            'activo' => 'boolean',
            'excepcion_horario' => 'boolean',
            // Datos de médico (si el rol es médico)
            'nombres' => 'required_if:rol,medico|nullable|string|max:100',
            'apellidos' => 'required_if:rol,medico|nullable|string|max:100',
            'ci' => 'required_if:rol,medico|nullable|string|max:20',
            'especialidad_id' => 'required_if:rol,medico|nullable|exists:especialidades,id',
            'numero_colegiado' => 'nullable|string|max:50',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'telefono' => $request->telefono,
            'activo' => $request->boolean('activo', true),
            'excepcion_horario' => $request->boolean('excepcion_horario', false),
            'email_verified_at' => now(),
        ]);

        $user->assignRole($request->rol);

        // Si es médico, crear registro en médicos
        if ($request->rol === 'medico') {
            Medico::create([
                'user_id' => $user->id,
                'especialidad_id' => $request->especialidad_id,
                'nombres' => $request->nombres,
                'apellidos' => $request->apellidos,
                'ci' => $request->ci,
                'numero_colegiado' => $request->numero_colegiado,
                'activo' => true,
            ]);
        }

        // Si es paciente, crear registro en pacientes
        if ($request->rol === 'paciente') {
            Paciente::create([
                'user_id' => $user->id,
                'nombres' => explode(' ', $request->name)[0] ?? $request->name,
                'apellidos' => implode(' ', array_slice(explode(' ', $request->name), 1)) ?: '—',
                'ci' => $request->ci ?? '00000000',
                'fecha_nacimiento' => now()->subYears(30)->toDateString(),
                'genero' => 'otro',
                'activo' => true,
            ]);
        }

        Auditoria::registrar('crear', 'usuarios', "Usuario creado: {$user->email} con rol {$request->rol}");

        return redirect()->route('admin.usuarios.index')
            ->with('success', "Usuario {$user->name} creado correctamente.");
    }

    public function show(User $usuario): View
    {
        $usuario->load(['roles', 'medico.especialidad', 'paciente']);

        return view('admin.usuarios.show', compact('usuario'));
    }

    public function edit(User $usuario): View
    {
        $roles = Role::orderBy('name')->get();
        $especialidades = \App\Models\Especialidad::activas()->orderBy('nombre')->get();
        $usuario->load(['roles', 'medico']);

        return view('admin.usuarios.edit', compact('usuario', 'roles', 'especialidades'));
    }

    public function update(Request $request, User $usuario): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$usuario->id,
            'password' => 'nullable|string|min:8|confirmed',
            'telefono' => 'nullable|string|max:20',
            'activo' => 'boolean',
            'excepcion_horario' => 'boolean',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'activo' => $request->boolean('activo'),
            'excepcion_horario' => $request->boolean('excepcion_horario'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $usuario->update($data);

        Auditoria::registrar('actualizar', 'usuarios', "Usuario actualizado: {$usuario->email}");

        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $usuario): RedirectResponse
    {
        if ($usuario->id === auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propio usuario.');
        }

        $usuario->update(['activo' => false]);

        Auditoria::registrar('desactivar', 'usuarios', "Usuario desactivado: {$usuario->email}");

        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuario desactivado correctamente.');
    }
}