<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold text-gray-800">Hola, {{ $paciente->nombres }} 👋</h1>
        <p class="text-sm text-gray-500">Bienvenido a tu panel</p>
    </x-slot>

    <div class="grid sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center mb-3">
                <x-heroicon-o-calendar class="w-5 h-5 text-clinic-blue" />
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['proximas_citas'] }}</p>
            <p class="text-sm text-gray-500">Próximas citas</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center mb-3">
                <x-heroicon-o-document-text class="w-5 h-5 text-clinic-green" />
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['citas_totales'] }}</p>
            <p class="text-sm text-gray-500">Citas totales</p>
        </div>
    </div>
    @if ($paciente->tieneCreditoVigente())
        <div class="bg-green-50 border border-green-200 rounded-2xl p-4 mb-4 flex items-center gap-3">
            <x-heroicon-o-gift class="w-6 h-6 text-clinic-green flex-shrink-0" />
            <div>
                <p class="font-bold text-clinic-green">
                    Tienes Bs. {{ number_format($paciente->credito_vigente, 2) }} de crédito disponible
                </p>
                <p class="text-xs text-gray-500">
                    Válido hasta {{ $paciente->credito_expira_en->format('d/m/Y') }}.
                    Úsalo al solicitar tu próxima cita.
                </p>
            </div>
            <a href="{{ route('paciente.citas.create') }}"
               class="ml-auto px-3 py-2 rounded-lg bg-clinic-green text-white text-xs font-medium hover:bg-green-600 transition flex-shrink-0">
                Usar crédito
            </a>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-bold text-gray-800">Mis próximas citas</h2>
            <a href="{{ route('paciente.citas.index') }}" class="text-sm text-clinic-blue hover:underline">Ver todas</a>
        </div>

        @if ($proximasCitas->isEmpty())
            <div class="p-8 text-center text-gray-400">
                <x-heroicon-o-calendar class="w-10 h-10 mx-auto mb-2" />
                <p class="text-sm mb-3">No tienes citas programadas.</p>
                <a href="{{ route('paciente.citas.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                    <x-heroicon-o-plus class="w-4 h-4" />
                    Solicitar cita
                </a>
            </div>
        @else
            <div class="divide-y divide-gray-100">
                @foreach ($proximasCitas as $cita)
                    <div class="flex items-center justify-between px-5 py-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-blue-50 flex flex-col items-center justify-center flex-shrink-0">
                                <span class="text-xs font-bold text-clinic-blue">{{ \Carbon\Carbon::parse($cita->fecha)->format('d') }}</span>
                                <span class="text-[10px] text-clinic-blue uppercase">{{ \Carbon\Carbon::parse($cita->fecha)->translatedFormat('M') }}</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">{{ $cita->especialidad->nombre }}</p>
                                <p class="text-xs text-gray-500">{{ $cita->medico->nombre_completo }} · {{ \Carbon\Carbon::parse($cita->hora_inicio)->format('H:i') }}</p>
                            </div>
                        </div>
                        <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium"
                              style="background-color: {{ $cita->color_estado }}20; color: {{ $cita->color_estado }};">
                            {{ $cita->estado_label }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="grid sm:grid-cols-3 gap-4">
        <a href="{{ route('paciente.citas.create') }}" class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm hover:shadow-md transition text-center">
            <x-heroicon-o-plus-circle class="w-8 h-8 text-clinic-blue mx-auto mb-2" />
            <p class="text-sm font-medium text-gray-700">Solicitar Cita</p>
        </a>
        <a href="{{ route('paciente.recetas.index') }}" class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm hover:shadow-md transition text-center">
            <x-heroicon-o-clipboard-document-list class="w-8 h-8 text-clinic-green mx-auto mb-2" />
            <p class="text-sm font-medium text-gray-700">Mis Recetas</p>
        </a>
        <a href="{{ route('paciente.historial.index') }}" class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm hover:shadow-md transition text-center">
            <x-heroicon-o-document-text class="w-8 h-8 text-clinic-sky mx-auto mb-2" />
            <p class="text-sm font-medium text-gray-700">Historial Clínico</p>
        </a>
    </div>
</x-app-layout>