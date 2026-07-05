<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-800">Gestión de Citas</h1>
                <p class="text-sm text-gray-500">Listado completo con filtros</p>
            </div>
            <a href="{{ route('recepcion.citas.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                <x-heroicon-o-plus class="w-4 h-4" />
                Nueva cita
            </a>
        </div>
    </x-slot>

    {{-- Filtros --}}
    <form method="GET" action="{{ route('recepcion.citas.index') }}"
          class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-4">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Fecha</label>
                <input type="date" name="fecha" value="{{ request('fecha') }}"
                       class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Estado</label>
                <select name="estado" class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                    <option value="">Todos</option>
                    @foreach(['pendiente','confirmada','atendida','cancelada','no_asistio'] as $estado)
                        <option value="{{ $estado }}" @selected(request('estado') === $estado)>
                            {{ ucfirst(str_replace('_', ' ', $estado)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Médico</label>
                <select name="medico_id" class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                    <option value="">Todos</option>
                    @foreach($medicos as $medico)
                        <option value="{{ $medico->id }}" @selected(request('medico_id') == $medico->id)>
                            {{ $medico->nombre_completo }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Especialidad</label>
                <select name="especialidad_id" class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                    <option value="">Todas</option>
                    @foreach($especialidades as $esp)
                        <option value="{{ $esp->id }}" @selected(request('especialidad_id') == $esp->id)>
                            {{ $esp->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex gap-2 mt-3">
            <button type="submit"
                    class="px-4 py-2 bg-clinic-blue text-white text-sm rounded-lg hover:bg-blue-600 transition">
                Filtrar
            </button>
            <a href="{{ route('recepcion.citas.index') }}"
               class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-lg hover:bg-gray-200 transition">
                Limpiar
            </a>
        </div>
    </form>

    {{-- Tabla --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if ($citas->isEmpty())
            <div class="p-10 text-center text-gray-400">
                <x-heroicon-o-calendar class="w-10 h-10 mx-auto mb-2" />
                <p class="text-sm">No hay citas con los filtros seleccionados.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-left">
                        <tr>
                            <th class="px-4 py-3 font-medium">#</th>
                            <th class="px-4 py-3 font-medium">Fecha / Hora</th>
                            <th class="px-4 py-3 font-medium">Paciente</th>
                            <th class="px-4 py-3 font-medium">Médico / Especialidad</th>
                            <th class="px-4 py-3 font-medium">Estado</th>
                            <th class="px-4 py-3 font-medium">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($citas as $cita)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 text-gray-400 text-xs">{{ $cita->id }}</td>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}</p>
                                    <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($cita->hora_inicio)->format('H:i') }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-gray-800">{{ $cita->paciente->nombre_completo }}</p>
                                    <p class="text-xs text-gray-400">CI: {{ $cita->paciente->ci }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="text-gray-800">{{ $cita->medico->nombre_completo }}</p>
                                    <p class="text-xs text-gray-400">{{ $cita->especialidad->nombre }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium"
                                          style="background-color: {{ $cita->color_estado }}20; color: {{ $cita->color_estado }};">
                                        {{ $cita->estado_label }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <a href="{{ route('recepcion.citas.show', $cita) }}"
                                           class="text-xs text-clinic-blue hover:underline">Ver</a>

                                        @if ($cita->estado === 'pendiente')
                                            <form method="POST" action="{{ route('recepcion.citas.confirmar', $cita) }}">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="text-xs text-clinic-green hover:underline">Confirmar</button>
                                            </form>
                                        @endif

                                        @if (in_array($cita->estado, ['pendiente','confirmada']))
                                            <a href="{{ route('recepcion.citas.edit', $cita) }}"
                                               class="text-xs text-amber-500 hover:underline">Reprogramar</a>

                                            <form method="POST" action="{{ route('recepcion.citas.cancelar', $cita) }}"
                                                  onsubmit="return confirm('¿Cancelar esta cita?')">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="text-xs text-red-500 hover:underline">Cancelar</button>
                                            </form>
                                        @endif

                                        @if ($cita->estado === 'confirmada')
                                            <form method="POST" action="{{ route('recepcion.citas.no-asistio', $cita) }}"
                                                  onsubmit="return confirm('¿Marcar como no asistió?')">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="text-xs text-gray-500 hover:underline">No asistió</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($citas->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $citas->links() }}
                </div>
            @endif
        @endif
    </div>
</x-app-layout>