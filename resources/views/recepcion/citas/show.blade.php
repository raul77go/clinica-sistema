<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('recepcion.citas.index') }}" class="text-gray-400 hover:text-gray-600">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <div>
                <h1 class="text-xl font-bold text-gray-800">Detalle de Cita #{{ $cita->id }}</h1>
                <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }} a las {{ \Carbon\Carbon::parse($cita->hora_inicio)->format('H:i') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="grid lg:grid-cols-2 gap-4">
        {{-- Info cita --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 space-y-4">
            <h2 class="font-bold text-gray-800 border-b border-gray-100 pb-2">Información de la cita</h2>

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-400">Estado</p>
                    <span class="inline-flex mt-1 px-2 py-1 rounded-full text-xs font-medium"
                          style="background-color: {{ $cita->color_estado }}20; color: {{ $cita->color_estado }};">
                        {{ $cita->estado_label }}
                    </span>
                </div>
                <div>
                    <p class="text-gray-400">Especialidad</p>
                    <p class="font-medium text-gray-800">{{ $cita->especialidad->nombre }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Médico</p>
                    <p class="font-medium text-gray-800">{{ $cita->medico->nombre_completo }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Consultorio</p>
                    <p class="font-medium text-gray-800">{{ $cita->medico->horarios->first()?->consultorio ?? '—' }}</p>
                </div>
                @if ($cita->motivo)
                    <div class="col-span-2">
                        <p class="text-gray-400">Motivo</p>
                        <p class="font-medium text-gray-800">{{ $cita->motivo }}</p>
                    </div>
                @endif
                @if ($cita->notas_cancelacion)
                    <div class="col-span-2">
                        <p class="text-gray-400">Notas de cancelación</p>
                        <p class="font-medium text-red-600">{{ $cita->notas_cancelacion }}</p>
                    </div>
                @endif
            </div>

            {{-- Acciones --}}
            <div class="pt-3 border-t border-gray-100 flex flex-wrap gap-2">
                @if ($cita->estado === 'pendiente')
                    <form method="POST" action="{{ route('recepcion.citas.confirmar', $cita) }}">
                        @csrf @method('PATCH')
                        <button class="px-3 py-2 rounded-lg bg-clinic-green text-white text-sm hover:bg-green-600 transition">Confirmar</button>
                    </form>
                @endif

                @if (in_array($cita->estado, ['pendiente','confirmada']))
                    <a href="{{ route('recepcion.citas.edit', $cita) }}"
                       class="px-3 py-2 rounded-lg bg-amber-500 text-white text-sm hover:bg-amber-600 transition">
                       Reprogramar
                    </a>
                    <form method="POST" action="{{ route('recepcion.citas.cancelar', $cita) }}"
                          onsubmit="return confirm('¿Cancelar esta cita?')">
                        @csrf @method('PATCH')
                        <button class="px-3 py-2 rounded-lg bg-red-500 text-white text-sm hover:bg-red-600 transition">Cancelar</button>
                    </form>
                @endif

                @if ($cita->estado === 'confirmada')
                    <form method="POST" action="{{ route('recepcion.citas.no-asistio', $cita) }}"
                          onsubmit="return confirm('¿Marcar como no asistió?')">
                        @csrf @method('PATCH')
                        <button class="px-3 py-2 rounded-lg bg-gray-500 text-white text-sm hover:bg-gray-600 transition">No asistió</button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Info paciente --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 space-y-3">
            <h2 class="font-bold text-gray-800 border-b border-gray-100 pb-2">Datos del paciente</h2>
            <div class="text-sm space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-400">Nombre</span>
                    <span class="font-medium text-gray-800">{{ $cita->paciente->nombre_completo }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">CI</span>
                    <span class="font-medium text-gray-800">{{ $cita->paciente->ci }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Fecha de nacimiento</span>
                    <span class="font-medium text-gray-800">{{ $cita->paciente->fecha_nacimiento->format('d/m/Y') }} ({{ $cita->paciente->edad }} años)</span>
                </div>
                @if ($cita->paciente->tipo_sangre)
                    <div class="flex justify-between">
                        <span class="text-gray-400">Tipo de sangre</span>
                        <span class="font-medium text-red-600">{{ $cita->paciente->tipo_sangre }}</span>
                    </div>
                @endif
                @if ($cita->paciente->alergias)
                    <div class="flex justify-between">
                        <span class="text-gray-400">Alergias</span>
                        <span class="font-medium text-amber-600">{{ $cita->paciente->alergias }}</span>
                    </div>
                @endif
                @if ($cita->paciente->telefono)
                    <div class="flex justify-between">
                        <span class="text-gray-400">Teléfono</span>
                        <span class="font-medium text-gray-800">{{ $cita->paciente->telefono }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>