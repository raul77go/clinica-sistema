<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold text-gray-800">Panel de Farmacia</h1>
        <p class="text-sm text-gray-500">Inventario y despacho de recetas</p>
    </x-slot>

    <div class="grid sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center mb-3">
                <x-heroicon-o-exclamation-triangle class="w-5 h-5 text-red-500" />
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['medicamentos_stock_bajo'] }}</p>
            <p class="text-sm text-gray-500">Stock bajo</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center mb-3">
                <x-heroicon-o-clock class="w-5 h-5 text-amber-500" />
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['medicamentos_por_vencer'] }}</p>
            <p class="text-sm text-gray-500">Próximos a vencer</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center mb-3">
                <x-heroicon-o-clipboard-document-list class="w-5 h-5 text-clinic-blue" />
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['recetas_pendientes'] }}</p>
            <p class="text-sm text-gray-500">Recetas por despachar</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="font-bold text-gray-800">Alertas de stock bajo</h2>
            </div>
            @if ($alertasStock->isEmpty())
                <div class="p-6 text-center text-gray-400 text-sm">Sin alertas de stock.</div>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach ($alertasStock as $medicamento)
                        <div class="flex items-center justify-between px-5 py-3">
                            <div>
                                <p class="font-medium text-gray-800 text-sm">{{ $medicamento->nombre }} {{ $medicamento->concentracion }}</p>
                                <p class="text-xs text-gray-400">Mínimo: {{ $medicamento->stock_minimo }}</p>
                            </div>
                            <span class="text-sm font-bold text-red-500">{{ $medicamento->stock }} u.</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="font-bold text-gray-800">Próximos a vencer (30 días)</h2>
            </div>
            @if ($alertasVencimiento->isEmpty())
                <div class="p-6 text-center text-gray-400 text-sm">Sin medicamentos próximos a vencer.</div>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach ($alertasVencimiento as $medicamento)
                        <div class="flex items-center justify-between px-5 py-3">
                            <div>
                                <p class="font-medium text-gray-800 text-sm">{{ $medicamento->nombre }} {{ $medicamento->concentracion }}</p>
                                <p class="text-xs text-gray-400">Stock: {{ $medicamento->stock }} u.</p>
                            </div>
                            <span class="text-sm font-bold text-amber-500">{{ $medicamento->fecha_vencimiento->format('d/m/Y') }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>