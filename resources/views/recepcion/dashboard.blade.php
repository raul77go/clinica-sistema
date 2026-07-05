<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold text-gray-800">Panel de Recepción</h1>
        <p class="text-sm text-gray-500">{{ now()->translatedFormat('l, d \d\e F \d\e Y') }}</p>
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
            <p class="text-2xl font-bold text-gray-900">{{ $stats['citas_pendientes'] }}</p>
            <p class="text-sm text-gray-500">Citas pendientes (total)</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center mb-3">
                <x-heroicon-o-check-circle class="w-5 h-5 text-clinic-green" />
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['citas_confirmadas_hoy'] }}</p>
            <p class="text-sm text-gray-500">Confirmadas hoy</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-800">Agenda de hoy</h2>
        </div>

        @if ($citasHoy->isEmpty())
            <div class="p-8 text-center text-gray-400">
                <x-heroicon-o-calendar class="w-10 h-10 mx-auto mb-2" />
                <p class="text-sm">No hay citas programadas para hoy.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-left">
                        <tr>
                            <th class="px-5 py-3 font-medium">Hora</th>
                            <th class="px-5 py-3 font-medium">Paciente</th>
                            <th class="px-5 py-3 font-medium">Médico</th>
                            <th class="px-5 py-3 font-medium">Especialidad</th>
                            <th class="px-5 py-3 font-medium">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($citasHoy as $cita)
                            <tr>
                                <td class="px-5 py-3 font-medium text-gray-700">{{ \Carbon\Carbon::parse($cita->hora_inicio)->format('H:i') }}</td>
                                <td class="px-5 py-3 text-gray-700">{{ $cita->paciente->nombre_completo }}</td>
                                <td class="px-5 py-3 text-gray-700">{{ $cita->medico->nombre_completo }}</td>
                                <td class="px-5 py-3 text-gray-500">{{ $cita->especialidad->nombre }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium"
                                          style="background-color: {{ $cita->color_estado }}20; color: {{ $cita->color_estado }};">
                                        {{ $cita->estado_label }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>