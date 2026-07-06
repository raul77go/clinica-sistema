<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold text-gray-800">Pacientes</h1>
        <p class="text-sm text-gray-500">Listado completo de pacientes registrados</p>
    </x-slot>

    {{-- Stats --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
            <p class="text-sm text-gray-500">Total pacientes</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <p class="text-2xl font-bold text-clinic-green">{{ $stats['activos'] }}</p>
            <p class="text-sm text-gray-500">Activos</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <p class="text-2xl font-bold text-clinic-blue">{{ $stats['con_cuenta'] }}</p>
            <p class="text-sm text-gray-500">Con acceso web</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <p class="text-2xl font-bold text-amber-500">{{ $stats['sin_cuenta'] }}</p>
            <p class="text-sm text-gray-500">Sin acceso web</p>
        </div>
    </div>

    {{-- Filtros --}}
    <form method="GET" action="{{ route('admin.pacientes.index') }}"
          class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-4">
        <div class="flex gap-3 flex-wrap">
            <div class="relative flex-1 min-w-48">
                <x-heroicon-o-magnifying-glass class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
                <input type="text" name="buscar" value="{{ request('buscar') }}"
                       placeholder="Buscar por nombre, apellido o CI..."
                       class="w-full rounded-lg border-gray-300 pl-9 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
            </div>
            <select name="genero"
                    class="rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                <option value="">Todos los géneros</option>
                <option value="masculino" @selected(request('genero') === 'masculino')>Masculino</option>
                <option value="femenino" @selected(request('genero') === 'femenino')>Femenino</option>
                <option value="otro" @selected(request('genero') === 'otro')>Otro</option>
            </select>
            <button type="submit"
                    class="px-4 py-2 bg-clinic-blue text-white text-sm rounded-lg hover:bg-blue-600 transition">
                Filtrar
            </button>
            @if (request()->hasAny(['buscar', 'genero']))
                <a href="{{ route('admin.pacientes.index') }}"
                   class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-lg hover:bg-gray-200 transition">
                    Limpiar
                </a>
            @endif
        </div>
    </form>

    {{-- Tabla --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if ($pacientes->isEmpty())
            <div class="p-10 text-center text-gray-400">
                <x-heroicon-o-identification class="w-10 h-10 mx-auto mb-2" />
                <p class="text-sm">No se encontraron pacientes.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-left">
                        <tr>
                            <th class="px-4 py-3 font-medium">Paciente</th>
                            <th class="px-4 py-3 font-medium">CI</th>
                            <th class="px-4 py-3 font-medium">Edad / Género</th>
                            <th class="px-4 py-3 font-medium">Tipo de sangre</th>
                            <th class="px-4 py-3 font-medium">Acceso web</th>
                            <th class="px-4 py-3 font-medium">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($pacientes as $paciente)
                            <tr class="hover:bg-gray-50 transition {{ !$paciente->activo ? 'opacity-50' : '' }}">
                                <td class="px-4 py-3">
                                    <p class="font-medium text-gray-800">{{ $paciente->nombre_completo }}</p>
                                    @if ($paciente->user)
                                        <p class="text-xs text-gray-400">{{ $paciente->user->email }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-gray-600 font-mono text-xs">
                                    {{ $paciente->ci }}
                                </td>
                                <td class="px-4 py-3 text-gray-600">
                                    {{ $paciente->edad }} años · {{ ucfirst($paciente->genero) }}
                                </td>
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
                                    <span class="text-xs font-medium {{ $paciente->activo ? 'text-clinic-green' : 'text-red-500' }}">
                                        {{ $paciente->activo ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($pacientes->hasPages())
                <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-between">
                    <p class="text-sm text-gray-500">
                        Mostrando {{ $pacientes->firstItem() }}-{{ $pacientes->lastItem() }}
                        de {{ $pacientes->total() }} pacientes
                    </p>
                    {{ $pacientes->links() }}
                </div>
            @endif
        @endif
    </div>
</x-app-layout>