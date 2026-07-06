<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold text-gray-800">Personal de la Clínica</h1>
        <p class="text-sm text-gray-500">Listado de todo el personal activo</p>
    </x-slot>

    {{-- Stats --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
        <a href="{{ route('admin.personal.index', ['rol' => 'administrador']) }}"
           class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm hover:shadow-md transition {{ request('rol') === 'administrador' ? 'ring-2 ring-clinic-blue' : '' }}">
            <p class="text-2xl font-bold text-gray-900">{{ $stats['administradores'] }}</p>
            <p class="text-sm text-gray-500">Administradores</p>
        </a>
        <a href="{{ route('admin.personal.index', ['rol' => 'recepcionista']) }}"
           class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm hover:shadow-md transition {{ request('rol') === 'recepcionista' ? 'ring-2 ring-clinic-blue' : '' }}">
            <p class="text-2xl font-bold text-gray-900">{{ $stats['recepcionistas'] }}</p>
            <p class="text-sm text-gray-500">Recepcionistas</p>
        </a>
        <a href="{{ route('admin.personal.index', ['rol' => 'medico']) }}"
           class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm hover:shadow-md transition {{ request('rol') === 'medico' ? 'ring-2 ring-clinic-blue' : '' }}">
            <p class="text-2xl font-bold text-gray-900">{{ $stats['medicos'] }}</p>
            <p class="text-sm text-gray-500">Médicos</p>
        </a>
        <a href="{{ route('admin.personal.index', ['rol' => 'farmaceutico']) }}"
           class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm hover:shadow-md transition {{ request('rol') === 'farmaceutico' ? 'ring-2 ring-clinic-blue' : '' }}">
            <p class="text-2xl font-bold text-gray-900">{{ $stats['farmaceuticos'] }}</p>
            <p class="text-sm text-gray-500">Farmacéuticos</p>
        </a>
    </div>

    {{-- Filtros --}}
    <form method="GET" action="{{ route('admin.personal.index') }}"
          class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-4">
        <div class="flex gap-3 flex-wrap">
            <div class="relative flex-1 min-w-48">
                <x-heroicon-o-magnifying-glass class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
                <input type="text" name="buscar" value="{{ request('buscar') }}"
                       placeholder="Buscar por nombre o email..."
                       class="w-full rounded-lg border-gray-300 pl-9 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
            </div>
            <button type="submit"
                    class="px-4 py-2 bg-clinic-blue text-white text-sm rounded-lg hover:bg-blue-600 transition">
                Buscar
            </button>
            @if (request()->hasAny(['buscar', 'rol']))
                <a href="{{ route('admin.personal.index') }}"
                   class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-lg hover:bg-gray-200 transition">
                    Limpiar
                </a>
            @endif
        </div>
    </form>

    {{-- Tabla --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if ($personal->isEmpty())
            <div class="p-10 text-center text-gray-400">
                <x-heroicon-o-user-group class="w-10 h-10 mx-auto mb-2" />
                <p class="text-sm">No se encontró personal con los filtros seleccionados.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-left">
                        <tr>
                            <th class="px-4 py-3 font-medium">Nombre</th>
                            <th class="px-4 py-3 font-medium">Rol</th>
                            <th class="px-4 py-3 font-medium">Especialidad</th>
                            <th class="px-4 py-3 font-medium">Teléfono</th>
                            <th class="px-4 py-3 font-medium">Estado</th>
                            <th class="px-4 py-3 font-medium">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($personal as $usuario)
                            <tr class="hover:bg-gray-50 transition {{ !$usuario->activo ? 'opacity-50' : '' }}">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-clinic-blue text-white flex items-center justify-center text-xs font-bold flex-shrink-0">
                                            {{ substr($usuario->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-800">{{ $usuario->name }}</p>
                                            <p class="text-xs text-gray-400">{{ $usuario->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-xs font-medium px-2 py-1 rounded-full bg-blue-50 text-clinic-blue">
                                        {{ ucfirst($usuario->getRoleNames()->first() ?? '—') }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-600">
                                    {{ $usuario->medico?->especialidad?->nombre ?? '—' }}
                                </td>
                                <td class="px-4 py-3 text-gray-600">
                                    {{ $usuario->telefono ?? '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-xs font-medium {{ $usuario->activo ? 'text-clinic-green' : 'text-red-500' }}">
                                        {{ $usuario->activo ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.usuarios.edit', $usuario) }}"
                                       class="text-xs text-clinic-blue hover:underline">Editar</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($personal->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $personal->links() }}
                </div>
            @endif
        @endif
    </div>
</x-app-layout>