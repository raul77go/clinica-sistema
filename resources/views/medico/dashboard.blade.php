<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold text-gray-800">Mi Agenda</h1>
        <p class="text-sm text-gray-500">{{ $medico->nombre_completo }} · {{ $medico->especialidad->nombre }}</p>
    </x-slot>

    <div class="grid sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center mb-3">
                <x-heroicon-o-calendar class="w-5 h-5 text-clinic-blue" />
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['citas_hoy'] }}</p>
            <p class="text-sm text-gray-500">Citas de hoy</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center mb-3">
                <x-heroicon-o-clock class="w-5 h-5 text-amber-500" />
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['citas_pendientes_hoy'] }}</p>
            <p class="text-sm text-gray-500">Por atender</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center mb-3">
                <x-heroicon-o-check-circle class="w-5 h-5 text-clinic-green" />
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['citas_atendidas_hoy'] }}</p>
            <p class="text-sm text-gray-500">Atendidas hoy</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-800">Citas de hoy</h2>
        </div>

        @if ($citasHoy->isEmpty())
            <div class="p-8 text-center text-gray-400">
                <x-heroicon-o-calendar class="w-10 h-10 mx-auto mb-2" />
                <p class="text-sm">No tienes citas programadas para hoy.</p>
            </div>
        @else
            <div class="divide-y divide-gray-100">
                @foreach ($citasHoy as $cita)
                    <div class="flex items-center justify-between px-5 py-4">
                        <div class="flex items-center gap-4">
                            <div class="text-center">
                                <p class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($cita->hora_inicio)->format('H:i') }}</p>
                                <p class="text-xs text-gray-400">{{ $cita->especialidad->duracion_consulta }} min</p>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">{{ $cita->paciente->nombre_completo }}</p>
                                <p class="text-xs text-gray-500">{{ $cita->motivo ?? 'Sin motivo especificado' }}</p>
                            </div>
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
</x-app-layout>