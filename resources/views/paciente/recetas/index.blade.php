<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold text-gray-800">Mis Recetas</h1>
        <p class="text-sm text-gray-500">Medicamentos prescritos por tus médicos</p>
    </x-slot>

    @if ($recetas->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center shadow-sm">
            <x-heroicon-o-clipboard-document-list class="w-12 h-12 text-gray-300 mx-auto mb-3" />
            <p class="text-gray-500 text-sm">No tienes recetas registradas aún.</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($recetas as $receta)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-start justify-between flex-wrap gap-3 mb-3">
                        <div>
                            <p class="font-bold text-gray-800">{{ $receta->consulta->cita->especialidad->nombre }}</p>
                            <p class="text-xs text-gray-500">
                                {{ $receta->medico->nombre_completo }} ·
                                {{ $receta->fecha_emision->format('d/m/Y') }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-medium px-2 py-1 rounded-full
                                {{ $receta->estado_despacho === 'completo' ? 'bg-green-50 text-clinic-green' :
                                   ($receta->estado_despacho === 'parcial' ? 'bg-amber-50 text-amber-600' :
                                   ($receta->estado_despacho === 'externo' ? 'bg-purple-50 text-purple-600' :
                                   'bg-gray-100 text-gray-500')) }}">
                                {{ $receta->estado_despacho_label }}
                            </span>
                            <a href="{{ route('paciente.recetas.show', $receta) }}"
                               class="text-xs text-clinic-blue hover:underline">Ver detalle</a>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        @foreach ($receta->detalles as $detalle)
                            <span class="text-xs bg-gray-50 text-gray-600 px-2 py-1 rounded-lg border border-gray-100">
                                {{ $detalle->medicamento->nombre }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        @if ($recetas->hasPages())
            <div class="mt-4">{{ $recetas->links() }}</div>
        @endif
    @endif
</x-app-layout>