<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $clinica['nombre'] }} - {{ $clinica['slogan'] }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-gray-800 bg-white">

    {{-- ============ HEADER / NAV ============ --}}
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-gray-100" x-data="{ open: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <x-heroicon-o-heart class="w-8 h-8 text-clinic-blue" />
                <span class="font-bold text-lg text-gray-800">{{ $clinica['nombre'] }}</span>
            </div>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-600">
                <a href="#especialidades" class="hover:text-clinic-blue transition">Especialidades</a>
                <a href="#equipo" class="hover:text-clinic-blue transition">Equipo Médico</a>
                <a href="#nosotros" class="hover:text-clinic-blue transition">Nosotros</a>
                <a href="#contacto" class="hover:text-clinic-blue transition">Contacto</a>
            </nav>

            <div class="hidden md:flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                        Mi Panel
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="px-4 py-2 rounded-lg text-gray-700 text-sm font-medium hover:bg-gray-100 transition">
                        Iniciar sesión
                    </a>
                    <a href="{{ route('register') }}"
                        class="px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                        Registrarse
                    </a>
                @endauth
            </div>

            {{-- Botón hamburguesa móvil --}}
            <button @click="open = !open" class="md:hidden text-gray-600">
                <x-heroicon-o-bars-3 class="w-7 h-7" x-show="!open" />
                <x-heroicon-o-x-mark class="w-7 h-7" x-show="open" x-cloak />
            </button>
        </div>

        {{-- Menú móvil desplegable --}}
        <div x-show="open" x-cloak class="md:hidden border-t border-gray-100 bg-white px-4 py-4 space-y-3">
            <a href="#especialidades" @click="open = false"
                class="block text-sm font-medium text-gray-600 hover:text-clinic-blue">Especialidades</a>
            <a href="#equipo" @click="open = false"
                class="block text-sm font-medium text-gray-600 hover:text-clinic-blue">Equipo Médico</a>
            <a href="#nosotros" @click="open = false"
                class="block text-sm font-medium text-gray-600 hover:text-clinic-blue">Nosotros</a>
            <a href="#contacto" @click="open = false"
                class="block text-sm font-medium text-gray-600 hover:text-clinic-blue">Contacto</a>

            <div class="pt-3 border-t border-gray-100 flex flex-col gap-2">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="text-center px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium">
                        Mi Panel
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="text-center px-4 py-2 rounded-lg text-gray-700 text-sm font-medium bg-gray-100">
                        Iniciar sesión
                    </a>
                    <a href="{{ route('register') }}"
                        class="text-center px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium">
                        Registrarse
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- ============ HERO ============ --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-white to-green-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-10 grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <span
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-clinic-softgreen text-clinic-green text-sm font-medium mb-4">
                    <x-heroicon-o-shield-check class="w-4 h-4" />
                    Atención médica de confianza
                </span>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 leading-tight">
                    {{ $clinica['slogan'] }}
                </h1>
                <p class="mt-6 text-lg text-gray-600 max-w-xl">
                    {{ $clinica['compromiso'] }}
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('register') }}"
                        class="px-6 py-3 rounded-xl bg-clinic-blue text-white font-semibold shadow-lg shadow-blue-200 hover:bg-blue-600 transition">
                        Agendar mi cita
                    </a>
                    <a href="#especialidades"
                        class="px-6 py-3 rounded-xl bg-white text-gray-700 font-semibold border border-gray-200 hover:bg-gray-50 transition">
                        Ver especialidades
                    </a>
                </div>
            </div>
            <div class="relative">
                <div
                    class="aspect-square rounded-3xl bg-gradient-to-br from-clinic-blue to-clinic-sky flex items-center justify-center shadow-2xl">
                    <x-heroicon-o-heart class="w-40 h-40 text-white/90" />
                </div>
            </div>
        </div>
    </section>

    {{-- ============ NOSOTROS ============ --}}
    <section id="nosotros" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Sobre Nosotros</h2>
                <p class="mt-3 text-gray-600">Conoce nuestra historia, misión y visión.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="p-6 rounded-2xl bg-blue-50 border border-blue-100">
                    <div class="w-12 h-12 rounded-xl bg-clinic-blue flex items-center justify-center mb-4">
                        <x-heroicon-o-book-open class="w-6 h-6 text-white" />
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Nuestra Historia</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $clinica['historia'] }}</p>
                </div>

                <div class="p-6 rounded-2xl bg-green-50 border border-green-100">
                    <div class="w-12 h-12 rounded-xl bg-clinic-green flex items-center justify-center mb-4">
                        <x-heroicon-o-flag class="w-6 h-6 text-white" />
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Misión</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $clinica['mision'] }}</p>
                </div>

                <div class="p-6 rounded-2xl bg-sky-50 border border-sky-100">
                    <div class="w-12 h-12 rounded-xl bg-clinic-sky flex items-center justify-center mb-4">
                        <x-heroicon-o-eye class="w-6 h-6 text-white" />
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Visión</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $clinica['vision'] }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ ESPECIALIDADES ============ --}}
    <section id="especialidades" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Nuestras Especialidades</h2>
                <p class="mt-3 text-gray-600">Contamos con un equipo de especialistas para cuidar tu salud integral.</p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($especialidades as $especialidad)
                    <div class="p-6 rounded-2xl bg-white border border-gray-100 shadow-sm hover:shadow-md transition">
                        <div class="w-12 h-12 rounded-xl bg-clinic-softgreen flex items-center justify-center mb-4">
                            @php
                                $iconComponent = match ($especialidad->nombre) {
                                    'Medicina General' => 'heroicon-o-heart',
                                    'Pediatría' => 'heroicon-o-face-smile',
                                    'Ginecología', 'Ginecología y Obstetricia' => 'heroicon-o-heart',
                                    'Cardiología' => 'heroicon-o-heart',
                                    'Dermatología' => 'heroicon-o-sparkles',
                                    'Traumatología', 'Traumatología y Ortopedia' => 'heroicon-o-shield-check',
                                    'Oftalmología' => 'heroicon-o-eye',
                                    'Psicología' => 'heroicon-o-chat-bubble-left-right',
                                    'Otorrinolaringología' => 'heroicon-o-speaker-wave',
                                    'Medicina Interna' => 'heroicon-o-clipboard-document-list',
                                    'Odontología' => 'heroicon-o-face-smile',
                                    default => 'heroicon-o-heart',
                                };
                            @endphp
                            <x-dynamic-component :component="$iconComponent" class="w-6 h-6 text-clinic-green" />
                        </div>
                        <h3 class="font-bold text-gray-900 mb-1">{{ $especialidad->nombre }}</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">{{ $especialidad->descripcion }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ EQUIPO MÉDICO ============ --}}
    <section id="equipo" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Nuestro Equipo Médico</h2>
                <p class="mt-3 text-gray-600">Profesionales comprometidos con tu bienestar.</p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($medicos as $medico)
                    <div class="text-center p-6 rounded-2xl bg-gray-50 border border-gray-100">
                        <div
                            class="w-20 h-20 mx-auto rounded-full bg-clinic-blue flex items-center justify-center mb-4">
                            <span class="text-white text-2xl font-bold">
                                {{ substr($medico->nombres, 0, 1) }}{{ substr($medico->apellidos, 0, 1) }}
                            </span>
                        </div>
                        <h3 class="font-bold text-gray-900">{{ $medico->nombre_completo }}</h3>
                        <p class="text-sm text-clinic-blue font-medium mt-1">{{ $medico->especialidad->nombre }}</p>
                        @if ($medico->biografia)
                            <p class="text-xs text-gray-500 mt-2 leading-relaxed">{{ $medico->biografia }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ CONTACTO ============ --}}
    <section id="contacto" class="py-20 bg-gradient-to-br from-blue-50 to-green-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Contáctanos</h2>
                <p class="mt-3 text-gray-600">Estamos aquí para atenderte.</p>
            </div>

            <div class="grid sm:grid-cols-3 gap-6 max-w-4xl mx-auto">
                <div class="p-6 rounded-2xl bg-white shadow-sm text-center">
                    <x-heroicon-o-map-pin class="w-8 h-8 text-clinic-blue mx-auto mb-3" />
                    <h3 class="font-bold text-gray-900 mb-1">Ubicación</h3>
                    <p class="text-sm text-gray-600">{{ $clinica['direccion'] }}</p>
                </div>
                <div class="p-6 rounded-2xl bg-white shadow-sm text-center">
                    <x-heroicon-o-phone class="w-8 h-8 text-clinic-blue mx-auto mb-3" />
                    <h3 class="font-bold text-gray-900 mb-1">Teléfono</h3>
                    <p class="text-sm text-gray-600">{{ $clinica['telefono'] }}</p>
                    <p class="text-sm text-gray-600">{{ $clinica['email'] }}</p>
                </div>
                <div class="p-6 rounded-2xl bg-white shadow-sm text-center">
                    <x-heroicon-o-clock class="w-8 h-8 text-clinic-blue mx-auto mb-3" />
                    <h3 class="font-bold text-gray-900 mb-1">Horario de Atención</h3>
                    <p class="text-sm text-gray-600">{{ $clinica['horario'] }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ FOOTER ============ --}}
    <footer class="bg-gray-900 text-gray-400 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm">
            <p>&copy; {{ date('Y') }} {{ $clinica['nombre'] }}. Todos los derechos reservados.</p>
        </div>
    </footer>

</body>

</html>
