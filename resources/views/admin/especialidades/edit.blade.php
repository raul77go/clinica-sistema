<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.especialidades.index') }}" class="text-gray-400 hover:text-gray-600">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <h1 class="text-xl font-bold text-gray-800">Editar Especialidad</h1>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <form method="POST" action="{{ route('admin.especialidades.update', $especialidad) }}" class="space-y-4">
            @csrf
            @method('PUT')
            @include('admin.especialidades._form')
            <button type="submit"
                    class="w-full py-3 rounded-xl bg-clinic-blue text-white font-semibold text-sm hover:bg-blue-600 transition">
                Guardar Cambios
            </button>
        </form>
    </div>
</x-app-layout>