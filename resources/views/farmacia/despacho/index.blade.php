<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Despacho de Recetas</h1>
            <p class="text-sm text-gray-500">Recetas pendientes de entrega</p>
        </div>
    </x-slot>
    {{-- Alertas FIFO --}}
    @if (session('alertas_fifo'))
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 mb-4">
            <p class="font-bold text-amber-700 flex items-center gap-2 mb-2">
                <x-heroicon-o-exclamation-triangle class="w-5 h-5" />
                Alertas del último despacho
            </p>
            <ul class="space-y-1">
                @foreach (session('alertas_fifo') as $alerta)
                    <li class="text-sm text-amber-700">• {{ $alerta }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    {{-- Filtros --}}
    <form method="GET" action="{{ route('farmacia.despacho.index') }}"
          class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-4">
        <div class="grid sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Buscar paciente</label>
                <div class="relative">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
                    <input type="text" name="buscar" value="{{ request('buscar') }}"
                           placeholder="Nombre, apellido o CI..."
                           class="w-full rounded-lg border-gray-300 pl-9 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Estado de despacho</label>
                <select name="estado" class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                    <option value="">Pendientes y parciales</option>
                    <option value="pendiente" @selected(request('estado') === 'pendiente')>Solo pendientes</option>
                    <option value="parcial" @selected(request('estado') === 'parcial')>Solo parciales</option>
                    <option value="completo" @selected(request('estado') === 'completo')>Completados</option>
                    <option value="externo" @selected(request('estado') === 'externo')>Retiradas externamente</option>
                </select>
            </div>
        </div>
        <div class="flex gap-2 mt-3">
            <button type="submit" class="px-4 py-2 bg-clinic-blue text-white text-sm rounded-lg hover:bg-blue-600 transition">
                Filtrar
            </button>
            <a href="{{ route('farmacia.despacho.index') }}"
               class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-lg hover:bg-gray-200 transition">
                Limpiar
            </a>
        </div>
    </form>

    {{-- Lista de recetas --}}
    <div class="space-y-3">
        @forelse ($recetas as $receta)
            @php
                $paciente = $receta->consulta?->cita?->paciente;
            @endphp
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-start justify-between flex-wrap gap-3">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <p class="font-bold text-gray-800">{{ $paciente?->nombre_completo ?? 'Paciente desconocido' }}</p>
                            <span class="text-xs font-medium px-2 py-0.5 rounded-full
                                {{ $receta->estado_despacho === 'completo' ? 'bg-green-50 text-clinic-green' :
                                   ($receta->estado_despacho === 'parcial' ? 'bg-amber-50 text-amber-600' :
                                   'bg-gray-100 text-gray-500') }}">
                                {{ $receta->estado_despacho_label }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500">
                            Receta #{{ $receta->id }} ·
                            Dr. {{ $receta->medico->nombre_completo }} ·
                            {{ $receta->fecha_emision->format('d/m/Y') }}
                        </p>

                        {{-- Medicamentos de la receta --}}
                        <div class="mt-2 space-y-1">
                            @foreach ($receta->detalles as $detalle)
                                <div class="flex items-center gap-2 text-xs">
                                    <span class="w-2 h-2 rounded-full flex-shrink-0
                                        {{ $detalle->estado === 'entregado' ? 'bg-clinic-green' :
                                           ($detalle->estado === 'parcial' ? 'bg-amber-400' : 'bg-gray-300') }}">
                                    </span>
                                    <span class="text-gray-700">
                                        {{ $detalle->medicamento->nombre }}
                                        — {{ $detalle->cantidad_entregada }}/{{ $detalle->cantidad_prescrita }}
                                        entregado
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @if ($receta->estado_despacho !== 'completo')
                        <a href="{{ route('farmacia.despacho.show', $receta) }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition flex-shrink-0">
                            <x-heroicon-o-archive-box-arrow-down class="w-4 h-4" />
                            Despachar
                        </a>
                    @else
                        <a href="{{ route('farmacia.despacho.show', $receta) }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gray-100 text-gray-600 text-sm font-medium hover:bg-gray-200 transition flex-shrink-0">
                            <x-heroicon-o-eye class="w-4 h-4" />
                            Ver detalle
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center shadow-sm">
                <x-heroicon-o-clipboard-document-check class="w-12 h-12 text-gray-300 mx-auto mb-3" />
                <p class="text-gray-500 text-sm">No hay recetas pendientes de despacho.</p>
            </div>
        @endforelse
    </div>

    @if ($recetas->hasPages())
        <div class="mt-4">
            {{ $recetas->links() }}
        </div>
    @endif
</x-app-layout>