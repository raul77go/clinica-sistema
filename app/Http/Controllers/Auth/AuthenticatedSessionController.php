<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Configuracion;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;
use App\Models\Auditoria;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        /** @var User $user */
        $user = Auth::user();

        if ($this->fueraDeHorarioLaboral($user)) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Tu acceso está restringido a tu horario laboral. Por favor, inicia sesión dentro del horario establecido por la clínica.',
            ]);
        }
        Auditoria::registrar('login', 'auth', "Inicio de sesión: {$user->email}");

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Determina si el usuario tiene restricción de horario y si está fuera de él.
     */
    private function fueraDeHorarioLaboral(User $user): bool
    {
        // Solo aplica a recepcionistas y farmacéuticos
        if (! $user->hasRole(['recepcionista', 'farmaceutico'])) {
            return false;
        }

        // Excepción individual configurada por el administrador
        if ($user->excepcion_horario) {
            return false;
        }

        $diasPermitidos = explode(',', Configuracion::obtener('horario_laboral_dias', '1,2,3,4,5,6'));
        $horaInicio = Configuracion::obtener('horario_laboral_inicio', '07:00');
        $horaFin = Configuracion::obtener('horario_laboral_fin', '19:00');

        $ahora = now();
        $diaActual = (string) $ahora->dayOfWeek; // 0 (domingo) a 6 (sábado)
        $horaActual = $ahora->format('H:i');

        if (! in_array($diaActual, $diasPermitidos, true)) {
            return true;
        }

        if ($horaActual < $horaInicio || $horaActual > $horaFin) {
            return true;
        }

        return false;
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            Auditoria::registrar('logout', 'auth', "Cierre de sesión: {$user->email}");
        }
        
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
