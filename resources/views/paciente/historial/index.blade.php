<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold text-gray-800">Mi Historial Clínico</h1>
        <p class="text-sm text-gray-500">Consultas, diagnósticos y tratamientos registrados</p>
    </x-slot>

    {{-- Resumen del paciente --}}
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
        @if ($paciente->enfermedades_cronicas)
            <div class="mt-3 pt-3 border-t border-gray-100">
                <p class="text-xs text-gray-400 mb-1">Enfermedades crónicas</p>
                <p class="text-sm text-gray-700">{{ $paciente->enfermedades_cronicas }}</p>
            </div>
        @endif
    </div>

    @if ($historial->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center shadow-sm">
            <x-heroicon-o-document-text class="w-12 h-12 text-gray-300 mx-auto mb-3" />
            <p class="text-gray-500 text-sm">No tienes consultas registradas aún.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($historial as $item)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                    {{-- Header de la consulta --}}
                    <div class="flex items-center justify-between px-5 py-4 bg-gradient-to-r from-blue-50 to-white border-b border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-clinic-blue flex flex-col items-center justify-center flex-shrink-0">
                                <span class="text-sm font-bold text-white">{{ $item->fecha->format('d') }}</span>
                                <span class="text-[10px] text-blue-200 uppercase">{{ $item->fecha->translatedFormat('M') }}</span>
                            </div>
                            <div>
                                @if ($item->consulta?->cita)
                                    <p class="font-bold text-gray-800">
                                        Consulta de {{ $item->consulta->cita->especialidad->nombre }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ $item->consulta->cita->medico->nombre_completo }} ·
                                        {{ $item->fecha->format('d/m/Y') }}
                                    </p>
                                @else
                                    <p class="font-bold text-gray-800">{{ ucfirst($item->tipo) }}</p>
                                    <p class="text-xs text-gray-400">{{ $item->fecha->format('d/m/Y') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="p-5 space-y-4">

                        @if ($item->consulta)
                            @php $consulta = $item->consulta; @endphp

                            {{-- Motivo de consulta / síntomas --}}
                            @if ($consulta->motivo_consulta || $consulta->cita?->motivo)
                                <div class="bg-blue-50 border border-blue-100 rounded-xl p-4">
                                    <p class="text-xs font-bold text-clinic-blue uppercase mb-2 flex items-center gap-1">
                                        <x-heroicon-o-chat-bubble-left-ellipsis class="w-4 h-4" />
                                        Motivo / Síntomas
                                    </p>
                                    <p class="text-sm text-gray-700">
                                        {{ $consulta->motivo_consulta ?? $consulta->cita?->motivo ?? '—' }}
                                    </p>
                                </div>
                            @endif

                            {{-- Signos vitales --}}
                            @if ($consulta->peso || $consulta->talla || $consulta->temperatura || $consulta->presion_sistolica)
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase mb-2 flex items-center gap-1">
                                        <x-heroicon-o-heart class="w-4 h-4" />
                                        Signos vitales
                                    </p>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                        @if ($consulta->peso)
                                            <div class="bg-gray-50 rounded-xl p-3 text-center border border-gray-100">
                                                <p class="text-lg font-bold text-gray-800">{{ $consulta->peso }}</p>
                                                <p class="text-xs text-gray-500">kg / Peso</p>
                                            </div>
                                        @endif
                                        @if ($consulta->talla)
                                            <div class="bg-gray-50 rounded-xl p-3 text-center border border-gray-100">
                                                <p class="text-lg font-bold text-gray-800">{{ $consulta->talla }}</p>
                                                <p class="text-xs text-gray-500">cm / Talla</p>
                                            </div>
                                        @endif
                                        @if ($consulta->temperatura)
                                            <div class="bg-orange-50 rounded-xl p-3 text-center border border-orange-100">
                                                <p class="text-lg font-bold text-orange-500">{{ $consulta->temperatura }}°C</p>
                                                <p class="text-xs text-gray-500">Temperatura</p>
                                            </div>
                                        @endif
                                        @if ($consulta->presion_sistolica)
                                            <div class="bg-red-50 rounded-xl p-3 text-center border border-red-100">
                                                <p class="text-lg font-bold text-red-500">
                                                    {{ $consulta->presion_sistolica }}/{{ $consulta->presion_diastolica }}
                                                </p>
                                                <p class="text-xs text-gray-500">Presión (mmHg)</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            {{-- Diagnóstico --}}
                            <div class="bg-green-50 border border-green-100 rounded-xl p-4">
                                <p class="text-xs font-bold text-clinic-green uppercase mb-2 flex items-center gap-1">
                                    <x-heroicon-o-clipboard-document-check class="w-4 h-4" />
                                    Diagnóstico del médico
                                </p>
                                <p class="text-sm text-gray-800 font-medium">
                                    {{ $consulta->diagnostico ?? 'Sin diagnóstico registrado' }}
                                </p>
                            </div>

                            {{-- Observaciones --}}
                            @if ($consulta->observaciones)
                                <div class="bg-amber-50 border border-amber-100 rounded-xl p-4">
                                    <p class="text-xs font-bold text-amber-600 uppercase mb-2 flex items-center gap-1">
                                        <x-heroicon-o-document-text class="w-4 h-4" />
                                        Observaciones
                                    </p>
                                    <p class="text-sm text-gray-700">{{ $consulta->observaciones }}</p>
                                </div>
                            @endif

                            {{-- Recetas --}}
                            @if ($consulta->recetas->isNotEmpty())
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase mb-3 flex items-center gap-1">
                                        <x-heroicon-o-clipboard-document-list class="w-4 h-4" />
                                        Tratamiento recetado
                                    </p>
                                    @foreach ($consulta->recetas as $receta)
                                        <div class="border border-gray-100 rounded-xl overflow-hidden mb-2">
                                            <div class="flex items-center justify-between px-4 py-2 bg-purple-50 border-b border-purple-100">
                                                <p class="text-xs font-medium text-purple-700">
                                                    Receta #{{ $receta->id }} — {{ $receta->fecha_emision->format('d/m/Y') }}
                                                </p>
                                                <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                                    {{ $receta->estado_despacho === 'completo' ? 'bg-green-100 text-clinic-green' :
                                                       ($receta->estado_despacho === 'parcial' ? 'bg-amber-100 text-amber-600' :
                                                       ($receta->estado_despacho === 'externo' ? 'bg-blue-100 text-blue-600' :
                                                       'bg-gray-100 text-gray-500')) }}">
                                                    {{ $receta->estado_despacho_label }}
                                                </span>
                                            </div>

                                            {{-- Medicamentos detallados --}}
                                            <div class="divide-y divide-gray-50">
                                                @foreach ($receta->detalles as $detalle)
                                                    <div class="px-4 py-3">
                                                        <div class="flex items-start justify-between gap-2">
                                                            <div class="flex-1">
                                                                <p class="text-sm font-bold text-gray-800">
                                                                    {{ $detalle->medicamento->nombre }}
                                                                    @if ($detalle->medicamento->concentracion)
                                                                        <span class="font-normal text-gray-500 text-xs">
                                                                            {{ $detalle->medicamento->concentracion }}
                                                                        </span>
                                                                    @endif
                                                                </p>

                                                                <div class="mt-1 space-y-0.5">
                                                                    <p class="text-xs text-gray-600">
                                                                        <span class="font-medium">Dosis:</span>
                                                                        {{ $detalle->dosis }}
                                                                    </p>
                                                                    @if ($detalle->via_administracion)
                                                                        <p class="text-xs text-gray-500">
                                                                            <span class="font-medium">Vía:</span>
                                                                            {{ $detalle->via_administracion }}
                                                                        </p>
                                                                    @endif
                                                                    @if ($detalle->duracion_dias)
                                                                        <p class="text-xs text-gray-500">
                                                                            <span class="font-medium">Duración:</span>
                                                                            {{ $detalle->duracion_dias }} días
                                                                        </p>
                                                                    @endif
                                                                    @if ($detalle->indicaciones)
                                                                        <p class="text-xs text-amber-700 bg-amber-50 rounded-lg px-2 py-1 mt-1">
                                                                            💊 {{ $detalle->indicaciones }}
                                                                        </p>
                                                                    @endif
                                                                </div>
                                                            </div>

                                                            <div class="text-right flex-shrink-0">
                                                                <p class="text-xs text-gray-400">Entregado</p>
                                                                <p class="text-sm font-bold
                                                                    {{ $detalle->estado === 'entregado' ? 'text-clinic-green' :
                                                                       ($detalle->estado === 'parcial' ? 'text-amber-500' : 'text-gray-400') }}">
                                                                    {{ $detalle->cantidad_entregada }}/{{ $detalle->cantidad_prescrita }}
                                                                </p>
                                                                @if ($detalle->estado === 'entregado')
                                                                    <span class="text-xs text-clinic-green">✓ Completo</span>
                                                                @elseif ($detalle->estado === 'parcial')
                                                                    <span class="text-xs text-amber-500">⚠ Parcial</span>
                                                                @else
                                                                    <span class="text-xs text-gray-400">Pendiente</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>

                                            {{-- Indicaciones generales de la receta --}}
                                            @if ($receta->indicaciones_generales)
                                                <div class="px-4 py-3 bg-blue-50 border-t border-blue-100">
                                                    <p class="text-xs font-bold text-clinic-blue mb-1">
                                                        Indicaciones generales del médico:
                                                    </p>
                                                    <p class="text-xs text-gray-700">
                                                        {{ $receta->indicaciones_generales }}
                                                    </p>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-3 text-xs text-gray-400 bg-gray-50 rounded-xl">
                                    Sin medicamentos recetados en esta consulta
                                </div>
                            @endif

                        @else
                            {{-- Entrada sin consulta asociada --}}
                            <p class="text-sm text-gray-700">{{ $item->descripcion }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        @if ($historial->hasPages())
            <div class="mt-4">{{ $historial->links() }}</div>
        @endif
    @endif
</x-app-layout>