<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('paciente.recetas.index') }}" class="text-gray-400 hover:text-gray-600">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <div>
                <h1 class="text-xl font-bold text-gray-800">Receta Médica</h1>
                <p class="text-sm text-gray-500">{{ $receta->fecha_emision->format('d/m/Y') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-xl mx-auto space-y-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-100">
                <div>
                    <p class="text-xs text-gray-400">Prescrito por</p>
                    <p class="font-bold text-gray-800">{{ $receta->medico->nombre_completo }}</p>
                    <p class="text-xs text-gray-500">{{ $receta->consulta->cita->especialidad->nombre }}</p>
                </div>
                <span class="text-xs font-medium px-2 py-1 rounded-full
                    {{ $receta->estado_despacho === 'completo' ? 'bg-green-50 text-clinic-green' :
                       ($receta->estado_despacho === 'externo' ? 'bg-purple-50 text-purple-600' :
                       'bg-gray-100 text-gray-500') }}">
                    {{ $receta->estado_despacho_label }}
                </span>
            </div>

            <div class="space-y-3">
                @foreach ($receta->detalles as $detalle)
                    <div class="border border-gray-100 rounded-xl p-4">
                        <p class="font-bold text-gray-800">{{ $detalle->medicamento->nombre }}</p>
                        <p class="text-sm text-gray-600 mt-1">{{ $detalle->dosis }}</p>
                        @if ($detalle->via_administracion)
                            <p class="text-xs text-gray-400 mt-1">Vía: {{ $detalle->via_administracion }}</p>
                        @endif
                        @if ($detalle->duracion_dias)
                            <p class="text-xs text-gray-400">Duración: {{ $detalle->duracion_dias }} días</p>
                        @endif
                        @if ($detalle->indicaciones)
                            <p class="text-xs text-amber-600 mt-1 italic">{{ $detalle->indicaciones }}</p>
                        @endif
                        <div class="flex items-center justify-between mt-2 pt-2 border-t border-gray-50">
                            <span class="text-xs text-gray-400">Cantidad prescrita: {{ $detalle->cantidad_prescrita }}</span>
                            <span class="text-xs font-medium
                                {{ $detalle->estado === 'entregado' ? 'text-clinic-green' :
                                   ($detalle->estado === 'parcial' ? 'text-amber-600' : 'text-gray-400') }}">
                                Entregado: {{ $detalle->cantidad_entregada }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($receta->indicaciones_generales)
                <div class="mt-4 p-4 bg-blue-50 rounded-xl">
                    <p class="text-xs font-bold text-clinic-blue mb-1">Indicaciones generales</p>
                    <p class="text-sm text-gray-700">{{ $receta->indicaciones_generales }}</p>
                </div>
            @endif
        </div>

        {{-- Nota para compra externa --}}
        @if (in_array($receta->estado_despacho, ['pendiente', 'parcial']))
            <div class="bg-amber-50 border border-amber-100 rounded-2xl p-4 text-sm text-amber-700">
                <p class="font-medium mb-1 flex items-center gap-2">
                    <x-heroicon-o-information-circle class="w-4 h-4" />
                    ¿Vas a comprar en otra farmacia?
                </p>
                <p class="text-xs">Puedes mostrar esta pantalla en cualquier farmacia externa. Los medicamentos están listados con su dosis e indicaciones.</p>
            </div>
        @endif
    </div>
</x-app-layout>