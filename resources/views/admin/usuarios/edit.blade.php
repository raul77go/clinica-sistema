<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.usuarios.index') }}" class="text-gray-400 hover:text-gray-600">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <h1 class="text-xl font-bold text-gray-800">Editar Usuario</h1>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <form method="POST" action="{{ route('admin.usuarios.update', $usuario) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 space-y-4">
                <h2 class="font-bold text-gray-800">Datos de acceso</h2>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <x-input-label for="name" value="Nombre completo" />
                        <x-text-input id="name" name="name" type="text" required
                                       value="{{ old('name', $usuario->name) }}" class="block mt-1 w-full" />
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="email" value="Correo electrónico" />
                        <x-text-input id="email" name="email" type="email" required
                                       value="{{ old('email', $usuario->email) }}" class="block mt-1 w-full" />
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="telefono" value="Teléfono" />
                        <x-text-input id="telefono" name="telefono" type="text"
                                       value="{{ old('telefono', $usuario->telefono) }}" class="block mt-1 w-full" />
                    </div>

                    <div>
                        <x-input-label for="password" value="Nueva contraseña (dejar vacío para no cambiar)" />
                        <x-text-input id="password" name="password" type="password"
                                       class="block mt-1 w-full" />
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="password_confirmation" value="Confirmar nueva contraseña" />
                        <x-text-input id="password_confirmation" name="password_confirmation"
                                       type="password" class="block mt-1 w-full" />
                    </div>

                    <div class="sm:col-span-2">
                        <x-input-label value="Rol actual" />
                        <p class="mt-1 text-sm font-medium text-clinic-blue bg-blue-50 px-3 py-2 rounded-lg inline-block">
                            {{ ucfirst($usuario->getRoleNames()->first() ?? '—') }}
                        </p>
                        <p class="text-xs text-gray-400 mt-1">Para cambiar el rol, contacta al administrador principal.</p>
                    </div>

                    <div class="flex items-center gap-4 sm:col-span-2">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="activo" value="1"
                                   {{ $usuario->activo ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-clinic-blue focus:ring-clinic-blue" />
                            <span class="text-sm text-gray-700">Usuario activo</span>
                        </label>
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="excepcion_horario" value="1"
                                   {{ $usuario->excepcion_horario ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-clinic-blue focus:ring-clinic-blue" />
                            <span class="text-sm text-gray-700">Excepción de horario laboral</span>
                        </label>
                    </div>
                </div>
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-xl bg-clinic-blue text-white font-semibold text-sm hover:bg-blue-600 transition">
                Guardar Cambios
            </button>
        </form>
    </div>
</x-app-layout>