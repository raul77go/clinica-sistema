<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Panel' }} - {{ \App\Models\Configuracion::obtener('clinica_nombre', 'Clínica') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@stack('scripts')
<body class="font-sans antialiased bg-gray-50" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">

        {{-- Overlay móvil --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 bg-black/40 z-40 md:hidden"
        ></div>

        {{-- Sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 flex flex-col transform transition-transform duration-200 md:translate-x-0 md:static md:flex md:h-screen md:sticky md:top-0"
        >
            {{-- Header del sidebar (fijo arriba) --}}
            <div class="flex-shrink-0 flex items-center justify-between gap-2 px-6 h-16 border-b border-gray-200">
                <div class="flex items-center gap-2 min-w-0">
                    <x-heroicon-o-heart class="w-7 h-7 text-clinic-blue flex-shrink-0" />
                    <span class="font-bold text-gray-800 text-lg truncate">
                        {{ \App\Models\Configuracion::obtener('clinica_nombre', 'Clínica') }}
                    </span>
                </div>
                <button @click="sidebarOpen = false" class="md:hidden text-gray-400 hover:text-gray-600">
                    <x-heroicon-o-x-mark class="w-6 h-6" />
                </button>
            </div>

            {{-- Nav scrolleable (ocupa el espacio restante) --}}
            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
                @include('layouts.partials.sidebar-' . auth()->user()->getRoleNames()->first())
            </nav>

            {{-- Footer del sidebar (fijo abajo) --}}
            <div class="flex-shrink-0 p-3 border-t border-gray-200">
                <div class="flex items-center gap-3 px-3 py-2 rounded-lg bg-gray-50">
                    <div class="w-9 h-9 rounded-full bg-clinic-blue text-white flex items-center justify-center font-semibold flex-shrink-0">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ ucfirst(auth()->user()->getRoleNames()->first()) }}</p>
                    </div>
                </div>
                <div class="flex gap-2 mt-2">
                    <a href="{{ route('profile.edit') }}"
                       class="flex-1 text-center text-xs px-2 py-1.5 rounded-md bg-gray-100 hover:bg-gray-200 text-gray-700 transition">
                        Perfil
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="flex-1">
                        @csrf
                        <button type="submit"
                                class="w-full text-xs px-2 py-1.5 rounded-md bg-red-50 hover:bg-red-100 text-red-600 transition">
                            Salir
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Contenido --}}
        <div class="flex-1 flex flex-col min-w-0 min-h-screen overflow-y-auto">

            {{-- Topbar --}}
            <header class="flex items-center justify-between px-4 sm:px-6 h-14 bg-white border-b border-gray-200 md:hidden">
                <button @click="sidebarOpen = true" class="text-gray-500 hover:text-gray-700">
                    <x-heroicon-o-bars-3 class="w-6 h-6" />
                </button>
                <span class="font-bold text-gray-800 truncate">
                    {{ \App\Models\Configuracion::obtener('clinica_nombre', 'Clínica') }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-red-600">Salir</button>
                </form>
            </header>

            {{-- Header de página --}}
            @isset($header)
                <header class="bg-white border-b border-gray-200 px-4 sm:px-6 py-4 flex items-center justify-between gap-3">
                    <div class="flex-1 min-w-0">
                        {{ $header }}
                    </div>
                    @include('layouts.partials.campanita')
                </header>
            @endisset

            {{-- Mensajes flash --}}
            <div class="px-4 sm:px-6 pt-4">
                @if (session('success'))
                    <div class="mb-4 rounded-lg bg-green-50 border border-green-200 text-green-800 px-4 py-3 flex items-center gap-2 text-sm">
                        <x-heroicon-o-check-circle class="w-5 h-5 flex-shrink-0" />
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 flex items-center gap-2 text-sm">
                        <x-heroicon-o-exclamation-circle class="w-5 h-5 flex-shrink-0" />
                        {{ session('error') }}
                    </div>
                @endif
            </div>

            {{-- Contenido principal --}}
            <main class="flex-1 px-4 sm:px-6 py-4">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>