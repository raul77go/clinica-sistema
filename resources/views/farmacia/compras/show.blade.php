<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('farmacia.compras.index') }}" class="text-gray-400 hover:text-gray-600">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <div>
                <h1 class="text-xl font-bold text-gray-800">
                    Compra {{ $compra->numero_factura ?? '#'.$compra->id }}
                </h1>
                <p class="text-sm text-gray-500">
                    {{ $compra->fecha_compra->format('d/m/Y') }} · {{ $compra->proveedor }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto space-y-4">

        {{-- Datos generales --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="grid sm:grid-cols-3 gap-4 text-sm">
                <div>
                    <p class="text-gray-400">Proveedor</p>
                    <p class="font-bold text-gray-800">{{ $compra->proveedor }}</p>
                </div>
                <div>
                    <p class="text-gray-400">N° Compra</p>
                    <p class="font-mono font-medium text-gray-800">{{ $compra->numero_factura ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Registrado por</p>
                    <p class="font-medium text-gray-800">{{ $compra->registradoPor->name }}</p>
                </div>
                @if ($compra->observaciones)
                    <div class="sm:col-span-3">
                        <p class="text-gray-400">Observaciones</p>
                        <p class="text-gray-700">{{ $compra->observaciones }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Lotes registrados en esta compra --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="font-bold text-gray-800">Medicamentos ingresados</h2>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-left">
                    <tr>
                        <th class="px-4 py-3 font-medium">Medicamento</th>
                        <th class="px-4 py-3 font-medium">N° Lote</th>
                        <th class="px-4 py-3 font-medium">Cantidad</th>
                        <th class="px-4 py-3 font-medium">P. compra</th>
                        <th class="px-4 py-3 font-medium">Vencimiento</th>
                        <th class="px-4 py-3 font-medium">Stock actual</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($compra->lotes as $lote)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-medium text-gray-800">
                                    {{ $lote->catalogo->nombre_completo }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    {{ $lote->catalogo->laboratorio }} · {{ $lote->catalogo->unidad }}
                                </p>
                            </td>
                            <td class="px-4 py-3 text-gray-500 font-mono text-xs">
                                {{ $lote->numero_lote ?? '—' }}
                            </td>
                            <td class="px-4 py-3 font-medium text-gray-800">
                                {{ $lote->stock_inicial }}
                            </td>
                            <td class="px-4 py-3 text-gray-700">
                                Bs. {{ number_format($lote->precio_compra, 2) }}
                            </td>
                            <td class="px-4 py-3">
                                @if ($lote->fecha_vencimiento)
                                    <span class="{{ $lote->vencido ? 'text-red-600 font-bold' : ($lote->proximo_a_vencer ? 'text-amber-600 font-medium' : 'text-gray-700') }}">
                                        {{ $lote->fecha_vencimiento->format('d/m/Y') }}
                                    </span>
                                    @if ($lote->vencido)
                                        <span class="block text-xs text-red-500">Vencido</span>
                                    @elseif ($lote->proximo_a_vencer)
                                        <span class="block text-xs text-amber-500">Por vencer</span>
                                    @endif
                                @else
                                    <span class="text-gray-300">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="{{ $lote->stock_disponible == 0 ? 'text-gray-300' : 'text-gray-800 font-medium' }}">
                                    {{ $lote->stock_disponible }} / {{ $lote->stock_inicial }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="5" class="px-4 py-3 text-right font-bold text-gray-700">Total</td>
                        <td colspan="2" class="px-4 py-3 font-bold text-clinic-blue text-lg">
                            Bs. {{ number_format($compra->total, 2) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</x-app-layout>