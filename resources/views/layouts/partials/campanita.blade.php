@php
    $noLeidas = auth()->user()->unreadNotifications()->count();
    $notificaciones = auth()->user()->notifications()->take(8)->get();
@endphp

<div class="relative flex-shrink-0" x-data="{ abierto: false }" @click.outside="abierto = false" @keydown.escape.window="abierto = false">
    <button type="button" @click="abierto = ! abierto" :aria-expanded="abierto" aria-label="Notificaciones"
            class="relative p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 transition">
        <x-heroicon-o-bell class="w-6 h-6" />
        @if ($noLeidas > 0)
            <span class="absolute top-0 right-0 px-1.5 rounded-full bg-red-500 text-white text-xs font-semibold">
                {{ $noLeidas > 99 ? '99+' : $noLeidas }}
            </span>
        @endif
    </button>

    <div x-show="abierto" x-cloak x-transition
         class="absolute right-0 z-30 mt-2 w-72 bg-white rounded-2xl border border-gray-100 shadow-lg overflow-hidden">
        <div class="flex items-center justify-between gap-2 px-4 py-3 border-b border-gray-100">
            <p class="text-sm font-semibold text-gray-800">Notificaciones</p>
            @if ($noLeidas > 0)
                <form method="POST" action="{{ route('notificaciones.leidas') }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="text-xs text-clinic-blue hover:underline">Marcar como leídas</button>
                </form>
            @endif
        </div>

        <div class="max-h-96 overflow-y-auto divide-y divide-gray-100">
            @forelse ($notificaciones as $notificacion)
                <div class="flex items-start gap-3 px-4 py-3 {{ $notificacion->unread() ? 'bg-blue-50' : '' }}">
                    <x-dynamic-component :component="$notificacion->data['icono'] ?? 'heroicon-o-bell'"
                                         class="w-5 h-5 flex-shrink-0 text-clinic-blue" />
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-gray-800">{{ $notificacion->data['titulo'] ?? 'Aviso' }}</p>
                        <p class="text-xs text-gray-500 break-words">{{ $notificacion->data['mensaje'] ?? '' }}</p>
                        <p class="text-xs text-gray-400">{{ $notificacion->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            @empty
                <p class="px-4 py-6 text-sm text-gray-400 text-center">No tienes notificaciones.</p>
            @endforelse
        </div>
    </div>
</div>
