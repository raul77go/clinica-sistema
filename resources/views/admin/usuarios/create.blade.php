<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.usuarios.index') }}" class="text-gray-400 hover:text-gray-600">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <h1 class="text-xl font-bold text-gray-800">Nuevo Usuario</h1>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto"
         x-data="{ rol: '' }">

        <form method="POST" action="{{ route('admin.usuarios.store') }}" class="space-y-5">
            @csrf

            {{-- Datos básicos --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 space-y-4">
                <h2 class="font-bold text-gray-800">Datos de acceso</h2>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <x-input-label for="name" value="Nombre completo" />
                        <x-text-input id="name" name="name" type="text" required
                                       value="{{ old('name') }}" class="block mt-1 w-full" />
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="email" value="Correo electrónico" />
                        <x-text-input id="email" name="email" type="email" required
                                       value="{{ old('email') }}" class="block mt-1 w-full" />
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="telefono" value="Teléfono" />
                        <x-text-input id="telefono" name="telefono" type="text"
                                       value="{{ old('telefono') }}" class="block mt-1 w-full" />
                    </div>

                    <div>
                        <x-input-label for="password" value="Contraseña" />
                        <x-text-input id="password" name="password" type="password" required
                                       class="block mt-1 w-full" />
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="password_confirmation" value="Confirmar contraseña" />
                        <x-text-input id="password_confirmation" name="password_confirmation"
                                       type="password" required class="block mt-1 w-full" />
                    </div>

                    <div>
                        <x-input-label for="rol" value="Rol" />
                        <select id="rol" name="rol" x-model="rol" required
                                class="block mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                            <option value="">Selecciona un rol...</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->name }}" @selected(old('rol') === $role->name)>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('rol')" class="mt-1" />
                    </div>

                    <div class="flex items-center gap-4 sm:col-span-2">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="activo" value="1" checked
                                   class="rounded border-gray-300 text-clinic-blue focus:ring-clinic-blue" />
                            <span class="text-sm text-gray-700">Usuario activo</span>
                        </label>
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="excepcion_horario" value="1"
                                   class="rounded border-gray-300 text-clinic-blue focus:ring-clinic-blue" />
                            <span class="text-sm text-gray-700">Excepción de horario laboral</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Datos adicionales si es médico --}}
            <div x-show="rol === 'medico'" x-cloak
                 class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 space-y-4">
                <h2 class="font-bold text-gray-800">Datos del médico</h2>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="nombres" value="Nombres" />
                        <x-text-input id="nombres" name="nombres" type="text"
                                       value="{{ old('nombres') }}" class="block mt-1 w-full" />
                        <x-input-error :messages="$errors->get('nombres')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="apellidos" value="Apellidos" />
                        <x-text-input id="apellidos" name="apellidos" type="text"
                                       value="{{ old('apellidos') }}" class="block mt-1 w-full" />
                        <x-input-error :messages="$errors->get('apellidos')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="ci" value="CI" />
                        <x-text-input id="ci" name="ci" type="text"
                                       value="{{ old('ci') }}" class="block mt-1 w-full" />
                        <x-input-error :messages="$errors->get('ci')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="numero_colegiado" value="N° Colegiado" />
                        <x-text-input id="numero_colegiado" name="numero_colegiado" type="text"
                                       value="{{ old('numero_colegiado') }}" class="block mt-1 w-full" />
                    </div>
                    <div class="sm:col-span-2">
                        <x-input-label for="especialidad_id" value="Especialidad" />
                        <select id="especialidad_id" name="especialidad_id"
                                class="block mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                            <option value="">Selecciona especialidad...</option>
                            @foreach ($especialidades as $esp)
                                <option value="{{ $esp->id }}" @selected(old('especialidad_id') == $esp->id)>
                                    {{ $esp->nombre }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('especialidad_id')" class="mt-1" />
                    </div>
                </div>
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-xl bg-clinic-blue text-white font-semibold text-sm hover:bg-blue-600 transition shadow-lg shadow-blue-200">
                Crear Usuario
            </button>
        </form>
    </div>
</x-app-layout>