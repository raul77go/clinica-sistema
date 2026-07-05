<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ \App\Models\Configuracion::obtener('clinica_nombre', 'Clínica') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex flex-col items-center justify-center relative overflow-hidden bg-gradient-to-br from-blue-100 via-sky-50 to-green-100 px-4 py-8">

        {{-- Formas decorativas de fondo --}}
        <div class="absolute -top-24 -left-24 w-72 h-72 bg-clinic-blue/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-clinic-green/20 rounded-full blur-3xl"></div>
        <div class="absolute top-1/3 right-10 w-40 h-40 bg-clinic-sky/20 rounded-full blur-2xl hidden sm:block"></div>

        <a href="{{ route('home') }}" class="relative z-10 flex items-center gap-2 mb-6">
            <x-heroicon-o-heart class="w-10 h-10 text-clinic-blue" />
            <span class="font-bold text-2xl text-gray-800">
                {{ \App\Models\Configuracion::obtener('clinica_nombre', 'Clínica') }}
            </span>
        </a>

        <div class="relative z-10 w-full sm:max-w-md mt-2 px-6 py-6 bg-white/90 backdrop-blur shadow-2xl shadow-blue-100 rounded-2xl border border-white">
            {{ $slot }}
        </div>

        <a href="{{ route('home') }}" class="relative z-10 mt-6 text-sm text-gray-500 hover:text-clinic-blue transition">
            ← Volver al inicio
        </a>
    </div>
</body>
</html>