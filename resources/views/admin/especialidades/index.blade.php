<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-800">Especialidades Médicas</h1>
                <p class="text-sm text-gray-500">Gestiona las especialidades de la clínica</p>
            </div>
            <a href="{{ route('admin.especialidades.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                <x-heroicon-o-plus class="w-4 h-4" />
                Nueva especialidad
            </a>
        </div>
    </x-slot>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if ($especialidades->isEmpty())
            <div class="p-10 text-center text-gray-400">
                <x-heroicon-o-tag class="w-10 h-10 mx-auto mb-2" />
                <p class="text-sm">No hay especialidades registradas.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-left">
                        <tr>
                            <th class="px-4 py-3 font-medium">Especialidad</th>
                            <th class="px-4 py-3 font-medium">Precio base</th>
                            <th class="px-4 py-3 font-medium">Duración consulta</th>
                            <th class="px-4 py-3 font-medium">Médicos</th>
                            <th class="px-4 py-3 font-medium">Estado</th>
                            <th class="px-4 py-3 font-medium">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($especialidades as $especialidad)
                            <tr class="hover:bg-gray-50 transition {{ !$especialidad->activo ? 'opacity-50' : '' }}">
                                <td class="px-4 py-3">
                                    <p class="font-medium text-gray-800">{{ $especialidad->nombre }}</p>
                                    @if ($especialidad->descripcion)
                                        <p class="text-xs text-gray-400">{{ Str::limit($especialidad->descripcion, 60) }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-medium text-gray-800">
                                    Bs. {{ number_format($especialidad->precio_base, 2) }}
                                </td>
                                <td class="px-4 py-3 text-gray-600">
                                    {{ $especialidad->duracion_consulta }} min
                                </td>
                                <td class="px-4 py-3 text-gray-600">
                                    {{ $especialidad->medicos()->count() }}
                                </td>
                                <td class="px-4 py-3">
                                    @if ($especialidad->activo)
                                        <span class="text-xs font-medium text-clinic-green">Activa</span>
                                    @else
                                        <span class="text-xs font-medium text-red-500">Inactiva</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.especialidades.edit', $especialidad) }}"
                                           class="text-xs text-clinic-blue hover:underline">Editar</a>
                                        <form method="POST" action="{{ route('admin.especialidades.destroy', $especialidad) }}"
                                              onsubmit="return confirm('¿Eliminar esta especialidad?')">
                                            @csrf @method('DELETE')
                                            <button class="text-xs text-red-500 hover:underline">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($especialidades->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $especialidades->links() }}
                </div>
            @endif
        @endif
    </div>
</x-app-layout>