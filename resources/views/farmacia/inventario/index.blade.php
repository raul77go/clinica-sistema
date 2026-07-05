<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-800">Inventario de Medicamentos</h1>
                <p class="text-sm text-gray-500">{{ $stats['total'] }} medicamentos en catálogo</p>
            </div>
            <a href="{{ route('farmacia.compras.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                <x-heroicon-o-plus class="w-4 h-4" />
                Registrar compra
            </a>
        </div>
    </x-slot>

    {{-- Alertas --}}
    <div class="grid sm:grid-cols-3 gap-4 mb-4">
        <a href="{{ route('farmacia.inventario.index') }}"
           class="bg-white rounded-2xl border p-4 shadow-sm hover:shadow-md transition {{ !request('filtro') ? 'border-clinic-blue ring-1 ring-clinic-blue' : 'border-gray-100' }}">
            <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
            <p class="text-sm text-gray-500">Total medicamentos</p>
        </a>
        <a href="{{ route('farmacia.inventario.index', ['filtro' => 'stock_bajo']) }}"
           class="bg-white rounded-2xl border p-4 shadow-sm hover:shadow-md transition {{ request('filtro') === 'stock_bajo' ? 'border-red-400 ring-1 ring-red-400' : 'border-gray-100' }}">
            <p class="text-2xl font-bold text-red-500">{{ $stats['stock_bajo'] }}</p>
            <p class="text-sm text-gray-500">Stock bajo</p>
        </a>
        <a href="{{ route('farmacia.inventario.index', ['filtro' => 'por_vencer']) }}"
           class="bg-white rounded-2xl border p-4 shadow-sm hover:shadow-md transition {{ request('filtro') === 'por_vencer' ? 'border-amber-400 ring-1 ring-amber-400' : 'border-gray-100' }}">
            <p class="text-2xl font-bold text-amber-500">{{ $stats['por_vencer'] }}</p>
            <p class="text-sm text-gray-500">Próximos a vencer (30 días)</p>
        </a>
    </div>

    {{-- Búsqueda --}}
    <form method="GET" action="{{ route('farmacia.inventario.index') }}" class="mb-4" id="form-busqueda">
        @if(request('filtro'))
            <input type="hidden" name="filtro" value="{{ request('filtro') }}">
        @endif
        <div class="relative">
            <x-heroicon-o-magnifying-glass class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
            <input type="text" name="buscar" id="input-buscar"
                   value="{{ request('buscar') }}"
                   placeholder="Buscar por nombre, concentración o laboratorio..."
                   class="w-full rounded-xl border-gray-300 pl-10 pr-10 text-sm focus:border-clinic-blue focus:ring-clinic-blue"
                   autocomplete="off" />
            @if(request('buscar'))
                <a href="{{ route('farmacia.inventario.index', request()->except('buscar')) }}"
                   class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <x-heroicon-o-x-mark class="w-4 h-4" />
                </a>
            @endif
        </div>
    </form>

    {{-- Tabla de inventario --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if ($medicamentos->isEmpty())
            <div class="p-10 text-center text-gray-400">
                <x-heroicon-o-archive-box class="w-10 h-10 mx-auto mb-2" />
                <p class="text-sm mb-3">
                    @if(request('buscar'))
                        No se encontraron medicamentos con "{{ request('buscar') }}".
                    @else
                        El inventario está vacío. Registra una compra para agregar medicamentos.
                    @endif
                </p>
                <a href="{{ route('farmacia.compras.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                    <x-heroicon-o-plus class="w-4 h-4" />
                    Registrar primera compra
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-left">
                        <tr>
                            <th class="px-4 py-3 font-medium">Medicamento</th>
                            <th class="px-4 py-3 font-medium">Stock total</th>
                            <th class="px-4 py-3 font-medium">Lotes disponibles</th>
                            <th class="px-4 py-3 font-medium">Precio venta</th>
                            <th class="px-4 py-3 font-medium">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($medicamentos as $medicamento)
                            @php
                                $stockTotal = $medicamento->stock_total;
                                $stockBajo = $stockTotal <= $medicamento->stock_minimo;
                                $lotes = $medicamento->lotes->where('stock_disponible', '>', 0);
                            @endphp
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3">
                                    <p class="font-medium text-gray-800">{{ $medicamento->nombre_completo }}</p>
                                    <p class="text-xs text-gray-400">{{ $medicamento->laboratorio }} · {{ $medicamento->unidad }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="font-bold {{ $stockBajo ? 'text-red-500' : 'text-gray-800' }}">
                                        {{ $stockTotal }}
                                    </span>
                                    <span class="text-xs text-gray-400">/ mín. {{ $medicamento->stock_minimo }}</span>
                                    @if ($stockBajo)
                                        <span class="block text-xs text-red-400 font-medium">⚠ Stock bajo</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($lotes->isEmpty())
                                        <span class="text-xs text-gray-400">Sin lotes</span>
                                    @else
                                        <div class="space-y-1">
                                            @foreach ($lotes as $lote)
                                                @php
                                                    $vencido = $lote->vencido;
                                                    $porVencer = $lote->proximo_a_vencer && !$vencido;
                                                @endphp
                                                <div class="flex items-center gap-2 text-xs">
                                                    <span class="font-medium {{ $vencido ? 'text-red-600' : ($porVencer ? 'text-amber-600' : 'text-gray-700') }}">
                                                        {{ $lote->stock_disponible }} {{ $medicamento->unidad }}
                                                    </span>
                                                    @if ($lote->fecha_vencimiento)
                                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-medium
                                                            {{ $vencido ? 'bg-red-100 text-red-600' : ($porVencer ? 'bg-amber-100 text-amber-600' : 'bg-gray-100 text-gray-500') }}">
                                                            {{ $vencido ? 'VENCIDO' : ($porVencer ? '⚠ ' : '') }}Vence: {{ $lote->fecha_vencimiento->format('d/m/Y') }}
                                                        </span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-gray-700">
                                    Bs. {{ number_format($medicamento->precio_venta, 2) }}
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('farmacia.inventario.edit', $medicamento) }}"
                                       class="text-xs text-clinic-blue hover:underline">
                                        Editar precios
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Paginación --}}
            @if ($medicamentos->hasPages())
                <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-between">
                    <p class="text-sm text-gray-500">
                        Mostrando {{ $medicamentos->firstItem() }}-{{ $medicamentos->lastItem() }} de {{ $medicamentos->total() }} medicamentos
                    </p>
                    {{ $medicamentos->links() }}
                </div>
            @endif
        @endif
    </div>

    {{-- Búsqueda automática al escribir (debounce) --}}
    <script>
        const input = document.getElementById('input-buscar');
        const form = document.getElementById('form-busqueda');
        let timer;
        input?.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => form.submit(), 400);
        });
    </script>
</x-app-layout>