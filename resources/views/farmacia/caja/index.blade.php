<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Caja — Farmacia</h1>
            <p class="text-sm text-gray-500">Cobros por despacho de medicamentos</p>
        </div>
    </x-slot>

    <div class="grid lg:grid-cols-3 gap-4 mb-6">
        <div class="lg:col-span-2 space-y-3">

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="font-bold text-gray-800">Pendientes de cobro</h2>
                    <span class="text-xs bg-amber-100 text-amber-600 font-medium px-2 py-1 rounded-full">
                        {{ $ventasPendientes->count() }} pendiente(s)
                    </span>
                </div>

                @if ($ventasPendientes->isEmpty())
                    <div class="p-8 text-center text-gray-400">
                        <x-heroicon-o-banknotes class="w-10 h-10 mx-auto mb-2" />
                        <p class="text-sm">No hay cobros pendientes.</p>
                    </div>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach ($ventasPendientes as $venta)
                            @php
                                $pago = $venta->pagos->first();
                                $tieneComprobante = $pago?->comprobante;
                                $pagoRechazado = $pago?->estado === 'rechazado';
                            @endphp
                            <div class="p-5" x-data="{ abierto: false, metodo: 'efectivo' }">

                                <div class="flex items-start justify-between flex-wrap gap-3">
                                    <div>
                                        <p class="font-bold text-gray-800">
                                            {{ $venta->paciente?->nombre_completo ?? 'Paciente' }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Venta #{{ $venta->id }} ·
                                            {{ $venta->fecha_venta->format('d/m/Y') }} ·
                                            {{ $venta->receta?->detalles->count() ?? 0 }} ítem(s)
                                        </p>

                                        {{-- Badges de estado --}}
                                        @if ($pagoRechazado)
                                            <span class="inline-flex items-center gap-1 mt-1 text-xs font-medium text-red-600 bg-red-50 px-2 py-0.5 rounded-full">
                                                <x-heroicon-o-x-circle class="w-3 h-3" />
                                                Comprobante rechazado
                                            </span>
                                        @elseif ($tieneComprobante)
                                            <span class="inline-flex items-center gap-1 mt-1 text-xs font-medium text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">
                                                <x-heroicon-o-photo class="w-3 h-3" />
                                                Comprobante pendiente de verificación
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 mt-1 text-xs font-medium text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full">
                                                Sin comprobante
                                            </span>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-2 flex-wrap">
                                        <p class="text-xl font-bold text-gray-900">
                                            Bs. {{ number_format($pago?->monto ?? $venta->total, 2) }}
                                        </p>
                                        @if ($tieneComprobante)
                                            <a href="{{ asset('storage/'.$pago->comprobante) }}"
                                               target="_blank"
                                               class="px-3 py-2 rounded-lg bg-amber-50 text-amber-600 text-xs font-medium hover:bg-amber-100 transition flex items-center gap-1">
                                                <x-heroicon-o-photo class="w-4 h-4" />
                                                Ver comprobante
                                            </a>
                                        @endif
                                        <button @click="abierto = !abierto"
                                                class="px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                                            {{ $tieneComprobante && !$pagoRechazado ? 'Verificar' : 'Cobrar' }}
                                        </button>
                                    </div>
                                </div>

                                {{-- Medicamentos de la venta --}}
                                @if ($venta->receta?->detalles->isNotEmpty())
                                    <div class="mt-2 flex flex-wrap gap-1">
                                        @foreach ($venta->receta->detalles as $detalle)
                                            <span class="text-xs bg-gray-50 text-gray-600 px-2 py-0.5 rounded-lg border border-gray-100">
                                                {{ $detalle->medicamento->nombre }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                {{-- Vista previa del comprobante --}}
                                @if ($tieneComprobante)
                                    <div class="mt-3 p-3 bg-amber-50 border border-amber-100 rounded-xl">
                                        <p class="text-xs font-bold text-amber-700 mb-2">
                                            Comprobante enviado por el paciente
                                        </p>
                                        @php $ext = pathinfo($pago->comprobante, PATHINFO_EXTENSION); @endphp
                                        @if (in_array(strtolower($ext), ['jpg','jpeg','png','webp']))
                                            <a href="{{ asset('storage/'.$pago->comprobante) }}" target="_blank">
                                                <img src="{{ asset('storage/'.$pago->comprobante) }}"
                                                     alt="Comprobante"
                                                     class="max-h-48 rounded-lg border border-amber-200 hover:opacity-90 transition cursor-zoom-in" />
                                            </a>
                                        @else
                                            <a href="{{ asset('storage/'.$pago->comprobante) }}"
                                               target="_blank"
                                               class="flex items-center gap-2 text-sm text-clinic-blue hover:underline">
                                                <x-heroicon-o-document class="w-4 h-4" />
                                                Ver comprobante PDF
                                            </a>
                                        @endif
                                        @if ($pago->referencia)
                                            <p class="text-xs text-gray-500 mt-2">Referencia: {{ $pago->referencia }}</p>
                                        @endif
                                    </div>
                                @endif

                                {{-- Formulario --}}
                                <div x-show="abierto" x-cloak class="mt-4 border-t border-gray-100 pt-4">

                                    @if ($tieneComprobante && !$pagoRechazado)
                                        {{-- Confirmar o rechazar comprobante --}}
                                        <p class="text-sm text-gray-600 mb-3">
                                            Verifica el comprobante y confirma o rechaza el pago:
                                        </p>
                                        <div class="flex gap-2 flex-wrap">
                                            <form method="POST" action="{{ route('farmacia.caja.confirmar-pago', $pago) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="metodo" value="qr" />
                                                <input type="hidden" name="referencia" value="{{ $pago->referencia }}" />
                                                <button type="submit"
                                                        class="px-4 py-2 rounded-lg bg-clinic-green text-white text-sm font-medium hover:bg-green-600 transition">
                                                    ✓ Confirmar pago Bs. {{ number_format($pago->monto, 2) }}
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('farmacia.caja.rechazar-pago', $pago) }}"
                                                  onsubmit="return confirm('¿Rechazar este comprobante?')">
                                                @csrf @method('PATCH')
                                                <button type="submit"
                                                        class="px-4 py-2 rounded-lg bg-red-50 text-red-500 text-sm font-medium hover:bg-red-100 transition">
                                                    ✗ Rechazar
                                                </button>
                                            </form>
                                            <button @click="abierto = false"
                                                    class="px-4 py-2 rounded-lg bg-gray-100 text-gray-500 text-sm hover:bg-gray-200 transition">
                                                Cancelar
                                            </button>
                                        </div>
                                    @else
                                        {{-- Cobro normal --}}
                                        <div class="flex gap-3 mb-3">
                                            <button type="button" @click="metodo = 'efectivo'"
                                                    :class="metodo === 'efectivo' ? 'bg-clinic-blue text-white' : 'bg-gray-100 text-gray-600'"
                                                    class="flex-1 py-2 rounded-lg text-sm font-medium transition flex items-center justify-center gap-2">
                                                <x-heroicon-o-banknotes class="w-4 h-4" />
                                                Efectivo
                                            </button>
                                            <button type="button" @click="metodo = 'qr'"
                                                    :class="metodo === 'qr' ? 'bg-clinic-blue text-white' : 'bg-gray-100 text-gray-600'"
                                                    class="flex-1 py-2 rounded-lg text-sm font-medium transition flex items-center justify-center gap-2">
                                                <x-heroicon-o-qr-code class="w-4 h-4" />
                                                QR
                                            </button>
                                        </div>

                                        <form method="POST"
                                              action="{{ $pago ? route('farmacia.caja.confirmar-pago', $pago) : '#' }}"
                                              enctype="multipart/form-data"
                                              class="space-y-3">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="metodo" :value="metodo" />

                                            <div x-show="metodo === 'qr'" x-cloak class="grid sm:grid-cols-2 gap-3">
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-500 mb-1">Referencia</label>
                                                    <input type="text" name="referencia"
                                                           class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-500 mb-1">Comprobante</label>
                                                    <input type="file" name="comprobante" accept="image/*,.pdf"
                                                           class="w-full text-sm text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:bg-blue-50 file:text-clinic-blue" />
                                                </div>
                                            </div>

                                            <div class="flex gap-2">
                                                <button type="submit"
                                                        class="px-4 py-2 rounded-lg bg-clinic-green text-white text-sm font-medium hover:bg-green-600 transition">
                                                    Confirmar cobro
                                                </button>
                                                <button type="button" @click="abierto = false"
                                                        class="px-4 py-2 rounded-lg bg-gray-100 text-gray-600 text-sm hover:bg-gray-200 transition">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Panel derecho --}}
        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-bold text-gray-800 mb-3">Resumen del día</h2>
                <div class="text-center py-4">
                    <p class="text-3xl font-bold text-clinic-green">Bs. {{ number_format($totalHoy, 2) }}</p>
                    <p class="text-sm text-gray-400 mt-1">{{ $pagosHoy->count() }} cobro(s) realizados</p>
                </div>
            </div>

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
                                        {{ $pago->pagable?->paciente?->nombre_completo ?? '—' }}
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