<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-800">Mi Agenda</h1>
                <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($fecha)->translatedFormat('l, d \d\e F \d\e Y') }}</p>
            </div>
            <form method="GET" action="{{ route('medico.agenda.index') }}" class="flex items-center gap-2">
                <input type="date" name="fecha" value="{{ $fecha }}"
                       onchange="this.form.submit()"
                       class="rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
            </form>
        </div>
    </x-slot>

    @if ($citas->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center shadow-sm">
            <x-heroicon-o-calendar class="w-12 h-12 text-gray-300 mx-auto mb-3" />
            <p class="text-gray-500 text-sm">No tienes citas programadas para esta fecha.</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($citas as $cita)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-5">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-xl bg-blue-50 flex flex-col items-center justify-center flex-shrink-0">
                                <span class="font-bold text-clinic-blue text-sm">{{ \Carbon\Carbon::parse($cita->hora_inicio)->format('H:i') }}</span>
                                <span class="text-[10px] text-gray-400">{{ \Carbon\Carbon::parse($cita->hora_fin)->format('H:i') }}</span>
                            </div>
                            <div>
                                <p class="font-bold text-gray-800">{{ $cita->paciente->nombre_completo }}</p>
                                <p class="text-xs text-gray-500">
                                    CI: {{ $cita->paciente->ci }} ·
                                    {{ $cita->paciente->edad }} años ·
                                    {{ ucfirst($cita->paciente->genero) }}
                                </p>
                                @if ($cita->motivo)
                                    <p class="text-xs text-gray-400 mt-1">{{ Str::limit($cita->motivo, 60) }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium"
                                  style="background-color: {{ $cita->color_estado }}20; color: {{ $cita->color_estado }};">
                                {{ $cita->estado_label }}
                            </span>

                            @if (in_array($cita->estado, ['pendiente','confirmada']))
                                <a href="{{ route('medico.consultas.show', $cita) }}"
                                   class="px-3 py-2 rounded-lg bg-clinic-blue text-white text-xs font-medium hover:bg-blue-600 transition">
                                    {{ $cita->consulta?->iniciada_en ? 'Continuar consulta' : 'Iniciar consulta' }}
                                </a>

                                <form method="POST" action="{{ route('medico.consultas.no-asistio', $cita) }}"
                                      onsubmit="return confirm('¿Marcar como no asistió?')">
                                    @csrf @method('PATCH')
                                    <button class="px-3 py-2 rounded-lg bg-gray-100 text-gray-500 text-xs font-medium hover:bg-gray-200 transition">
                                        No asistió
                                    </button>
                                </form>
                            @elseif ($cita->estado === 'atendida')
                                <a href="{{ route('medico.consultas.show', $cita) }}"
                                   class="px-3 py-2 rounded-lg bg-gray-100 text-gray-600 text-xs font-medium hover:bg-gray-200 transition">
                                    Ver consulta
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>