<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class DashboardRedirectController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        return match (true) {
            $user->hasRole('administrador') => redirect()->route('admin.dashboard'),
            $user->hasRole('recepcionista') => redirect()->route('recepcion.dashboard'),
            $user->hasRole('medico') => redirect()->route('medico.dashboard'),
            $user->hasRole('farmaceutico') => redirect()->route('farmacia.dashboard'),
            $user->hasRole('paciente') => redirect()->route('paciente.dashboard'),
            default => redirect()->route('home')->with('error', 'No tienes un rol asignado. Contacta al administrador.'),
        };
    }
}