<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Caja — Recepción</h1>
            <p class="text-sm text-gray-500">Cobro de consultas médicas</p>
        </div>
    </x-slot>

    {{-- Pestañas --}}
    <div class="flex gap-2 mb-4 border-b border-gray-200">
        <a href="{{ route('recepcion.caja.index', ['tab' => 'pendientes']) }}"
            class="px-4 py-2 text-sm font-medium border-b-2 -mb-px transition
                {{ $tab === 'pendientes' ? 'border-clinic-blue text-clinic-blue' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
            Por cobrar
            <span class="ml-1 text-xs bg-amber-100 text-amber-600 font-medium px-1.5 py-0.5 rounded-full">
                {{ $citasPendientes->count() }}
            </span>
        </a>
        <a href="{{ route('recepcion.caja.index', ['tab' => 'historial']) }}"
            class="px-4 py-2 text-sm font-medium border-b-2 -mb-px transition
                {{ $tab === 'historial' ? 'border-clinic-blue text-clinic-blue' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
            Historial de cobros
        </a>
    </div>

    <div class="grid lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 space-y-4">

            @if ($tab === 'pendientes')
                {{-- Filtro por fecha --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
                    <form method="GET" action="{{ route('recepcion.caja.index') }}" class="flex flex-wrap items-end gap-3">
                        <input type="hidden" name="tab" value="pendientes" />
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Desde</label>
                            <input type="date" name="desde_pendientes" value="{{ $desdePendientes }}"
                                class="rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Hasta</label>
                            <input type="date" name="hasta_pendientes" value="{{ $hastaPendientes }}"
                                class="rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                        </div>
                        <button type="submit"
                            class="px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                            Filtrar
                        </button>
                        @if ($desdePendientes || $hastaPendientes)
                            <a href="{{ route('recepcion.caja.index', ['tab' => 'pendientes']) }}"
                                class="px-4 py-2 rounded-lg bg-gray-100 text-gray-600 text-sm hover:bg-gray-200 transition">
                                Limpiar
                            </a>
                        @endif
                    </form>
                </div>

                {{-- Citas pendientes de cobro --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h2 class="font-bold text-gray-800">Consultas pendientes de cobro</h2>
                        <span class="text-xs bg-amber-100 text-amber-600 font-medium px-2 py-1 rounded-full">
                            {{ $citasPendientes->count() }} pendiente(s)
                        </span>
                    </div>

                    @if ($citasPendientes->isEmpty())
                        <div class="p-8 text-center text-gray-400">
                            <x-heroicon-o-banknotes class="w-10 h-10 mx-auto mb-2" />
                            <p class="text-sm">No hay consultas pendientes de cobro.</p>
                        </div>
                    @else
                        <div class="divide-y divide-gray-100">
                            @foreach ($citasPendientes as $cita)
                                @php
                                    $pagoPendiente = $cita->pagos
                                        ->whereIn('estado', ['pendiente', 'rechazado'])
                                        ->sortByDesc('created_at')
                                        ->first();
                                    $tieneComprobante = $pagoPendiente?->comprobante;
                                    $pagoRechazado = $pagoPendiente?->estado === 'rechazado';
                                @endphp
                                <div class="p-5" x-data="{ abierto: false, metodo: 'efectivo' }">
                                    <div class="flex items-start justify-between flex-wrap gap-3">
                                        <div>
                                            <p class="font-bold text-gray-800">{{ $cita->paciente->nombre_completo }}
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                {{ $cita->especialidad->nombre }} ·
                                                {{ $cita->medico->nombre_completo }} ·
                                                {{ $cita->fecha->format('d/m/Y') }}
                                            </p>
                                            @if ($pagoPendiente && $tieneComprobante)
                                                <span
                                                    class="inline-flex items-center gap-1 mt-1 text-xs font-medium text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">
                                                    <x-heroicon-o-photo class="w-3 h-3" />
                                                    Comprobante enviado — pendiente de verificación
                                                </span>
                                            @elseif ($pagoRechazado)
                                                <span
                                                    class="inline-flex items-center gap-1 mt-1 text-xs font-medium text-red-600 bg-red-50 px-2 py-0.5 rounded-full">
                                                    <x-heroicon-o-x-circle class="w-3 h-3" />
                                                    Comprobante rechazado — paciente debe reintentar
                                                </span>
                                            @elseif ($pagoPendiente && $tieneComprobante)
                                                <span
                                                    class="inline-flex items-center gap-1 mt-1 text-xs font-medium text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full">
                                                    Pago pendiente
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-1 mt-1 text-xs font-medium text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">
                                                    Sin pago registrado
                                                </span>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <p class="text-xl font-bold text-gray-900">
                                                Bs. {{ number_format($cita->especialidad->precio_base, 2) }}
                                            </p>
                                            @if ($tieneComprobante)
                                                <a href="{{ asset('storage/' . $pagoPendiente->comprobante) }}"
                                                    target="_blank"
                                                    class="px-3 py-2 rounded-lg bg-amber-50 text-amber-600 text-xs font-medium hover:bg-amber-100 transition flex items-center gap-1">
                                                    <x-heroicon-o-photo class="w-4 h-4" />
                                                    Ver comprobante
                                                </a>
                                            @endif
                                            <button @click="abierto = !abierto"
                                                class="px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                                                {{ $tieneComprobante ? 'Confirmar / Rechazar' : 'Cobrar' }}
                                            </button>
                                        </div>
                                    </div>

                                    @if ($tieneComprobante)
                                        <div class="mt-3 p-3 bg-amber-50 border border-amber-100 rounded-xl">
                                            <p class="text-xs font-bold text-amber-700 mb-2 flex items-center gap-1">
                                                <x-heroicon-o-exclamation-circle class="w-4 h-4" />
                                                El paciente subió un comprobante de transferencia QR
                                            </p>
                                            @php
                                                $ext = pathinfo($pagoPendiente->comprobante, PATHINFO_EXTENSION);
                                            @endphp
                                            @if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'webp']))
                                                <a href="{{ asset('storage/' . $pagoPendiente->comprobante) }}"
                                                    target="_blank">
                                                    <img src="{{ asset('storage/' . $pagoPendiente->comprobante) }}"
                                                        alt="Comprobante de pago"
                                                        class="max-h-40 rounded-lg border border-amber-200 hover:opacity-90 transition cursor-zoom-in" />
                                                </a>
                                            @else
                                                <a href="{{ asset('storage/' . $pagoPendiente->comprobante) }}"
                                                    target="_blank"
                                                    class="flex items-center gap-2 text-sm text-clinic-blue hover:underline">
                                                    <x-heroicon-o-document class="w-4 h-4" />
                                                    Ver comprobante PDF
                                                </a>
                                            @endif
                                            <p class="text-xs text-gray-500 mt-2">
                                                Referencia: {{ $pagoPendiente->referencia ?? 'No especificada' }}
                                            </p>
                                        </div>
                                    @endif

                                    <div x-show="abierto" x-cloak class="mt-4 border-t border-gray-100 pt-4 space-y-3">
                                        @if ($tieneComprobante)
                                            <p class="text-sm text-gray-600">
                                                Verifica el comprobante y confirma o rechaza el pago:
                                            </p>
                                            <div class="flex gap-2 flex-wrap">
                                                <form method="POST"
                                                    action="{{ route('recepcion.caja.confirmar-pago', $pagoPendiente) }}">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="metodo" value="qr" />
                                                    <input type="hidden" name="referencia"
                                                        value="{{ $pagoPendiente->referencia }}" />
                                                    <button type="submit"
                                                        class="px-4 py-2 rounded-lg bg-clinic-green text-white text-sm font-medium hover:bg-green-600 transition">
                                                        ✓ Confirmar pago QR — Bs.
                                                        {{ number_format($pagoPendiente->monto, 2) }}
                                                    </button>
                                                </form>
                                                <form method="POST"
                                                    action="{{ route('recepcion.caja.rechazar-pago', $pagoPendiente) }}"
                                                    onsubmit="return confirm('¿Rechazar este comprobante? El paciente deberá subir uno nuevo o pagar en ventanilla.')">
                                                    @csrf @method('PATCH')
                                                    <button type="submit"
                                                        class="px-4 py-2 rounded-lg bg-red-50 text-red-500 text-sm font-medium hover:bg-red-100 transition">
                                                        ✗ Rechazar comprobante
                                                    </button>
                                                </form>
                                                <button type="button" @click="abierto = false"
                                                    class="px-4 py-2 rounded-lg bg-gray-100 text-gray-600 text-sm hover:bg-gray-200 transition">
                                                    Cancelar
                                                </button>
                                            </div>
                                        @else
                                            <div class="flex gap-3">
                                                <button type="button" @click="metodo = 'efectivo'"
                                                    :class="metodo === 'efectivo' ? 'bg-clinic-blue text-white' :
                                                        'bg-gray-100 text-gray-600'"
                                                    class="flex-1 py-2 rounded-lg text-sm font-medium transition flex items-center justify-center gap-2">
                                                    <x-heroicon-o-banknotes class="w-4 h-4" />
                                                    Efectivo
                                                </button>
                                                <button type="button" @click="metodo = 'qr'"
                                                    :class="metodo === 'qr' ? 'bg-clinic-blue text-white' :
                                                        'bg-gray-100 text-gray-600'"
                                                    class="flex-1 py-2 rounded-lg text-sm font-medium transition flex items-center justify-center gap-2">
                                                    <x-heroicon-o-qr-code class="w-4 h-4" />
                                                    QR
                                                </button>
                                            </div>

                                            <div x-show="metodo === 'qr'" x-cloak
                                                class="bg-blue-50 border border-blue-100 rounded-xl p-4">
                                                <p class="text-xs font-bold text-clinic-blue mb-3">Datos para pago QR
                                                </p>
                                                <div class="flex gap-4 items-start flex-wrap">
                                                    @if ($qrImagen)
                                                        <img src="{{ asset('storage/' . $qrImagen) }}" alt="QR de pago"
                                                            class="w-24 h-24 rounded-lg border border-blue-100" />
                                                    @else
                                                        <div
                                                            class="w-24 h-24 rounded-lg border-2 border-dashed border-blue-200 flex items-center justify-center">
                                                            <x-heroicon-o-qr-code class="w-8 h-8 text-blue-300" />
                                                        </div>
                                                    @endif
                                                    <div class="text-xs space-y-1 text-gray-600">
                                                        <p><span class="font-medium">Banco:</span>
                                                            {{ $qrDatos['banco'] }}</p>
                                                        <p><span class="font-medium">Titular:</span>
                                                            {{ $qrDatos['titular'] }}</p>
                                                        <p><span class="font-medium">Cuenta:</span>
                                                            {{ $qrDatos['cuenta'] }}</p>
                                                        <p class="text-lg font-bold text-clinic-blue mt-2">
                                                            Bs.
                                                            {{ number_format($cita->especialidad->precio_base, 2) }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>

                                            <form method="POST"
                                                action="{{ $pagoPendiente
                                                    ? route('recepcion.caja.confirmar-pago', $pagoPendiente)
                                                    : route('recepcion.caja.cobrar-cita', $cita) }}"
                                                enctype="multipart/form-data" class="space-y-3">
                                                @csrf
                                                @if ($pagoPendiente)
                                                    @method('PATCH')
                                                @endif
                                                <input type="hidden" name="metodo" :value="metodo" />

                                                <div x-show="metodo === 'qr'" x-cloak class="grid sm:grid-cols-2 gap-3">
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-500 mb-1">N°
                                                            de referencia</label>
                                                        <input type="text" name="referencia"
                                                            class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                                                    </div>
                                                    <div>
                                                        <label
                                                            class="block text-xs font-medium text-gray-500 mb-1">Subir
                                                            comprobante</label>
                                                        <input type="file" name="comprobante"
                                                            accept="image/*,.pdf"
                                                            class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-clinic-blue" />
                                                    </div>
                                                </div>

                                                <div class="flex gap-2">
                                                    <button type="submit"
                                                        class="px-4 py-2 rounded-lg bg-clinic-green text-white text-sm font-medium hover:bg-green-600 transition">
                                                        Confirmar cobro Bs.
                                                        {{ number_format($cita->especialidad->precio_base, 2) }}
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
            @else
                {{-- TAB: Historial de cobros --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
                    <form method="GET" action="{{ route('recepcion.caja.index') }}" class="flex flex-wrap items-end gap-3">
                        <input type="hidden" name="tab" value="historial" />
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Desde</label>
                            <input type="date" name="desde" value="{{ $desde }}"
                                class="rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Hasta</label>
                            <input type="date" name="hasta" value="{{ $hasta }}"
                                class="rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Método</label>
                            <select name="metodo"
                                class="rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                                <option value="">Todos</option>
                                <option value="efectivo" @selected($metodo === 'efectivo')>Efectivo</option>
                                <option value="qr" @selected($metodo === 'qr')>QR</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Estado</label>
                            <select name="estado_pago"
                                class="rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                                <option value="">Todos</option>
                                <option value="pagado" @selected($estadoFiltro === 'pagado')>Pagado</option>
                                <option value="pendiente" @selected($estadoFiltro === 'pendiente')>Pendiente</option>
                                <option value="rechazado" @selected($estadoFiltro === 'rechazado')>Rechazado</option>
                            </select>
                        </div>
                        <button type="submit"
                            class="px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                            Filtrar
                        </button>
                        <a href="{{ route('recepcion.caja.index', ['tab' => 'historial']) }}"
                            class="px-4 py-2 rounded-lg bg-gray-100 text-gray-600 text-sm hover:bg-gray-200 transition">
                            Limpiar
                        </a>
                    </form>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h2 class="font-bold text-gray-800">Historial de cobros</h2>
                        <span class="text-sm font-bold text-clinic-green">
                            Total: Bs. {{ number_format($totalFiltrado, 2) }}
                        </span>
                    </div>

                    @if ($historial->isEmpty())
                        <div class="p-8 text-center text-gray-400">
                            <x-heroicon-o-document-magnifying-glass class="w-10 h-10 mx-auto mb-2" />
                            <p class="text-sm">No hay cobros para el filtro seleccionado.</p>
                        </div>
                    @else
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 text-gray-500 text-left">
                                <tr>
                                    <th class="px-4 py-3 font-medium">Paciente</th>
                                    <th class="px-4 py-3 font-medium">Especialidad</th>
                                    <th class="px-4 py-3 font-medium">Fecha</th>
                                    <th class="px-4 py-3 font-medium">Método</th>
                                    <th class="px-4 py-3 font-medium">Estado</th>
                                    <th class="px-4 py-3 font-medium text-right">Monto</th>
                                    <th class="px-4 py-3 font-medium text-right">Recibo</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($historial as $pago)
                                    <tr>
                                        <td class="px-4 py-3 font-medium text-gray-800">
                                            {{ $pago->pagable?->paciente?->nombre_completo ?? '—' }}
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">
                                            {{ $pago->pagable?->especialidad?->nombre ?? '—' }}
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">
                                            {{ $pago->confirmado_en?->format('d/m/Y H:i') ?? '—' }}
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">{{ $pago->metodo_label }}</td>
                                        <td class="px-4 py-3">
                                            <span
                                                class="text-xs font-medium px-2 py-0.5 rounded-full
                                                    {{ match($pago->estado) {
                                                        'pagado' => 'bg-green-50 text-clinic-green',
                                                        'rechazado' => 'bg-red-50 text-red-500',
                                                        default => 'bg-amber-50 text-amber-600',
                                                    } }}">
                                                {{ ucfirst($pago->estado) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-bold text-gray-800">
                                            Bs. {{ number_format($pago->monto, 2) }}
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            @if ($pago->estado === 'pagado')
                                                <a href="{{ route('recepcion.caja.recibo', $pago) }}" target="_blank"
                                                    class="text-clinic-blue hover:text-blue-700" title="Imprimir recibo">
                                                    <x-heroicon-o-printer class="w-4 h-4 inline" />
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="px-4 py-3 border-t border-gray-100">
                            {{ $historial->links() }}
                        </div>
                    @endif
                </div>
            @endif
        </div>

        {{-- Panel derecho: siempre visible en ambos tabs --}}
        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-bold text-gray-800 mb-3">Resumen del día</h2>
                <div class="text-center py-4">
                    <p class="text-3xl font-bold text-clinic-green">
                        Bs. {{ number_format($totalHoy, 2) }}
                    </p>
                    <p class="text-sm text-gray-400 mt-1">{{ $pagosHoy->count() }} cobro(s) realizados</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>