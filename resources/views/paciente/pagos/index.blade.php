<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold text-gray-800">Mis Pagos</h1>
        <p class="text-sm text-gray-500">Estado de tus pagos de consultas y medicamentos</p>
    </x-slot>

    {{-- QR de pago (si hay pendientes) --}}
    @if ($hayPendientes)
        <div class="bg-white rounded-2xl border border-amber-200 shadow-sm p-5 mb-4" x-data="{ verQr: false, modalQr: false }">

            {{-- Modal QR grande --}}
            <div x-show="modalQr" x-cloak @click="modalQr = false"
                class="fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4">
                <div @click.stop class="bg-white rounded-2xl p-6 max-w-xs w-full text-center shadow-2xl">
                    <p class="font-bold text-gray-800 mb-4 text-lg">Escanea para pagar</p>
                    @if ($qrImagen)
                        <img src="{{ asset('storage/' . $qrImagen) }}" alt="QR de pago"
                            class="w-full rounded-xl mb-4 border border-gray-100" />
                    @endif
                    <div class="text-sm space-y-1 text-gray-600 mb-4 text-left bg-gray-50 rounded-xl p-3">
                        <p><span class="font-medium">Banco:</span> {{ $qrDatos['banco'] }}</p>
                        <p><span class="font-medium">Titular:</span> {{ $qrDatos['titular'] }}</p>
                        <p><span class="font-medium">Cuenta:</span> {{ $qrDatos['cuenta'] }}</p>
                    </div>
                    <button @click="modalQr = false"
                        class="w-full py-2.5 rounded-xl bg-gray-100 text-gray-700 text-sm font-medium hover:bg-gray-200 transition">
                        Cerrar
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between flex-wrap gap-3">
                <div>
                    <p class="font-bold text-gray-800 flex items-center gap-2">
                        <x-heroicon-o-exclamation-circle class="w-5 h-5 text-amber-500" />
                        Tienes pagos pendientes
                    </p>
                    <p class="text-xs text-gray-500 mt-1">Puedes pagar en ventanilla o por transferencia QR.</p>
                </div>
                <button @click="verQr = !verQr"
                    class="px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition flex items-center gap-2">
                    <x-heroicon-o-qr-code class="w-4 h-4" />
                    Ver QR de pago
                </button>
            </div>

            <div x-show="verQr" x-cloak class="mt-4 pt-4 border-t border-gray-100">
                <div class="flex gap-4 items-start flex-wrap">
                    @if ($qrImagen)
                        <button type="button" @click="modalQr = true" class="flex-shrink-0 relative group">
                            <img src="{{ asset('storage/' . $qrImagen) }}" alt="QR de pago"
                                class="w-32 h-32 rounded-xl border border-gray-100 shadow-sm" />
                            <div
                                class="absolute inset-0 bg-black/30 rounded-xl flex items-center justify-center opacity-0 group-hover:opacity-100 sm:group-hover:opacity-100 transition">
                                <x-heroicon-o-magnifying-glass-plus class="w-8 h-8 text-white" />
                            </div>
                            <p class="text-xs text-clinic-blue mt-1 text-center">Toca para ampliar</p>
                        </button>
                    @else
                        <div
                            class="w-32 h-32 rounded-xl border-2 border-dashed border-gray-200 flex items-center justify-center">
                            <x-heroicon-o-qr-code class="w-10 h-10 text-gray-300" />
                        </div>
                    @endif
                    <div class="text-sm space-y-1 text-gray-600 flex-1">
                        <p class="font-bold text-gray-800 mb-2">Datos para transferencia</p>
                        <p><span class="text-gray-400">Banco:</span> {{ $qrDatos['banco'] }}</p>
                        <p><span class="text-gray-400">Titular:</span> {{ $qrDatos['titular'] }}</p>
                        <p><span class="text-gray-400">N° Cuenta:</span> {{ $qrDatos['cuenta'] }}</p>
                        <p class="text-xs text-gray-400 mt-2">
                            Después de pagar, sube tu comprobante en el pago correspondiente.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Pagos de consultas --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-4">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-800">Consultas médicas</h2>
        </div>
        @if ($pagosCitas->isEmpty())
            <div class="p-6 text-center text-gray-400 text-sm">No hay pagos de consultas registrados.</div>
        @else
            <div class="divide-y divide-gray-100">
                @foreach ($pagosCitas as $pago)
                    <div class="p-4" x-data="{ subiendo: false }">
                        <div class="flex items-center justify-between flex-wrap gap-3">
                            <div>
                                <p class="font-medium text-gray-800">
                                    {{ $pago->pagable?->especialidad?->nombre ?? '—' }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    {{ $pago->pagable?->fecha?->format('d/m/Y') }} ·
                                    {{ $pago->pagable?->medico?->nombre_completo }}
                                </p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span
                                    class="inline-flex px-2 py-1 rounded-full text-xs font-medium
                                    {{ $pago->estado === 'pagado'
                                        ? 'bg-green-50 text-clinic-green'
                                        : ($pago->estado === 'rechazado'
                                            ? 'bg-red-50 text-red-500'
                                            : 'bg-amber-50 text-amber-600') }}">
                                    {{ $pago->estado_label }}
                                </span>
                                <span class="font-bold text-gray-800">
                                    Bs. {{ number_format($pago->monto, 2) }}
                                </span>
                                @if ($pago->estado === 'pendiente' && !$pago->comprobante)
                                    <button @click="subiendo = !subiendo"
                                        class="text-xs text-clinic-blue hover:underline">
                                        Subir comprobante
                                    </button>
                                @elseif ($pago->comprobante)
                                    <a href="{{ asset('storage/' . $pago->comprobante) }}" target="_blank"
                                        class="text-xs text-clinic-green hover:underline flex items-center gap-1">
                                        <x-heroicon-o-photo class="w-3 h-3" />
                                        Ver comprobante
                                    </a>
                                @endif
                            </div>
                        </div>

                        {{-- Formulario subir comprobante --}}
                        <div x-show="subiendo" x-cloak class="mt-3 border-t border-gray-100 pt-3">
                            <form method="POST" action="{{ route('paciente.pagos.subir-comprobante', $pago) }}"
                                enctype="multipart/form-data" class="flex items-center gap-3 flex-wrap">
                                @csrf
                                <input type="file" name="comprobante" accept="image/*" required
                                    class="text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-clinic-blue hover:file:bg-blue-100" />
                                <button type="submit"
                                    class="px-3 py-1.5 rounded-lg bg-clinic-blue text-white text-xs font-medium hover:bg-blue-600 transition">
                                    Subir
                                </button>
                                <button type="button" @click="subiendo = false"
                                    class="text-xs text-gray-400 hover:text-gray-600">Cancelar</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Pagos de medicamentos --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-800">Medicamentos</h2>
        </div>
        @if ($pagosMedicamentos->isEmpty())
            <div class="p-6 text-center text-gray-400 text-sm">No hay pagos de medicamentos registrados.</div>
        @else
            <div class="divide-y divide-gray-100">
                @foreach ($pagosMedicamentos as $pago)
                    <div class="p-4" x-data="{ subiendo: false }">
                        <div class="flex items-center justify-between flex-wrap gap-3">
                            <div>
                                <p class="font-medium text-gray-800">Despacho de medicamentos</p>
                                <p class="text-xs text-gray-400">
                                    {{ $pago->pagable?->fecha_venta?->format('d/m/Y') }}
                                    · {{ $pago->pagable?->detalles?->count() ?? 0 }} ítem(s)
                                </p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span
                                    class="inline-flex px-2 py-1 rounded-full text-xs font-medium
                                    {{ $pago->estado === 'pagado'
                                        ? 'bg-green-50 text-clinic-green'
                                        : ($pago->estado === 'rechazado'
                                            ? 'bg-red-50 text-red-500'
                                            : 'bg-amber-50 text-amber-600') }}">
                                    {{ $pago->estado_label }}
                                </span>
                                <span class="font-bold text-gray-800">
                                    Bs. {{ number_format($pago->monto, 2) }}
                                </span>
                                @if ($pago->estado === 'pendiente' && !$pago->comprobante)
                                    <button @click="subiendo = !subiendo"
                                        class="text-xs text-clinic-blue hover:underline">
                                        Subir comprobante
                                    </button>
                                @elseif ($pago->comprobante)
                                    <a href="{{ asset('storage/' . $pago->comprobante) }}" target="_blank"
                                        class="text-xs text-clinic-green hover:underline flex items-center gap-1">
                                        <x-heroicon-o-photo class="w-3 h-3" />
                                        Ver comprobante
                                    </a>
                                @endif
                            </div>
                        </div>

                        {{-- Formulario subir comprobante --}}
                        <div x-show="subiendo" x-cloak class="mt-3 border-t border-gray-100 pt-3">
                            <form method="POST" action="{{ route('paciente.pagos.subir-comprobante', $pago) }}"
                                enctype="multipart/form-data" class="flex items-center gap-3 flex-wrap">
                                @csrf
                                <input type="file" name="comprobante" accept="image/*" required
                                    class="text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-clinic-blue hover:file:bg-blue-100" />
                                <button type="submit"
                                    class="px-3 py-1.5 rounded-lg bg-clinic-blue text-white text-xs font-medium hover:bg-blue-600 transition">
                                    Subir
                                </button>
                                <button type="button" @click="subiendo = false"
                                    class="text-xs text-gray-400 hover:text-gray-600">Cancelar</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
