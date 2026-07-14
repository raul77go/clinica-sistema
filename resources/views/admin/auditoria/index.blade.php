<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Auditoría del Sistema</h1>
            <p class="text-sm text-gray-500">Registro de todas las acciones realizadas en el sistema</p>
        </div>
    </x-slot>

    {{-- Stats --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <p class="text-2xl font-bold text-gray-900">{{ $stats['hoy'] }}</p>
            <p class="text-sm text-gray-500">Acciones hoy</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <p class="text-2xl font-bold text-clinic-blue">{{ $stats['esta_semana'] }}</p>
            <p class="text-sm text-gray-500">Esta semana</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <p class="text-2xl font-bold text-clinic-green">{{ $stats['este_mes'] }}</p>
            <p class="text-sm text-gray-500">Este mes</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <p class="text-2xl font-bold text-gray-700">{{ number_format($stats['total']) }}</p>
            <p class="text-sm text-gray-500">Total registros</p>
        </div>
    </div>

    {{-- Filtros --}}
    <form method="GET" action="{{ route('admin.auditoria.index') }}"
          class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-4">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3 mb-3">

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Usuario</label>
                <select name="usuario_id"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                    <option value="">Todos los usuarios</option>
                    @foreach ($usuarios as $usuario)
                        <option value="{{ $usuario->id }}" @selected(request('usuario_id') == $usuario->id)>
                            {{ $usuario->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Módulo</label>
                <select name="modulo"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                    <option value="">Todos los módulos</option>
                    @foreach ($modulos as $modulo)
                        <option value="{{ $modulo }}" @selected(request('modulo') === $modulo)>
                            {{ ucfirst($modulo) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Acción</label>
                <select name="accion"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                    <option value="">Todas las acciones</option>
                    @foreach ($acciones as $accion)
                        <option value="{{ $accion }}" @selected(request('accion') === $accion)>
                            {{ ucfirst($accion) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Desde</label>
                <input type="date" name="desde" value="{{ request('desde') }}"
                       class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Hasta</label>
                <input type="date" name="hasta" value="{{ request('hasta') }}"
                       class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Buscar en descripción</label>
                <div class="relative">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
                    <input type="text" name="buscar" value="{{ request('buscar') }}"
                           placeholder="Palabra clave..."
                           class="w-full rounded-lg border-gray-300 pl-9 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                </div>
            </div>
        </div>

        <div class="flex gap-2">
            <button type="submit"
                    class="px-4 py-2 bg-clinic-blue text-white text-sm rounded-lg hover:bg-blue-600 transition">
                Filtrar
            </button>
            <a href="{{ route('admin.auditoria.index') }}"
               class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-lg hover:bg-gray-200 transition">
                Limpiar
            </a>
        </div>
    </form>

    {{-- Tabla --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if ($registros->isEmpty())
            <div class="p-10 text-center text-gray-400">
                <x-heroicon-o-shield-check class="w-10 h-10 mx-auto mb-2" />
                <p class="text-sm">No hay registros de auditoría con los filtros seleccionados.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-left">
                        <tr>
                            <th class="px-4 py-3 font-medium">Fecha / Hora</th>
                            <th class="px-4 py-3 font-medium">Usuario</th>
                            <th class="px-4 py-3 font-medium">Módulo</th>
                            <th class="px-4 py-3 font-medium">Acción</th>
                            <th class="px-4 py-3 font-medium">Descripción</th>
                            <th class="px-4 py-3 font-medium">IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($registros as $registro)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 text-gray-500 whitespace-nowrap">
                                    <p class="font-medium text-gray-700">
                                        {{ \Carbon\Carbon::parse($registro->fecha)->format('d/m/Y') }}
                                    </p>
                                    <p class="text-xs">
                                        {{ \Carbon\Carbon::parse($registro->fecha)->format('H:i:s') }}
                                    </p>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($registro->user)
                                        <p class="font-medium text-gray-800">{{ $registro->user->name }}</p>
                                        <p class="text-xs text-gray-400">{{ $registro->user->email }}</p>
                                    @else
                                        <span class="text-gray-400 text-xs">Sistema</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-xs font-medium px-2 py-1 rounded-full bg-blue-50 text-clinic-blue">
                                        {{ ucfirst($registro->modulo) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @php
                                        $colores = [
                                            'crear' => 'bg-green-50 text-clinic-green',
                                            'actualizar' => 'bg-amber-50 text-amber-600',
                                            'eliminar' => 'bg-red-50 text-red-500',
                                            'desactivar' => 'bg-orange-50 text-orange-500',
                                            'login' => 'bg-blue-50 text-clinic-blue',
                                            'cancelar' => 'bg-red-50 text-red-500',
                                            'confirmar' => 'bg-green-50 text-clinic-green',
                                            'despacho' => 'bg-purple-50 text-purple-600',
                                        ];
                                        $clase = $colores[$registro->accion] ?? 'bg-gray-100 text-gray-500';
                                    @endphp
                                    <span class="text-xs font-medium px-2 py-1 rounded-full {{ $clase }}">
                                        {{ ucfirst($registro->accion) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-600 max-w-xs">
                                    <p class="whitespace-normal break-words">{{ $registro->descripcion ?? '—' }}</p>
                                </td>
                                <td class="px-4 py-3 text-gray-400 font-mono text-xs whitespace-nowrap">
                                    {{ $registro->ip ?? '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-between flex-wrap gap-3">
                <p class="text-sm text-gray-500">
                    Mostrando {{ $registros->firstItem() }}-{{ $registros->lastItem() }}
                    de {{ number_format($registros->total()) }} registros
                </p>
                {{ $registros->links() }}
            </div>
        @endif
    </div>
</x-app-layout>