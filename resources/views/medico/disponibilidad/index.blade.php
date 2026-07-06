<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Mi Disponibilidad</h1>
            <p class="text-sm text-gray-500">
                {{ $medico->nombre_completo }} · {{ $medico->especialidad->nombre }}
                ({{ $medico->especialidad->duracion_consulta }} min por consulta)
            </p>
        </div>
    </x-slot>

    {{-- Nota informativa --}}
    <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 mb-4 flex items-start gap-3">
        <x-heroicon-o-information-circle class="w-5 h-5 text-clinic-blue flex-shrink-0 mt-0.5" />
        <div class="text-sm text-blue-700">
            <p class="font-medium mb-0.5">Horarios asignados por la administración</p>
            <p class="text-xs">
                Estos horarios fueron definidos por el administrador de la clínica.
                Si necesitas modificar tu disponibilidad, comunícate con administración.
            </p>
        </div>
    </div>

    @if ($horarios->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center shadow-sm">
            <x-heroicon-o-clock class="w-12 h-12 text-gray-300 mx-auto mb-3" />
            <p class="text-gray-500 text-sm">No tienes horarios asignados aún.</p>
            <p class="text-xs text-gray-400 mt-1">Contacta al administrador para que configure tu disponibilidad.</p>
        </div>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($horariosPorDia->sortKeys() as $dia => $horariosDelDia)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-4 py-3 bg-blue-50 border-b border-blue-100 flex items-center gap-2">
                        <x-heroicon-o-calendar class="w-4 h-4 text-clinic-blue" />
                        <span class="font-bold text-clinic-blue text-sm">{{ $dias[$dia] }}</span>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach ($horariosDelDia as $horario)
                            @php
                                $inicio = \Carbon\Carbon::parse($horario->hora_inicio);
                                $fin = \Carbon\Carbon::parse($horario->hora_fin);
                                $totalMinutos = $inicio->diffInMinutes($fin);
                                $slots = intdiv($totalMinutos, $medico->especialidad->duracion_consulta);
                            @endphp
                            <div class="px-4 py-3">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $inicio->format('H:i') }} — {{ $fin->format('H:i') }}
                                    </p>
                                    <span class="text-xs bg-clinic-softgreen text-clinic-green px-2 py-0.5 rounded-full font-medium">
                                        {{ $slots }} slot(s)
                                    </span>
                                </div>
                                @if ($horario->consultorio)
                                    <p class="text-xs text-gray-400 mt-0.5 flex items-center gap-1">
                                        <x-heroicon-o-map-pin class="w-3 h-3" />
                                        {{ $horario->consultorio }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Resumen semanal --}}
        <div class="mt-4 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-bold text-gray-800 mb-3">Resumen semanal</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center text-sm">
                <div class="bg-gray-50 rounded-xl p-3">
                    <p class="text-2xl font-bold text-gray-900">{{ $horarios->count() }}</p>
                    <p class="text-gray-500 text-xs">Bloques de horario</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-3">
                    <p class="text-2xl font-bold text-gray-900">{{ $horariosPorDia->count() }}</p>
                    <p class="text-gray-500 text-xs">Días de atención</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-3">
                    @php
                        $totalSlots = $horarios->sum(function ($h) use ($medico) {
                            $inicio = \Carbon\Carbon::parse($h->hora_inicio);
                            $fin = \Carbon\Carbon::parse($h->hora_fin);
                            return intdiv($inicio->diffInMinutes($fin), $medico->especialidad->duracion_consulta);
                        });
                    @endphp
                    <p class="text-2xl font-bold text-clinic-blue">{{ $totalSlots }}</p>
                    <p class="text-gray-500 text-xs">Consultas/semana posibles</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-3">
                    <p class="text-2xl font-bold text-gray-900">{{ $medico->especialidad->duracion_consulta }} min</p>
                    <p class="text-gray-500 text-xs">Por consulta</p>
                </div>
            </div>
        </div>
    @endif
</x-app-layout>