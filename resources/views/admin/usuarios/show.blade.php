<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.usuarios.index') }}" class="text-gray-400 hover:text-gray-600">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <h1 class="text-xl font-bold text-gray-800">{{ $usuario->name }}</h1>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto space-y-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-4 mb-4 pb-4 border-b border-gray-100">
                <div class="w-14 h-14 rounded-full bg-clinic-blue text-white flex items-center justify-center text-2xl font-bold">
                    {{ substr($usuario->name, 0, 1) }}
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-lg">{{ $usuario->name }}</p>
                    <p class="text-sm text-gray-500">{{ $usuario->email }}</p>
                    <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-blue-50 text-clinic-blue">
                        {{ ucfirst($usuario->getRoleNames()->first() ?? '—') }}
                    </span>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-400">Teléfono</p>
                    <p class="font-medium text-gray-800">{{ $usuario->telefono ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Estado</p>
                    <p class="font-medium {{ $usuario->activo ? 'text-clinic-green' : 'text-red-500' }}">
                        {{ $usuario->activo ? 'Activo' : 'Inactivo' }}
                    </p>
                </div>
                <div>
                    <p class="text-gray-400">Email verificado</p>
                    <p class="font-medium text-gray-800">
                        {{ $usuario->email_verified_at ? $usuario->email_verified_at->format('d/m/Y') : 'No verificado' }}
                    </p>
                </div>
                <div>
                    <p class="text-gray-400">Excepción horario</p>
                    <p class="font-medium {{ $usuario->excepcion_horario ? 'text-amber-600' : 'text-gray-800' }}">
                        {{ $usuario->excepcion_horario ? 'Sí (sin restricción)' : 'No' }}
                    </p>
                </div>
            </div>

            @if ($usuario->medico)
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-xs font-bold text-gray-400 uppercase mb-2">Datos del médico</p>
                    <div class="grid sm:grid-cols-2 gap-3 text-sm">
                        <div>
                            <p class="text-gray-400">Especialidad</p>
                            <p class="font-medium text-gray-800">{{ $usuario->medico->especialidad->nombre }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400">N° Colegiado</p>
                            <p class="font-medium text-gray-800">{{ $usuario->medico->numero_colegiado ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="mt-4 pt-4 border-t border-gray-100 flex gap-2">
                <a href="{{ route('admin.usuarios.edit', $usuario) }}"
                   class="px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                    Editar
                </a>
                @if ($usuario->id !== auth()->id())
                    <form method="POST" action="{{ route('admin.usuarios.destroy', $usuario) }}"
                          onsubmit="return confirm('¿Desactivar este usuario?')">
                        @csrf @method('DELETE')
                        <button class="px-4 py-2 rounded-lg bg-red-50 text-red-500 text-sm font-medium hover:bg-red-100 transition">
                            Desactivar
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>