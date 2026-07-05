<x-guest-layout>
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Crear cuenta de paciente</h2>
        <p class="text-sm text-gray-500 mt-1">Regístrate para agendar tus citas en línea</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div class="grid sm:grid-cols-2 gap-4">
            {{-- Nombres --}}
            <div>
                <x-input-label for="nombres" :value="'Nombres'" />
                <x-text-input id="nombres" class="block mt-1 w-full" type="text" name="nombres" :value="old('nombres')" required autofocus />
                <x-input-error :messages="$errors->get('nombres')" class="mt-2" />
            </div>

            {{-- Apellidos --}}
            <div>
                <x-input-label for="apellidos" :value="'Apellidos'" />
                <x-text-input id="apellidos" class="block mt-1 w-full" type="text" name="apellidos" :value="old('apellidos')" required />
                <x-input-error :messages="$errors->get('apellidos')" class="mt-2" />
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            {{-- CI --}}
            <div>
                <x-input-label for="ci" :value="'Cédula de Identidad'" />
                <x-text-input id="ci" class="block mt-1 w-full" type="text" name="ci" :value="old('ci')" required />
                <x-input-error :messages="$errors->get('ci')" class="mt-2" />
            </div>

            {{-- Teléfono --}}
            <div>
                <x-input-label for="telefono" :value="'Teléfono'" />
                <x-text-input id="telefono" class="block mt-1 w-full" type="text" name="telefono" :value="old('telefono')" />
                <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            {{-- Fecha de nacimiento --}}
            <div>
                <x-input-label for="fecha_nacimiento" :value="'Fecha de Nacimiento'" />
                <x-text-input id="fecha_nacimiento" class="block mt-1 w-full" type="date" name="fecha_nacimiento" :value="old('fecha_nacimiento')" required />
                <x-input-error :messages="$errors->get('fecha_nacimiento')" class="mt-2" />
            </div>

            {{-- Género --}}
            <div>
                <x-input-label for="genero" :value="'Género'" />
                <select id="genero" name="genero" required
                        class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-clinic-blue focus:ring-clinic-blue text-sm">
                    <option value="">Selecciona...</option>
                    <option value="masculino" @selected(old('genero') === 'masculino')>Masculino</option>
                    <option value="femenino" @selected(old('genero') === 'femenino')>Femenino</option>
                    <option value="otro" @selected(old('genero') === 'otro')>Otro</option>
                </select>
                <x-input-error :messages="$errors->get('genero')" class="mt-2" />
            </div>
        </div>

        {{-- Email --}}
        <div>
            <x-input-label for="email" :value="'Correo Electrónico'" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            {{-- Password --}}
            <div>
                <x-input-label for="password" :value="'Contraseña'" />
                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            {{-- Confirm Password --}}
            <div>
                <x-input-label for="password_confirmation" :value="'Confirmar Contraseña'" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <div class="flex items-center justify-end gap-4 pt-2">
            <a class="text-sm text-gray-500 hover:text-gray-800" href="{{ route('login') }}">
                ¿Ya tienes cuenta?
            </a>

            <x-primary-button class="bg-clinic-blue hover:bg-blue-600">
                Registrarme
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>