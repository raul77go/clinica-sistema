<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('farmacia.despacho.index') }}" class="text-gray-400 hover:text-gray-600">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <div>
                <h1 class="text-xl font-bold text-gray-800">Despacho de Receta #{{ $receta->id }}</h1>
                <p class="text-sm text-gray-500">
                    {{ $receta->consulta?->cita?->paciente?->nombre_completo }} ·
                    {{ $receta->fecha_emision->format('d/m/Y') }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto space-y-4">

        {{-- Info receta --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="grid sm:grid-cols-3 gap-4 text-sm">
                <div>
                    <p class="text-gray-400">Paciente</p>
                    <p class="font-bold text-gray-800">{{ $receta->consulta?->cita?->paciente?->nombre_completo }}</p>
                    <p class="text-xs text-gray-400">CI: {{ $receta->consulta?->cita?->paciente?->ci }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Médico prescriptor</p>
                    <p class="font-medium text-gray-800">{{ $receta->medico->nombre_completo }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Estado de despacho</p>
                    <span
                        class="inline-flex mt-1 px-2 py-1 rounded-full text-xs font-medium
                        {{ $receta->estado_despacho === 'completo'
                            ? 'bg-green-50 text-clinic-green'
                            : ($receta->estado_despacho === 'parcial'
                                ? 'bg-amber-50 text-amber-600'
                                : 'bg-gray-100 text-gray-500') }}">
                        {{ $receta->estado_despacho_label }}
                    </span>
                </div>
            </div>
            @if ($receta->indicaciones_generales)
                <div class="mt-3 pt-3 border-t border-gray-100">
                    <p class="text-xs text-gray-400 mb-1">Indicaciones generales</p>
                    <p class="text-sm text-gray-700">{{ $receta->indicaciones_generales }}</p>
                </div>
            @endif
        </div>
        {{-- Opción: retirar externamente --}}
        <div
            class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center justify-between flex-wrap gap-3">
            <div>
                <p class="text-sm font-medium text-gray-700">¿El paciente retirará los medicamentos en otra farmacia?
                </p>
                <p class="text-xs text-gray-400">La receta quedará registrada pero no se descontará stock ni se generará
                    cobro.</p>
            </div>
            <form method="POST" action="{{ route('farmacia.despacho.externo', $receta) }}"
                onsubmit="return confirm('¿Confirmar que el paciente retirará esta receta en una farmacia externa?')">
                @csrf @method('PATCH')
                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-gray-100 text-gray-600 text-sm font-medium hover:bg-gray-200 transition">
                    Marcar como retirada externamente
                </button>
            </form>
        </div>

        {{-- Formulario de despacho --}}
        @if ($receta->estado_despacho !== 'completo')
            <form method="POST" action="{{ route('farmacia.despacho.entregar', $receta) }}">
                @csrf
                <div class="space-y-3">
                    @foreach ($receta->detalles as $detalle)
                        @php
                            $lotes = $lotesDisponibles[$detalle->id] ?? collect();
                            $stockDisponible = $lotes->sum('stock_disponible');
                            $pendiente = $detalle->cantidad_prescrita - $detalle->cantidad_entregada;
                            $maxEntregar = min($pendiente, $stockDisponible);
                        @endphp

                        <div
                            class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5
                            {{ $detalle->estado === 'entregado' ? 'opacity-60' : '' }}">
                            <input type="hidden" name="detalles[{{ $loop->index }}][receta_detalle_id]"
                                value="{{ $detalle->id }}" />

                            <div class="flex items-start justify-between mb-3">
                                <div>
                                    <p class="font-bold text-gray-800">{{ $detalle->medicamento->nombre }}</p>
                                    <p class="text-xs text-gray-500">{{ $detalle->dosis }}</p>
                                    @if ($detalle->via_administracion)
                                        <p class="text-xs text-gray-400">Vía: {{ $detalle->via_administracion }}</p>
                                    @endif
                                    @if ($detalle->indicaciones)
                                        <p class="text-xs text-gray-400 italic">{{ $detalle->indicaciones }}</p>
                                    @endif
                                </div>
                                <span
                                    class="text-xs font-medium px-2 py-1 rounded-full flex-shrink-0
                                    {{ $detalle->estado === 'entregado'
                                        ? 'bg-green-50 text-clinic-green'
                                        : ($detalle->estado === 'parcial'
                                            ? 'bg-amber-50 text-amber-600'
                                            : 'bg-gray-100 text-gray-500') }}">
                                    {{ $detalle->cantidad_entregada }}/{{ $detalle->cantidad_prescrita }}
                                </span>
                            </div>

                            {{-- Lotes disponibles (FIFO) --}}
                            @if ($lotes->isNotEmpty())
                                <div class="mb-3 p-3 bg-blue-50 rounded-xl">
                                    <p class="text-xs font-medium text-clinic-blue mb-2">
                                        Lotes disponibles (orden FIFO — primero el que vence antes):
                                    </p>
                                    <div class="space-y-1">
                                        @foreach ($lotes as $lote)
                                            <div class="flex items-center justify-between text-xs">
                                                <span class="text-gray-600">
                                                    Lote: {{ $lote->numero_lote ?? 'Sin N°' }}
                                                    @if ($lote->fecha_vencimiento)
                                                        · Vence: <span
                                                            class="{{ $lote->proximo_a_vencer ? 'text-amber-600 font-bold' : 'text-gray-600' }}">
                                                            {{ $lote->fecha_vencimiento->format('d/m/Y') }}
                                                        </span>
                                                    @endif
                                                </span>
                                                <span class="font-bold text-gray-800">{{ $lote->stock_disponible }}
                                                    disp.</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <div class="mb-3 p-3 bg-red-50 rounded-xl">
                                    <p class="text-xs text-red-600 font-medium flex items-center gap-1">
                                        <x-heroicon-o-exclamation-triangle class="w-4 h-4" />
                                        Sin stock disponible para este medicamento.
                                    </p>
                                </div>
                            @endif

                            {{-- Cantidad a entregar --}}
                            @if ($detalle->estado !== 'entregado')
                                <div class="flex items-center gap-3">
                                    <div class="flex-1">
                                        <label class="block text-xs font-medium text-gray-500 mb-1">
                                            Cantidad a entregar
                                            <span class="text-gray-400">(pendiente: {{ $pendiente }}, disponible:
                                                {{ $stockDisponible }})</span>
                                        </label>
                                        <input type="number" name="detalles[{{ $loop->index }}][cantidad_entregar]"
                                            min="0" max="{{ $maxEntregar }}" value="{{ $maxEntregar }}"
                                            {{ $stockDisponible == 0 ? 'disabled' : '' }}
                                            class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue {{ $stockDisponible == 0 ? 'bg-gray-50 text-gray-400' : '' }}" />
                                    </div>
                                    @if ($stockDisponible == 0)
                                        <input type="hidden" name="detalles[{{ $loop->index }}][cantidad_entregar]"
                                            value="0" />
                                    @endif
                                </div>
                            @else
                                <input type="hidden" name="detalles[{{ $loop->index }}][cantidad_entregar]"
                                    value="0" />
                                <p class="text-xs text-clinic-green font-medium flex items-center gap-1">
                                    <x-heroicon-o-check-circle class="w-4 h-4" />
                                    Medicamento completamente entregado
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div
                    class="mt-4 bg-clinic-softgreen border border-green-200 rounded-2xl p-5 flex items-center justify-between flex-wrap gap-3">
                    <div>
                        <p class="text-sm font-medium text-gray-700">Al confirmar el despacho:</p>
                        <p class="text-xs text-gray-500">Se descontará el stock por lote (FIFO) y se generará el cobro
                            en Caja.</p>
                    </div>
                    <button type="submit"
                        class="px-6 py-3 rounded-xl bg-clinic-blue text-white font-semibold text-sm hover:bg-blue-600 transition shadow-lg shadow-blue-200">
                        Confirmar Despacho
                    </button>
                </div>
            </form>
        @else
            {{-- Receta completamente despachada --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 text-center">
                <x-heroicon-o-check-circle class="w-12 h-12 text-clinic-green mx-auto mb-3" />
                <p class="font-bold text-gray-800 mb-1">Receta completamente despachada</p>
                <p class="text-sm text-gray-500">Todos los medicamentos han sido entregados al paciente.</p>
            </div>

            {{-- Detalle de lo entregado (solo lectura) --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h2 class="font-bold text-gray-800">Detalle entregado</h2>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach ($receta->detalles as $detalle)
                        <div class="px-5 py-4 flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-800">{{ $detalle->medicamento->nombre }}</p>
                                <p class="text-xs text-gray-500">{{ $detalle->dosis }}</p>
                            </div>
                            <span class="text-xs font-bold text-clinic-green">
                                {{ $detalle->cantidad_entregada }}/{{ $detalle->cantidad_prescrita }} entregado
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
