<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('medico.consultas.show', $receta->consulta->cita) }}" class="text-gray-400 hover:text-gray-600">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <div>
                <h1 class="text-xl font-bold text-gray-800">Receta #{{ $receta->id }}</h1>
                <p class="text-sm text-gray-500">{{ $receta->fecha_emision->format('d/m/Y') }} · {{ $receta->consulta->cita->paciente->nombre_completo }}</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-100">
            <div>
                <p class="text-sm text-gray-400">Prescrito por</p>
                <p class="font-bold text-gray-800">{{ $receta->medico->nombre_completo }}</p>
            </div>
            <span class="text-xs font-medium px-2 py-1 rounded-full
                {{ $receta->estado_despacho === 'completo' ? 'bg-green-50 text-clinic-green' : ($receta->estado_despacho === 'parcial' ? 'bg-amber-50 text-amber-600' : 'bg-gray-100 text-gray-500') }}">
                {{ $receta->estado_despacho_label }}
            </span>
        </div>

        <div class="space-y-3">
            @foreach ($receta->detalles as $detalle)
                <div class="border border-gray-100 rounded-xl p-4">
                    <div class="flex items-center justify-between mb-1">
                        <p class="font-bold text-gray-800">{{ $detalle->medicamento->nombre }} {{ $detalle->medicamento->concentracion }}</p>
                        <span class="text-xs font-medium px-2 py-0.5 rounded-full
                            {{ $detalle->estado === 'entregado' ? 'bg-green-50 text-clinic-green' : ($detalle->estado === 'parcial' ? 'bg-amber-50 text-amber-600' : 'bg-gray-100 text-gray-500') }}">
                            {{ $detalle->cantidad_entregada }}/{{ $detalle->cantidad_prescrita }} entregado
                        </span>
                    </div>
                    <p class="text-sm text-gray-600">{{ $detalle->dosis }}</p>
                    @if ($detalle->via_administracion)
                        <p class="text-xs text-gray-400 mt-1">Vía: {{ $detalle->via_administracion }}</p>
                    @endif
                    @if ($detalle->duracion_dias)
                        <p class="text-xs text-gray-400">Duración: {{ $detalle->duracion_dias }} días</p>
                    @endif
                    @if ($detalle->indicaciones)
                        <p class="text-xs text-gray-500 mt-1 italic">{{ $detalle->indicaciones }}</p>
                    @endif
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
</x-app-layout>