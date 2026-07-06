<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-800">Pacientes</h1>
                <p class="text-sm text-gray-500">Registro y gestión de pacientes</p>
            </div>
            <a href="{{ route('recepcion.pacientes.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                <x-heroicon-o-plus class="w-4 h-4" />
                Nuevo paciente
            </a>
        </div>
    </x-slot>

    {{-- Búsqueda --}}
    <form method="GET" action="{{ route('recepcion.pacientes.index') }}" class="mb-4">
        <div class="relative">
            <x-heroicon-o-magnifying-glass class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
            <input type="text" name="buscar" value="{{ request('buscar') }}"
                   placeholder="Buscar por nombre, apellido, CI o teléfono..."
                   class="w-full rounded-xl border-gray-300 pl-10 text-sm focus:border-clinic-blue focus:ring-clinic-blue"
                   id="buscar-input" autocomplete="off" />
        </div>
    </form>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if ($pacientes->isEmpty())
            <div class="p-10 text-center text-gray-400">
                <x-heroicon-o-identification class="w-10 h-10 mx-auto mb-2" />
                <p class="text-sm">
                    @if(request('buscar'))
                        No se encontraron pacientes con "{{ request('buscar') }}".
                    @else
                        No hay pacientes registrados.
                    @endif
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-left">
                        <tr>
                            <th class="px-4 py-3 font-medium">Paciente</th>
                            <th class="px-4 py-3 font-medium">CI</th>
                            <th class="px-4 py-3 font-medium">Edad</th>
                            <th class="px-4 py-3 font-medium">Teléfono</th>
                            <th class="px-4 py-3 font-medium">Sangre</th>
                            <th class="px-4 py-3 font-medium">Acceso web</th>
                            <th class="px-4 py-3 font-medium">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($pacientes as $paciente)
                            <tr class="hover:bg-gray-50 transition {{ !$paciente->activo ? 'opacity-50' : '' }}">
                                <td class="px-4 py-3">
                                    <p class="font-medium text-gray-800">{{ $paciente->nombre_completo }}</p>
                                    @if ($paciente->alergias)
                                        <span class="text-xs text-red-500 font-medium">⚠ Alérgico(a)</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-mono text-xs text-gray-600">{{ $paciente->ci }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $paciente->edad }} años</td>
                                <td class="px-4 py-3 text-gray-600">{{ $paciente->telefono ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    @if ($paciente->tipo_sangre)
                                        <span class="font-bold text-red-600">{{ $paciente->tipo_sangre }}</span>
                                    @else
                                        <span class="text-gray-300">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($paciente->user_id)
                                        <span class="text-xs text-clinic-green font-medium flex items-center gap-1">
                                            <x-heroicon-o-check-circle class="w-3.5 h-3.5" />
                                            Sí
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400">No</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <a href="{{ route('recepcion.pacientes.show', $paciente) }}"
                                           class="text-xs text-clinic-blue hover:underline">Ver</a>
                                        <a href="{{ route('recepcion.pacientes.edit', $paciente) }}"
                                           class="text-xs text-amber-500 hover:underline">Editar</a>
                                        <a href="{{ route('recepcion.pacientes.historial', $paciente) }}"
                                           class="text-xs text-clinic-green hover:underline">Historial</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($pacientes->hasPages())
                <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-between flex-wrap gap-3">
                    <p class="text-sm text-gray-500">
                        {{ $pacientes->firstItem() }}-{{ $pacientes->lastItem() }} de {{ $pacientes->total() }} pacientes
                    </p>
                    {{ $pacientes->links() }}
                </div>
            @endif
        @endif
    </div>

    <script>
        const input = document.getElementById('buscar-input');
        let timer;
        input?.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => input.closest('form').submit(), 400);
        });
    </script>
</x-app-layout>