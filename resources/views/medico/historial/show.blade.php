<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="javascript:history.back()" class="text-gray-400 hover:text-gray-600">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <div>
                <h1 class="text-xl font-bold text-gray-800">Historial Clínico</h1>
                <p class="text-sm text-gray-500">{{ $paciente->nombre_completo }} · CI: {{ $paciente->ci }}</p>
            </div>
        </div>
    </x-slot>

    {{-- Resumen del paciente --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-4">
        <div class="grid sm:grid-cols-4 gap-4 text-sm">
            <div>
                <p class="text-gray-400">Edad</p>
                <p class="font-bold text-gray-800">{{ $paciente->edad }} años</p>
            </div>
            <div>
                <p class="text-gray-400">Género</p>
                <p class="font-bold text-gray-800">{{ ucfirst($paciente->genero) }}</p>
            </div>
            <div>
                <p class="text-gray-400">Tipo de sangre</p>
                <p class="font-bold text-red-600">{{ $paciente->tipo_sangre ?? '—' }}</p>
            </div>
            <div>
                <p class="text-gray-400">Alergias</p>
                <p class="font-bold text-amber-600">{{ $paciente->alergias ?? 'Ninguna registrada' }}</p>
            </div>
        </div>
        @if ($paciente->enfermedades_cronicas)
            <div class="mt-3 pt-3 border-t border-gray-100">
                <p class="text-gray-400 text-sm">Enfermedades crónicas</p>
                <p class="text-sm text-gray-700">{{ $paciente->enfermedades_cronicas }}</p>
            </div>
        @endif
    </div>

    {{-- Línea de tiempo --}}
    @if ($historial->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center shadow-sm">
            <x-heroicon-o-document-text class="w-12 h-12 text-gray-300 mx-auto mb-3" />
            <p class="text-gray-500 text-sm">Este paciente no tiene historial clínico registrado aún.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($historial as $item)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm font-bold text-gray-800">{{ $item->fecha->format('d/m/Y') }}</p>
                        @if ($item->consulta?->cita)
                            <span class="text-xs text-gray-400">
                                {{ $item->consulta->cita->medico->nombre_completo }} · {{ $item->consulta->cita->especialidad->nombre }}
                            </span>
                        @endif
                    </div>

                    <p class="text-sm text-gray-700 mb-3">{{ $item->descripcion }}</p>

                    @if ($item->consulta)
                        @php $consulta = $item->consulta; @endphp

                        {{-- Signos vitales --}}
                        @if ($consulta->peso || $consulta->talla || $consulta->temperatura || $consulta->presion_sistolica)
                            <div class="flex flex-wrap gap-3 text-xs text-gray-500 mb-3">
                                @if ($consulta->peso)<span>Peso: {{ $consulta->peso }} kg</span>@endif
                                @if ($consulta->talla)<span>Talla: {{ $consulta->talla }} cm</span>@endif
                                @if ($consulta->temperatura)<span>Temp: {{ $consulta->temperatura }}°C</span>@endif
                                @if ($consulta->presion_sistolica)<span>PA: {{ $consulta->presion_sistolica }}/{{ $consulta->presion_diastolica }}</span>@endif
                            </div>
                        @endif

                        {{-- Recetas asociadas --}}
                        @if ($consulta->recetas->isNotEmpty())
                            <div class="border-t border-gray-100 pt-3">
                                <p class="text-xs font-medium text-gray-400 mb-2">Medicamentos prescritos</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($consulta->recetas as $receta)
                                        @foreach ($receta->detalles as $detalle)
                                            <span class="text-xs bg-gray-50 text-gray-600 px-2 py-1 rounded-lg">
                                                {{ $detalle->medicamento->nombre }} {{ $detalle->medicamento->concentracion }}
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
            <div class="mt-4">
                {{ $historial->links() }}
            </div>
        @endif
    @endif
</x-app-layout>