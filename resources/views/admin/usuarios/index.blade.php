<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-800">Gestión de Usuarios</h1>
                <p class="text-sm text-gray-500">Personal y pacientes del sistema</p>
            </div>
            <a href="{{ route('admin.usuarios.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                <x-heroicon-o-plus class="w-4 h-4" />
                Nuevo usuario
            </a>
        </div>
    </x-slot>

    {{-- Filtros --}}
    <form method="GET" action="{{ route('admin.usuarios.index') }}"
          class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-4">
        <div class="grid sm:grid-cols-2 gap-3">
            <div class="relative">
                <x-heroicon-o-magnifying-glass class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
                <input type="text" name="buscar" value="{{ request('buscar') }}"
                       placeholder="Buscar por nombre o email..."
                       class="w-full rounded-lg border-gray-300 pl-9 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
            </div>
            <div class="flex gap-2">
                <select name="rol" class="flex-1 rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                    <option value="">Todos los roles</option>
                    @foreach ($roles as $rol)
                        <option value="{{ $rol->name }}" @selected(request('rol') === $rol->name)>
                            {{ ucfirst($rol->name) }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-clinic-blue text-white text-sm rounded-lg hover:bg-blue-600 transition">
                    Filtrar
                </button>
                <a href="{{ route('admin.usuarios.index') }}"
                   class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-lg hover:bg-gray-200 transition">
                    Limpiar
                </a>
            </div>
        </div>
    </form>

    {{-- Tabla --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if ($usuarios->isEmpty())
            <div class="p-10 text-center text-gray-400">
                <x-heroicon-o-users class="w-10 h-10 mx-auto mb-2" />
                <p class="text-sm">No se encontraron usuarios.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-left">
                        <tr>
                            <th class="px-4 py-3 font-medium">Usuario</th>
                            <th class="px-4 py-3 font-medium">Rol</th>
                            <th class="px-4 py-3 font-medium">Estado</th>
                            <th class="px-4 py-3 font-medium">Excepción horario</th>
                            <th class="px-4 py-3 font-medium">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($usuarios as $usuario)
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
                                <td class="px-4 py-3">
                                    @if ($usuario->activo)
                                        <span class="text-xs font-medium text-clinic-green">Activo</span>
                                    @else
                                        <span class="text-xs font-medium text-red-500">Inactivo</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($usuario->excepcion_horario)
                                        <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2 py-1 rounded-full">
                                            Sí (sin restricción)
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400">No</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.usuarios.show', $usuario) }}"
                                           class="text-xs text-clinic-blue hover:underline">Ver</a>
                                        <a href="{{ route('admin.usuarios.edit', $usuario) }}"
                                           class="text-xs text-amber-500 hover:underline">Editar</a>
                                        @if ($usuario->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.usuarios.destroy', $usuario) }}"
                                                  onsubmit="return confirm('¿Desactivar este usuario?')">
                                                @csrf @method('DELETE')
                                                <button class="text-xs text-red-500 hover:underline">Desactivar</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($usuarios->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $usuarios->links() }}
                </div>
            @endif
        @endif
    </div>
</x-app-layout>