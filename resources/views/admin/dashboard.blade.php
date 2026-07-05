<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold text-gray-800">Panel de Administración</h1>
        <p class="text-sm text-gray-500">Resumen general del sistema</p>
    </x-slot>

    <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center mb-3">
                <x-heroicon-o-identification class="w-5 h-5 text-clinic-blue" />
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['pacientes_total'] }}</p>
            <p class="text-sm text-gray-500">Pacientes activos</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center mb-3">
                <x-heroicon-o-user-group class="w-5 h-5 text-clinic-green" />
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['medicos_total'] }}</p>
            <p class="text-sm text-gray-500">Médicos activos</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-sky-50 flex items-center justify-center mb-3">
                <x-heroicon-o-calendar class="w-5 h-5 text-clinic-sky" />
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['citas_hoy'] }}</p>
            <p class="text-sm text-gray-500">Citas hoy</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center mb-3">
                <x-heroicon-o-clock class="w-5 h-5 text-amber-500" />
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['citas_pendientes'] }}</p>
            <p class="text-sm text-gray-500">Citas pendientes</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center mb-3">
                <x-heroicon-o-exclamation-triangle class="w-5 h-5 text-red-500" />
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['medicamentos_stock_bajo'] }}</p>
            <p class="text-sm text-gray-500">Medicamentos con stock bajo</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
        <h2 class="font-bold text-gray-800 mb-2">Bienvenido al panel administrativo</h2>
        <p class="text-sm text-gray-500">
            Desde aquí puedes gestionar usuarios, especialidades, horarios médicos, reportes, auditoría y configuración general del sistema.
        </p>
    </div>
</x-app-layout>