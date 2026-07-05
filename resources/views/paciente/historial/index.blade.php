<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold text-gray-800">Mi Historial Clínico</h1>
        <p class="text-sm text-gray-500">Consultas y diagnósticos registrados</p>
    </x-slot>

    {{-- Resumen --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-4">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
            <div>
                <p class="text-gray-400">Nombre</p>
                <p class="font-bold text-gray-800">{{ $paciente->nombre_completo }}</p>
            </div>
            <div>
                <p class="text-gray-400">Edad</p>
                <p class="font-bold text-gray-800">{{ $paciente->edad }} años</p>
            </div>
            <div>
                <p class="text-gray-400">Tipo de sangre</p>
                <p class="font-bold text-red-600">{{ $paciente->tipo_sangre ?? '—' }}</p>
            </div>
            <div>
                <p class="text-gray-400">Alergias</p>
                <p class="font-bold text-amber-600">{{ $paciente->alergias ?? 'Ninguna' }}</p>
            </div>
        </div>
    </div>

    {{-- Historial --}}
    @if ($historial->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center shadow-sm">
            <x-heroicon-o-document-text class="w-12 h-12 text-gray-300 mx-auto mb-3" />
            <p class="text-gray-500 text-sm">No tienes consultas registradas aún.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($historial as $item)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 flex flex-col items-center justify-center">
                                <span class="text-xs font-bold text-clinic-blue">{{ $item->fecha->format('d') }}</span>
                                <span class="text-[10px] text-clinic-blue uppercase">{{ $item->fecha->translatedFormat('M') }}</span>
                            </div>
                            <div>
                                @if ($item->consulta?->cita)
                                    <p class="font-bold text-gray-800">{{ $item->consulta->cita->especialidad->nombre }}</p>
                                    <p class="text-xs text-gray-500">{{ $item->consulta->cita->medico->nombre_completo }}</p>
                                @else
                                    <p class="font-bold text-gray-800">{{ ucfirst($item->tipo) }}</p>
                                @endif
                            </div>
                        </div>
                        <span class="text-xs text-gray-400">{{ $item->fecha->format('d/m/Y') }}</span>
                    </div>

                    <p class="text-sm text-gray-700 mb-3">{{ $item->descripcion }}</p>

                    @if ($item->consulta)
                        @php $consulta = $item->consulta; @endphp

                        {{-- Signos vitales --}}
                        @if ($consulta->peso || $consulta->temperatura || $consulta->presion_sistolica)
                            <div class="flex flex-wrap gap-3 text-xs bg-gray-50 rounded-xl p-3 mb-3">
                                @if ($consulta->peso)
                                    <span class="flex items-center gap-1 text-gray-600">
                                        <x-heroicon-o-scale class="w-3.5 h-3.5" />
                                        {{ $consulta->peso }} kg
                                    </span>
                                @endif
                                @if ($consulta->talla)
                                    <span class="text-gray-600">{{ $consulta->talla }} cm</span>
                                @endif
                                @if ($consulta->temperatura)
                                    <span class="text-gray-600">{{ $consulta->temperatura }}°C</span>
                                @endif
                                @if ($consulta->presion_sistolica)
                                    <span class="text-gray-600">PA: {{ $consulta->presion_sistolica }}/{{ $consulta->presion_diastolica }}</span>
                                @endif
                            </div>
                        @endif

                        {{-- Medicamentos prescritos --}}
                        @if ($consulta->recetas->isNotEmpty())
                            <div class="border-t border-gray-100 pt-3">
                                <p class="text-xs font-medium text-gray-400 mb-2">Medicamentos prescritos</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($consulta->recetas as $receta)
                                        @foreach ($receta->detalles as $detalle)
                                            <span class="text-xs bg-green-50 text-clinic-green px-2 py-1 rounded-lg">
                                                {{ $detalle->medicamento->nombre }}
                                            </span>
                                        @endforeach
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            @endforeach
        </div>

        @if ($historial->hasPages())
            <div class="mt-4">{{ $historial->links() }}</div>
        @endif
    @endif
</x-app-layout>