<x-guest-layout>
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Iniciar sesión</h2>
        <p class="text-sm text-gray-500 mt-1">Accede a tu panel</p>
    </div>

    {{-- Session Status --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        {{-- Email Address --}}
        <div>
            <x-input-label for="email" :value="'Correo Electrónico'" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Password --}}
        <div>
            <x-input-label for="password" :value="'Contraseña'" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Remember Me --}}
        <div class="block">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-clinic-blue shadow-sm focus:ring-clinic-blue" name="remember">
                <span class="ms-2 text-sm text-gray-600">Recordarme</span>
            </label>
        </div>

        <div class="flex items-center justify-between pt-2">
            @if (Route::has('password.request'))
                <a class="text-sm text-gray-500 hover:text-clinic-blue transition" href="{{ route('password.request') }}">
                    ¿Olvidaste tu contraseña?
                </a>
            @endif

            <x-primary-button>
                Iniciar Sesión
            </x-primary-button>
        </div>

        <div class="text-center pt-4 border-t border-gray-100">
            <span class="text-sm text-gray-500">¿No tienes cuenta?</span>
            <a href="{{ route('register') }}" class="text-sm font-medium text-clinic-blue hover:underline ms-1">
                Regístrate
            </a>
        </div>
    </form>
</x-guest-layout>