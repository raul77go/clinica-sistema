<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('recepcion.pacientes.index') }}" class="text-gray-400 hover:text-gray-600">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <h1 class="text-xl font-bold text-gray-800">Nuevo Paciente</h1>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <form method="POST" action="{{ route('recepcion.pacientes.store') }}" class="space-y-4">
            @csrf
            @include('recepcion.pacientes._form')
            <button type="submit"
                    class="w-full py-3 rounded-xl bg-clinic-blue text-white font-semibold text-sm hover:bg-blue-600 transition shadow-lg shadow-blue-200">
                Registrar Paciente
            </button>
        </form>
    </div>
</x-app-layout>