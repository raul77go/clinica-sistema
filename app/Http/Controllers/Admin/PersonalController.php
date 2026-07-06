<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medico;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PersonalController extends Controller
{
    public function index(Request $request): View
    {
        $rolesPersonal = ['administrador', 'recepcionista', 'medico', 'farmaceutico'];

        $query = User::with(['roles', 'medico.especialidad'])
            ->whereHas('roles', fn($q) => $q->whereIn('name', $rolesPersonal))
            ->orderBy('name');

        if ($request->filled('rol')) {
            $query->role($request->rol);
        }

        if ($request->filled('buscar')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->buscar.'%')
                  ->orWhere('email', 'like', '%'.$request->buscar.'%');
            });
        }

        $personal = $query->paginate(15)->withQueryString();

        $stats = [
            'administradores' => User::role('administrador')->count(),
            'recepcionistas' => User::role('recepcionista')->count(),
            'medicos' => User::role('medico')->count(),
            'farmaceuticos' => User::role('farmaceutico')->count(),
        ];

        return view('admin.personal.index', compact('personal', 'stats'));
    }
}