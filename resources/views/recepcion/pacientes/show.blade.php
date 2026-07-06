<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('recepcion.pacientes.index') }}" class="text-gray-400 hover:text-gray-600">
                    <x-heroicon-o-arrow-left class="w-5 h-5" />
                </a>
                <div>
                    <h1 class="text-xl font-bold text-gray-800">{{ $paciente->nombre_completo }}</h1>
                    <p class="text-sm text-gray-500">CI: {{ $paciente->ci }} · {{ $paciente->edad }} años</p>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('recepcion.pacientes.historial', $paciente) }}"
                   class="px-3 py-2 rounded-lg bg-gray-100 text-gray-600 text-sm hover:bg-gray-200 transition">
                    Ver historial
                </a>
                <a href="{{ route('recepcion.pacientes.edit', $paciente) }}"
                   class="px-3 py-2 rounded-lg bg-clinic-blue text-white text-sm hover:bg-blue-600 transition">
                    Editar
                </a>
                <a href="{{ route('recepcion.citas.create') }}?paciente_id={{ $paciente->id }}"
                   class="px-3 py-2 rounded-lg bg-clinic-green text-white text-sm hover:bg-green-600 transition">
                    Nueva cita
                </a>
            </div>
        </div>
    </x-slot>

    <div class="grid lg:grid-cols-2 gap-4">

        {{-- Datos personales --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                <x-heroicon-o-identification class="w-5 h-5 text-clinic-blue" />
                Datos personales
            </h2>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-400">Nombres</span>
                    <span class="font-medium text-gray-800">{{ $paciente->nombre_completo }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">CI</span>
                    <span class="font-mono text-gray-800">{{ $paciente->ci }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Fecha nacimiento</span>
                    <span class="text-gray-800">{{ $paciente->fecha_nacimiento->format('d/m/Y') }} ({{ $paciente->edad }} años)</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Género</span>
                    <span class="text-gray-800">{{ ucfirst($paciente->genero) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Teléfono</span>
                    <span class="text-gray-800">{{ $paciente->telefono ?? '—' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Dirección</span>
                    <span class="text-gray-800">{{ $paciente->direccion ?? '—' }}</span>
                </div>
            </div>
        </div>

        {{-- Datos clínicos --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                <x-heroicon-o-heart class="w-5 h-5 text-red-500" />
                Datos clínicos
            </h2>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-400">Tipo de sangre</span>
                    <span class="font-bold text-red-600">{{ $paciente->tipo_sangre ?? '—' }}</span>
                </div>
                @if ($paciente->alergias)
                    <div class="p-3 bg-red-50 border border-red-100 rounded-xl">
                        <p class="text-xs font-bold text-red-600 mb-1 flex items-center gap-1">
                            <x-heroicon-o-exclamation-triangle class="w-4 h-4" />
                            Alergias
                        </p>
                        <p class="text-sm text-red-700">{{ $paciente->alergias }}</p>
                    </div>
                @endif
                @if ($paciente->enfermedades_cronicas)
                    <div class="p-3 bg-amber-50 border border-amber-100 rounded-xl">
                        <p class="text-xs font-bold text-amber-600 mb-1">Enfermedades crónicas</p>
                        <p class="text-sm text-amber-700">{{ $paciente->enfermedades_cronicas }}</p>
                    </div>
                @endif
            </div>

            @if ($paciente->contacto_emergencia_nombre)
                <div class="mt-3 pt-3 border-t border-gray-100">
                    <p class="text-xs font-bold text-gray-400 mb-2">Contacto de emergencia</p>
                    <p class="text-sm font-medium text-gray-800">{{ $paciente->contacto_emergencia_nombre }}</p>
                    <p class="text-sm text-gray-600">{{ $paciente->contacto_emergencia_telefono }}</p>
                </div>
            @endif
        </div>

        {{-- Acceso web --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                <x-heroicon-o-computer-desktop class="w-5 h-5 text-clinic-blue" />
                Acceso web al sistema
            </h2>

            @if ($paciente->user)
                <div class="flex items-center gap-3 p-3 bg-green-50 border border-green-100 rounded-xl">
                    <x-heroicon-o-check-circle class="w-5 h-5 text-clinic-green flex-shrink-0" />
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $paciente->user->email }}</p>
                        <p class="text-xs text-gray-500">Cuenta activa desde {{ $paciente->user->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>
            @else
                <p class="text-sm text-gray-500 mb-3">Este paciente no tiene acceso web. Puedes crearle una cuenta para que pueda ver sus citas y recetas en línea.</p>

                <form method="POST" action="{{ route('recepcion.pacientes.crear-acceso', $paciente) }}"
                      class="space-y-3" x-data="{ visible: false }">
                    @csrf

                    <button type="button" @click="visible = !visible"
                            class="text-sm text-clinic-blue hover:underline flex items-center gap-1">
                        <x-heroicon-o-plus-circle class="w-4 h-4" />
                        Crear acceso web
                    </button>

                    <div x-show="visible" x-cloak class="space-y-3 border-t border-gray-100 pt-3">
                        <div>
                            <x-input-label for="email" value="Correo electrónico" />
                            <x-text-input id="email" name="email" type="email" required
                                           class="block mt-1 w-full" />
                            <x-input-error :messages="$errors->get('email')" class="mt-1" />
                        </div>
                        <div>
                            <x-input-label for="password" value="Contraseña temporal" />
                            <x-text-input id="password" name="password" type="password" required
                                           class="block mt-1 w-full" />
                            <x-input-error :messages="$errors->get('password')" class="mt-1" />
                        </div>
                        <div>
                            <x-input-label for="password_confirmation" value="Confirmar contraseña" />
                            <x-text-input id="password_confirmation" name="password_confirmation"
                                           type="password" required class="block mt-1 w-full" />
                        </div>
                        <button type="submit"
                                class="w-full py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                            Crear cuenta de acceso
                        </button>
                    </div>
                </form>
            @endif
        </div>

        {{-- Últimas citas --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="font-bold text-gray-800">Últimas citas</h2>
                <a href="{{ route('recepcion.citas.create') }}?paciente_id={{ $paciente->id }}"
                   class="text-xs text-clinic-blue hover:underline">+ Nueva cita</a>
            </div>
            @if ($ultimasCitas->isEmpty())
                <div class="p-6 text-center text-gray-400 text-sm">Sin citas registradas.</div>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach ($ultimasCitas as $cita)
                        <div class="px-5 py-3 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-800">{{ $cita->especialidad->nombre }}</p>
                                <p class="text-xs text-gray-400">
                                    {{ $cita->medico->nombre_completo }} ·
                                    {{ $cita->fecha->format('d/m/Y') }}
                                </p>
                            </div>
                            <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium"
                                  style="background-color: {{ $cita->color_estado }}20; color: {{ $cita->color_estado }};">
                                {{ $cita->estado_label }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>