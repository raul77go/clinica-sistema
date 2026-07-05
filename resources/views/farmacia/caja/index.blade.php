<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Caja — Farmacia</h1>
            <p class="text-sm text-gray-500">Cobros por despacho de medicamentos</p>
        </div>
    </x-slot>

    <div class="grid lg:grid-cols-3 gap-4 mb-6">
        <div class="lg:col-span-2">

            {{-- Ventas pendientes de cobro --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h2 class="font-bold text-gray-800">Pendientes de cobro</h2>
                </div>

                @if ($ventasPendientes->isEmpty())
                    <div class="p-8 text-center text-gray-400">
                        <x-heroicon-o-banknotes class="w-10 h-10 mx-auto mb-2" />
                        <p class="text-sm">No hay cobros pendientes.</p>
                    </div>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach ($ventasPendientes as $venta)
                            @php $pago = $venta->pagos->first(); @endphp
                            <div class="p-5" x-data="{ abierto: false }">
                                <div class="flex items-center justify-between flex-wrap gap-3">
                                    <div>
                                        <p class="font-bold text-gray-800">{{ $venta->paciente?->nombre_completo }}</p>
                                        <p class="text-xs text-gray-500">
                                            Venta #{{ $venta->id }} ·
                                            {{ $venta->fecha_venta->format('d/m/Y') }} ·
                                            {{ $venta->detalles->count() ?? 0 }} medicamento(s)
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <p class="text-xl font-bold text-gray-900">
                                            Bs. {{ number_format($pago->monto, 2) }}
                                        </p>
                                        <button @click="abierto = !abierto"
                                                class="px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                                            Cobrar
                                        </button>
                                    </div>
                                </div>

                                {{-- Formulario de cobro --}}
                                <div x-show="abierto" x-cloak class="mt-4 border-t border-gray-100 pt-4">
                                    <form method="POST" action="{{ route('farmacia.caja.confirmar-pago', $pago) }}"
                                          class="space-y-3">
                                        @csrf @method('PATCH')

                                        <div class="grid sm:grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-xs font-medium text-gray-500 mb-1">Método de pago</label>
                                                <select name="metodo" required
                                                        class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                                                    <option value="efectivo">Efectivo</option>
                                                    <option value="qr">Pago QR</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-500 mb-1">Referencia (opcional)</label>
                                                <input type="text" name="referencia" placeholder="N° de transacción..."
                                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                                            </div>
                                        </div>

                                        <div class="flex gap-2">
                                            <button type="submit"
                                                    class="px-4 py-2 rounded-lg bg-clinic-green text-white text-sm font-medium hover:bg-green-600 transition">
                                                Confirmar cobro Bs. {{ number_format($pago->monto, 2) }}
                                            </button>
                                            <button type="button" @click="abierto = false"
                                                    class="px-4 py-2 rounded-lg bg-gray-100 text-gray-600 text-sm hover:bg-gray-200 transition">
                                                Cancelar
                                            </button>
                                            <form method="POST" action="{{ route('farmacia.caja.rechazar-pago', $pago) }}">
                                                @csrf @method('PATCH')
                                                <button type="submit"
                                                        class="px-4 py-2 rounded-lg bg-red-50 text-red-500 text-sm hover:bg-red-100 transition">
                                                    Rechazar
                                                </button>
                                            </form>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Panel derecho: resumen del día --}}
        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-bold text-gray-800 mb-3">Resumen del día</h2>
                <div class="text-center py-4">
                    <p class="text-3xl font-bold text-clinic-green">Bs. {{ number_format($totalHoy, 2) }}</p>
                    <p class="text-sm text-gray-400 mt-1">{{ $pagosHoy->count() }} cobro(s) realizados</p>
                </div>
            </div>

            {{-- Historial del día --}}
            @if ($pagosHoy->isNotEmpty())
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100">
                        <h2 class="font-bold text-gray-800 text-sm">Cobros de hoy</h2>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach ($pagosHoy as $pago)
                            <div class="px-4 py-3 flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $pago->pagable?->paciente?->nombre_completo ?? 'Paciente' }}
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        {{ $pago->metodo_label }} ·
                                        {{ $pago->confirmado_en?->format('H:i') }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-gray-800 text-sm">
                                        Bs. {{ number_format($pago->monto, 2) }}
                                    </span>
                                    <a href="{{ route('farmacia.caja.recibo', $pago) }}"
                                       target="_blank"
                                       class="text-clinic-blue hover:text-blue-700"
                                       title="Imprimir recibo">
                                        <x-heroicon-o-printer class="w-4 h-4" />
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>