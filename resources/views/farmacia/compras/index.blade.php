<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-800">Compras de Medicamentos</h1>
                <p class="text-sm text-gray-500">Historial de ingresos al inventario</p>
            </div>
            <a href="{{ route('farmacia.compras.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                <x-heroicon-o-plus class="w-4 h-4" />
                Registrar compra
            </a>
        </div>
    </x-slot>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if ($compras->isEmpty())
            <div class="p-10 text-center text-gray-400">
                <x-heroicon-o-shopping-cart class="w-10 h-10 mx-auto mb-2" />
                <p class="text-sm mb-3">No hay compras registradas aún.</p>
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
                            <th class="px-4 py-3 font-medium">N° Compra</th>
                            <th class="px-4 py-3 font-medium">Fecha</th>
                            <th class="px-4 py-3 font-medium">Proveedor</th>
                            <th class="px-4 py-3 font-medium">Medicamentos</th>
                            <th class="px-4 py-3 font-medium">Total</th>
                            <th class="px-4 py-3 font-medium">Registrado por</th>
                            <th class="px-4 py-3 font-medium">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($compras as $compra)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3">
                                    <span class="font-mono text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded">
                                        {{ $compra->numero_factura ?? '—' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-700">
                                    {{ $compra->fecha_compra->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3 font-medium text-gray-800">
                                    {{ $compra->proveedor }}
                                </td>
                                <td class="px-4 py-3 text-gray-500">
                                    {{ $compra->lotes->count() }} ítem(s)
                                </td>
                                <td class="px-4 py-3 font-bold text-gray-800">
                                    Bs. {{ number_format($compra->total, 2) }}
                                </td>
                                <td class="px-4 py-3 text-gray-500">
                                    {{ $compra->registradoPor->name }}
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('farmacia.compras.show', $compra) }}"
                                       class="text-xs text-clinic-blue hover:underline">
                                        Ver detalle
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($compras->hasPages())
                <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-between">
                    <p class="text-sm text-gray-500">
                        Mostrando {{ $compras->firstItem() }}-{{ $compras->lastItem() }} de {{ $compras->total() }} compras
                    </p>
                    {{ $compras->links() }}
                </div>
            @endif
        @endif
    </div>
</x-app-layout>
