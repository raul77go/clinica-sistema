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