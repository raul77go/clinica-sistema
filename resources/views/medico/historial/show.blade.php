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
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                    {{-- Encabezado de la entrada --}}
                    <div class="flex items-center justify-between px-5 py-4 bg-gray-50 border-b border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-clinic-blue flex flex-col items-center justify-center flex-shrink-0">
                                <span class="text-xs font-bold text-white">{{ $item->fecha->format('d') }}</span>
                                <span class="text-[10px] text-blue-200 uppercase">{{ $item->fecha->translatedFormat('M') }}</span>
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

                    <div class="px-5 py-4 space-y-4">

                        {{-- Diagnóstico / descripción --}}
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase mb-1">Diagnóstico</p>
                            <p class="text-sm text-gray-700">{{ $item->descripcion }}</p>
                        </div>

                        @if ($item->consulta)
                            @php $consulta = $item->consulta; @endphp

                            {{-- Motivo de consulta --}}
                            @if ($consulta->motivo_consulta)
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase mb-1">Motivo de consulta</p>
                                    <p class="text-sm text-gray-700">{{ $consulta->motivo_consulta }}</p>
                                </div>
                            @endif

                            {{-- Observaciones --}}
                            @if ($consulta->observaciones)
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase mb-1">Observaciones</p>
                                    <p class="text-sm text-gray-700">{{ $consulta->observaciones }}</p>
                                </div>
                            @endif

                            {{-- Signos vitales --}}
                            @if ($consulta->peso || $consulta->talla || $consulta->temperatura || $consulta->presion_sistolica)
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase mb-2">Signos vitales</p>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                        @if ($consulta->peso)
                                            <div class="bg-blue-50 rounded-xl p-3 text-center">
                                                <p class="text-lg font-bold text-clinic-blue">{{ $consulta->peso }}</p>
                                                <p class="text-xs text-gray-500">kg (peso)</p>
                                            </div>
                                        @endif
                                        @if ($consulta->talla)
                                            <div class="bg-blue-50 rounded-xl p-3 text-center">
                                                <p class="text-lg font-bold text-clinic-blue">{{ $consulta->talla }}</p>
                                                <p class="text-xs text-gray-500">cm (talla)</p>
                                            </div>
                                        @endif
                                        @if ($consulta->temperatura)
                                            <div class="bg-orange-50 rounded-xl p-3 text-center">
                                                <p class="text-lg font-bold text-orange-500">{{ $consulta->temperatura }}°</p>
                                                <p class="text-xs text-gray-500">Temperatura</p>
                                            </div>
                                        @endif
                                        @if ($consulta->presion_sistolica)
                                            <div class="bg-red-50 rounded-xl p-3 text-center">
                                                <p class="text-lg font-bold text-red-500">{{ $consulta->presion_sistolica }}/{{ $consulta->presion_diastolica }}</p>
                                                <p class="text-xs text-gray-500">Presión arterial</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            {{-- Recetas con detalle completo --}}
                            @if ($consulta->recetas->isNotEmpty())
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase mb-2">
                                        Recetas emitidas ({{ $consulta->recetas->count() }})
                                    </p>
                                    <div class="space-y-3">
                                        @foreach ($consulta->recetas as $receta)
                                            <div class="border border-gray-100 rounded-xl overflow-hidden">
                                                {{-- Header receta --}}
                                                <div class="flex items-center justify-between px-4 py-2 bg-green-50 border-b border-green-100">
                                                    <p class="text-xs font-medium text-clinic-green">
                                                        Receta #{{ $receta->id }} — {{ $receta->fecha_emision->format('d/m/Y') }}
                                                    </p>
                                                    <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                                        {{ $receta->estado_despacho === 'completo' ? 'bg-green-100 text-clinic-green' :
                                                           ($receta->estado_despacho === 'parcial' ? 'bg-amber-100 text-amber-600' :
                                                           ($receta->estado_despacho === 'externo' ? 'bg-purple-100 text-purple-600' :
                                                           'bg-gray-100 text-gray-500')) }}">
                                                        {{ $receta->estado_despacho_label }}
                                                    </span>
                                                </div>

                                                {{-- Medicamentos --}}
                                                <div class="divide-y divide-gray-50">
                                                    @foreach ($receta->detalles as $detalle)
                                                        <div class="px-4 py-3">
                                                            <div class="flex items-start justify-between gap-3">
                                                                <div class="flex-1">
                                                                    <p class="text-sm font-bold text-gray-800">
                                                                        {{ $detalle->medicamento->nombre }}
                                                                        @if ($detalle->medicamento->concentracion)
                                                                            <span class="font-normal text-gray-500">{{ $detalle->medicamento->concentracion }}</span>
                                                                        @endif
                                                                    </p>
                                                                    <p class="text-xs text-gray-600 mt-0.5">
                                                                        <span class="font-medium">Dosis:</span> {{ $detalle->dosis }}
                                                                    </p>
                                                                    @if ($detalle->via_administracion)
                                                                        <p class="text-xs text-gray-500">
                                                                            <span class="font-medium">Vía:</span> {{ $detalle->via_administracion }}
                                                                        </p>
                                                                    @endif
                                                                    @if ($detalle->duracion_dias)
                                                                        <p class="text-xs text-gray-500">
                                                                            <span class="font-medium">Duración:</span> {{ $detalle->duracion_dias }} días
                                                                        </p>
                                                                    @endif
                                                                    @if ($detalle->indicaciones)
                                                                        <p class="text-xs text-amber-600 mt-1 italic">
                                                                            {{ $detalle->indicaciones }}
                                                                        </p>
                                                                    @endif
                                                                </div>
                                                                <div class="text-right flex-shrink-0">
                                                                    <p class="text-xs text-gray-400">Cantidad</p>
                                                                    <p class="text-sm font-bold text-gray-700">
                                                                        {{ $detalle->cantidad_entregada }}/{{ $detalle->cantidad_prescrita }}
                                                                    </p>
                                                                    <span class="text-xs font-medium
                                                                        {{ $detalle->estado === 'entregado' ? 'text-clinic-green' :
                                                                           ($detalle->estado === 'parcial' ? 'text-amber-500' : 'text-gray-400') }}">
                                                                        {{ ucfirst($detalle->estado) }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                {{-- Indicaciones generales --}}
                                                @if ($receta->indicaciones_generales)
                                                    <div class="px-4 py-2 bg-blue-50 border-t border-blue-100">
                                                        <p class="text-xs text-clinic-blue">
                                                            <span class="font-bold">Indicaciones generales:</span>
                                                            {{ $receta->indicaciones_generales }}
                                                        </p>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <div class="text-xs text-gray-400 italic">Sin recetas emitidas en esta consulta.</div>
                            @endif
                        @endif
                    </div>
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