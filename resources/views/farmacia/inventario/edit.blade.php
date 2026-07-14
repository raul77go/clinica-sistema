<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('farmacia.inventario.index') }}" class="text-gray-400 hover:text-gray-600">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <div>
                <h1 class="text-xl font-bold text-gray-800">{{ $medicamento->nombre_completo }}</h1>
                <p class="text-sm text-gray-500">{{ $medicamento->laboratorio }} · {{ $medicamento->unidad }}</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto space-y-4">

        {{-- Lotes actuales --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="font-bold text-gray-800">Lotes en inventario (orden FIFO)</h2>
                <p class="text-xs text-gray-400 mt-1">Los lotes se despachan de más antiguo/próximo a vencer primero.</p>
            </div>
            @if ($medicamento->lotes->isEmpty())
                <div class="p-6 text-center text-gray-400 text-sm">
                    Sin lotes registrados. Registra una
                    <a href="{{ route('farmacia.compras.create') }}" class="text-clinic-blue hover:underline">compra</a>
                    para agregar stock.
                </div>
            @else
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-left">
                        <tr>
                            <th class="px-4 py-3 font-medium">N° Lote</th>
                            <th class="px-4 py-3 font-medium">Stock disponible</th>
                            <th class="px-4 py-3 font-medium">P. compra</th>
                            <th class="px-4 py-3 font-medium">Vencimiento</th>
                            <th class="px-4 py-3 font-medium">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($medicamento->lotes as $lote)
                            <tr class="{{ $lote->vencido ? 'bg-red-50' : ($lote->proximo_a_vencer ? 'bg-amber-50' : '') }}">
                                <td class="px-4 py-3 text-gray-600">{{ $lote->numero_lote ?? '—' }}</td>
                                <td class="px-4 py-3 font-bold {{ $lote->stock_disponible == 0 ? 'text-gray-300' : 'text-gray-800' }}">
                                    {{ $lote->stock_disponible }} / {{ $lote->stock_inicial }}
                                </td>
                                <td class="px-4 py-3 text-gray-600">Bs. {{ number_format($lote->precio_compra, 2) }}</td>
                                <td class="px-4 py-3">
                                    {{ $lote->fecha_vencimiento?->format('d/m/Y') ?? '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    @if ($lote->vencido)
                                        <span class="text-xs font-bold text-red-600 bg-red-100 px-2 py-1 rounded-full">Vencido</span>
                                    @elseif ($lote->proximo_a_vencer)
                                        <span class="text-xs font-bold text-amber-600 bg-amber-100 px-2 py-1 rounded-full">Por vencer</span>
                                    @elseif ($lote->stock_disponible == 0)
                                        <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded-full">Agotado</span>
                                    @else
                                        <span class="text-xs text-clinic-green bg-green-50 px-2 py-1 rounded-full">Disponible</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
        {{-- Ajuste de lotes (corrección FIFO) --}}
        @if ($medicamento->lotes->count() > 1)
            <div class="bg-white rounded-2xl border border-amber-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-amber-100 bg-amber-50">
                    <h2 class="font-bold text-amber-700 flex items-center gap-2">
                        <x-heroicon-o-arrows-right-left class="w-5 h-5" />
                        Ajuste de lotes (corrección FIFO)
                    </h2>
                    <p class="text-xs text-amber-600 mt-1">
                        Si se despachó del lote incorrecto, usa este formulario para corregir el stock entre lotes.
                        El stock se transfiere del lote que se usó incorrectamente al lote que debió usarse.
                    </p>
                </div>
                <div class="p-5" x-data="{ abierto: false }">
                    <button @click="abierto = !abierto" type="button"
                            class="text-sm text-amber-600 hover:underline flex items-center gap-1">
                        <x-heroicon-o-wrench-screwdriver class="w-4 h-4" />
                        Realizar ajuste de lote
                    </button>

                    <form x-show="abierto" x-cloak
                          method="POST"
                          action="{{ route('farmacia.inventario.ajustar-lote', $medicamento) }}"
                          class="mt-4 space-y-4 border-t border-amber-100 pt-4">
                        @csrf

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">
                                    Lote que SE USÓ (incorrecto)
                                    <span class="text-gray-400">← stock saldrá de aquí</span>
                                </label>
                                <select name="lote_destino_id" required
                                        class="w-full rounded-lg border-gray-300 text-sm focus:border-amber-400 focus:ring-amber-400">
                                    <option value="">Selecciona el lote usado...</option>
                                    @foreach ($medicamento->lotes->where('stock_disponible', '>', 0) as $lote)
                                        <option value="{{ $lote->id }}">
                                            Lote {{ $lote->numero_lote ?? '#'.$lote->id }}
                                            — Vence: {{ $lote->fecha_vencimiento?->format('d/m/Y') ?? 'Sin fecha' }}
                                            — Stock: {{ $lote->stock_disponible }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">
                                    Lote que DEBIÓ USARSE (FIFO correcto)
                                    <span class="text-gray-400">← stock volverá aquí</span>
                                </label>
                                <select name="lote_origen_id" required
                                        class="w-full rounded-lg border-gray-300 text-sm focus:border-amber-400 focus:ring-amber-400">
                                    <option value="">Selecciona el lote correcto...</option>
                                    @foreach ($medicamento->lotes->sortBy('fecha_vencimiento') as $lote)
                                        <option value="{{ $lote->id }}">
                                            Lote {{ $lote->numero_lote ?? '#'.$lote->id }}
                                            — Vence: {{ $lote->fecha_vencimiento?->format('d/m/Y') ?? 'Sin fecha' }}
                                            — Stock actual: {{ $lote->stock_disponible }}
                                            @if ($lote->fecha_vencimiento && $lote->fecha_vencimiento->lte(now()->addDays(30)))
                                                ⚠ PRÓXIMO A VENCER
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Cantidad a ajustar</label>
                                <input type="number" name="cantidad" min="1" required
                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-amber-400 focus:ring-amber-400"
                                       placeholder="Ej: 10" />
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Motivo del ajuste</label>
                                <input type="text" name="motivo" required
                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-amber-400 focus:ring-amber-400"
                                       placeholder="Ej: Error en despacho del día 07/07/2026" />
                            </div>
                        </div>

                        <div class="bg-amber-50 border border-amber-100 rounded-xl p-3 text-xs text-amber-700">
                            <p class="font-medium mb-1">¿Cómo funciona este ajuste?</p>
                            <p>El sistema transfiere el stock contable entre lotes para reflejar lo que debió ocurrir físicamente.
                            Este ajuste queda registrado en la auditoría del sistema con tu usuario y la fecha.</p>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg bg-amber-500 text-white text-sm font-medium hover:bg-amber-600 transition">
                                Confirmar ajuste
                            </button>
                            <button type="button" @click="abierto = false"
                                    class="px-4 py-2 rounded-lg bg-gray-100 text-gray-600 text-sm hover:bg-gray-200 transition">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- Editar precio venta y stock mínimo --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-bold text-gray-800 mb-4">Ajustar precio de venta y alerta de stock</h2>

            <form method="POST" action="{{ route('farmacia.inventario.update', $medicamento) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="precio_venta" value="Precio de venta (Bs.)" />
                        <x-text-input id="precio_venta" name="precio_venta" type="number"
                                       step="0.01" min="0" required
                                       value="{{ old('precio_venta', $medicamento->precio_venta) }}"
                                       class="block mt-1 w-full" />
                        <x-input-error :messages="$errors->get('precio_venta')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="stock_minimo" value="Stock mínimo para alertas" />
                        <x-text-input id="stock_minimo" name="stock_minimo" type="number"
                                       min="0" required
                                       value="{{ old('stock_minimo', $medicamento->stock_minimo) }}"
                                       class="block mt-1 w-full" />
                        <x-input-error :messages="$errors->get('stock_minimo')" class="mt-1" />
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                        Guardar cambios
                    </button>
                    <a href="{{ route('farmacia.inventario.index') }}"
                       class="px-4 py-2 rounded-lg bg-gray-100 text-gray-600 text-sm font-medium hover:bg-gray-200 transition">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>