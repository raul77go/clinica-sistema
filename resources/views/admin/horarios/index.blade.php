<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-800">Horarios Médicos</h1>
                <p class="text-sm text-gray-500">Disponibilidad semanal de cada médico</p>
            </div>
            <a href="{{ route('admin.horarios.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                <x-heroicon-o-plus class="w-4 h-4" />
                Nuevo horario
            </a>
        </div>
    </x-slot>

    {{-- Filtro por médico --}}
    <form method="GET" action="{{ route('admin.horarios.index') }}"
          class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-4">
        <div class="flex gap-3 flex-wrap">
            <select name="medico_id"
                    class="flex-1 rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                <option value="">Todos los médicos</option>
                @foreach ($medicos as $medico)
                    <option value="{{ $medico->id }}" @selected(request('medico_id') == $medico->id)>
                        {{ $medico->nombre_completo }} — {{ $medico->especialidad->nombre }}
                    </option>
                @endforeach
            </select>
            <button type="submit"
                    class="px-4 py-2 bg-clinic-blue text-white text-sm rounded-lg hover:bg-blue-600 transition">
                Filtrar
            </button>
            <a href="{{ route('admin.horarios.index') }}"
               class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-lg hover:bg-gray-200 transition">
                Limpiar
            </a>
        </div>
    </form>

    {{-- Tabla --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if ($horarios->isEmpty())
            <div class="p-10 text-center text-gray-400">
                <x-heroicon-o-clock class="w-10 h-10 mx-auto mb-2" />
                <p class="text-sm">No hay horarios registrados.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-left">
                        <tr>
                            <th class="px-4 py-3 font-medium">Médico</th>
                            <th class="px-4 py-3 font-medium">Especialidad</th>
                            <th class="px-4 py-3 font-medium">Día</th>
                            <th class="px-4 py-3 font-medium">Horario</th>
                            <th class="px-4 py-3 font-medium">Consultorio</th>
                            <th class="px-4 py-3 font-medium">Estado</th>
                            <th class="px-4 py-3 font-medium">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($horarios as $horario)
                            <tr class="hover:bg-gray-50 transition {{ !$horario->activo ? 'opacity-50' : '' }}">
                                <td class="px-4 py-3 font-medium text-gray-800">
                                    {{ $horario->medico->nombre_completo }}
                                </td>
                                <td class="px-4 py-3 text-gray-500">
                                    {{ $horario->medico->especialidad->nombre }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="font-medium text-clinic-blue">
                                        {{ $horario->nombre_dia }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-700">
                                    {{ \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i') }}
                                    —
                                    {{ \Carbon\Carbon::parse($horario->hora_fin)->format('H:i') }}
                                </td>
                                <td class="px-4 py-3 text-gray-500">
                                    {{ $horario->consultorio ?? '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    @if ($horario->activo)
                                        <span class="text-xs font-medium text-clinic-green">Activo</span>
                                    @else
                                        <span class="text-xs font-medium text-red-500">Inactivo</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.horarios.edit', $horario) }}"
                                           class="text-xs text-clinic-blue hover:underline">Editar</a>
                                        <form method="POST" action="{{ route('admin.horarios.destroy', $horario) }}"
                                              onsubmit="return confirm('¿Desactivar este horario?')">
                                            @csrf @method('DELETE')
                                            <button class="text-xs text-red-500 hover:underline">Desactivar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($horarios->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $horarios->links() }}
                </div>
            @endif
        @endif
    </div>
</x-app-layout>