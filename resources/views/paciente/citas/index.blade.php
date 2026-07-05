<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-800">Mis Citas</h1>
                <p class="text-sm text-gray-500">Historial y próximas citas</p>
            </div>
            <a href="{{ route('paciente.citas.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                <x-heroicon-o-plus class="w-4 h-4" />
                Nueva cita
            </a>
        </div>
    </x-slot>

    @if ($citas->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center shadow-sm">
            <x-heroicon-o-calendar class="w-12 h-12 text-gray-300 mx-auto mb-3" />
            <p class="text-gray-500 text-sm mb-4">Aún no tienes citas registradas.</p>
            <a href="{{ route('paciente.citas.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                <x-heroicon-o-plus class="w-4 h-4" />
                Solicitar mi primera cita
            </a>
        </div>
    @else
        {{-- Vista móvil: tarjetas --}}
        <div class="space-y-3 sm:hidden">
            @foreach ($citas as $cita)
                <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <p class="font-bold text-gray-800">{{ $cita->especialidad->nombre }}</p>
                            <p class="text-sm text-gray-500">{{ $cita->medico->nombre_completo }}</p>
                        </div>
                        <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium flex-shrink-0"
                              style="background-color: {{ $cita->color_estado }}20; color: {{ $cita->color_estado }};">
                            {{ $cita->estado_label }}
                        </span>
                    </div>
                    <div class="flex items-center gap-4 text-sm text-gray-600 mb-3">
                        <span class="flex items-center gap-1">
                            <x-heroicon-o-calendar class="w-4 h-4 text-gray-400" />
                            {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                        </span>
                        <span class="flex items-center gap-1">
                            <x-heroicon-o-clock class="w-4 h-4 text-gray-400" />
                            {{ \Carbon\Carbon::parse($cita->hora_inicio)->format('H:i') }}
                        </span>
                    </div>
                    @if (in_array($cita->estado, ['pendiente', 'confirmada']))
                        <form method="POST" action="{{ route('paciente.citas.cancelar', $cita) }}"
                              onsubmit="return confirm('¿Estás seguro de cancelar esta cita?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="w-full text-center text-sm text-red-500 border border-red-200 rounded-lg py-2 hover:bg-red-50 transition">
                                Cancelar cita
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Vista desktop: tabla --}}
        <div class="hidden sm:block bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-left">
                    <tr>
                        <th class="px-5 py-3 font-medium">Fecha</th>
                        <th class="px-5 py-3 font-medium">Hora</th>
                        <th class="px-5 py-3 font-medium">Especialidad</th>
                        <th class="px-5 py-3 font-medium">Médico</th>
                        <th class="px-5 py-3 font-medium">Estado</th>
                        <th class="px-5 py-3 font-medium">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($citas as $cita)
                        <tr>
                            <td class="px-5 py-3 text-gray-700">
                                {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                            </td>
                            <td class="px-5 py-3 text-gray-700">
                                {{ \Carbon\Carbon::parse($cita->hora_inicio)->format('H:i') }}
                            </td>
                            <td class="px-5 py-3 text-gray-700">{{ $cita->especialidad->nombre }}</td>
                            <td class="px-5 py-3 text-gray-700">{{ $cita->medico->nombre_completo }}</td>
                            <td class="px-5 py-3">
                                <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium"
                                      style="background-color: {{ $cita->color_estado }}20; color: {{ $cita->color_estado }};">
                                    {{ $cita->estado_label }}
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                @if (in_array($cita->estado, ['pendiente', 'confirmada']))
                                    <form method="POST" action="{{ route('paciente.citas.cancelar', $cita) }}"
                                          onsubmit="return confirm('¿Cancelar esta cita?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-red-500 hover:text-red-700 text-sm">
                                            Cancelar
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-300 text-sm">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if ($citas->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $citas->links() }}
                </div>
            @endif
        </div>
    @endif
</x-app-layout>