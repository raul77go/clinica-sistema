<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('recepcion.pacientes.show', $paciente) }}" class="text-gray-400 hover:text-gray-600">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <div>
                <h1 class="text-xl font-bold text-gray-800">Historial Clínico</h1>
                <p class="text-sm text-gray-500">{{ $paciente->nombre_completo }} · CI: {{ $paciente->ci }}</p>
            </div>
        </div>
    </x-slot>

    {{-- Resumen clínico --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-4">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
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
                <p class="font-medium text-amber-600">{{ $paciente->alergias ?? 'Ninguna' }}</p>
            </div>
            <div>
                <p class="text-gray-400">Enf. crónicas</p>
                <p class="font-medium text-gray-700">{{ $paciente->enfermedades_cronicas ? Str::limit($paciente->enfermedades_cronicas, 30) : 'Ninguna' }}</p>
            </div>
        </div>
    </div>

    {{-- Historial --}}
    @if ($historial->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center shadow-sm">
            <x-heroicon-o-document-text class="w-12 h-12 text-gray-300 mx-auto mb-3" />
            <p class="text-gray-500 text-sm">Sin historial clínico registrado.</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($historial as $item)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-2">
                        <p class="font-bold text-gray-800">{{ $item->fecha->format('d/m/Y') }}</p>
                        @if ($item->consulta?->cita)
                            <span class="text-xs text-gray-400">
                                {{ $item->consulta->cita->medico->nombre_completo }} ·
                                {{ $item->consulta->cita->especialidad->nombre }}
                            </span>
                        @endif
                    </div>
                    <p class="text-sm text-gray-700">{{ $item->descripcion }}</p>

                    @if ($item->consulta?->recetas->isNotEmpty())
                        <div class="mt-2 pt-2 border-t border-gray-100">
                            <p class="text-xs text-gray-400 mb-1">Medicamentos prescritos:</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($item->consulta->recetas as $receta)
                                    @foreach ($receta->detalles as $detalle)
                                        <span class="text-xs bg-green-50 text-clinic-green px-2 py-1 rounded-lg">
                                            {{ $detalle->medicamento->nombre }}
                                        </span>
                                    @endforeach
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        @if ($historial->hasPages())
            <div class="mt-4">{{ $historial->links() }}</div>
        @endif
    @endif
</x-app-layout>