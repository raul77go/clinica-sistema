<x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
    <x-heroicon-o-home class="w-5 h-5" /> Inicio
</x-nav-link>
<x-nav-link :href="route('admin.usuarios.index')" :active="request()->routeIs('admin.usuarios.*')">
    <x-heroicon-o-users class="w-5 h-5" /> Usuarios
</x-nav-link>
<x-nav-link :href="route('admin.especialidades.index')" :active="request()->routeIs('admin.especialidades.*')">
    <x-heroicon-o-tag class="w-5 h-5" /> Especialidades
</x-nav-link>
<x-nav-link :href="route('admin.horarios.index')" :active="request()->routeIs('admin.horarios.*')">
    <x-heroicon-o-clock class="w-5 h-5" /> Horarios Médicos
</x-nav-link>
<x-nav-link :href="route('admin.pacientes.index')" :active="request()->routeIs('admin.pacientes.*')">
    <x-heroicon-o-identification class="w-5 h-5" /> Pacientes
</x-nav-link>
<x-nav-link :href="route('admin.personal.index')" :active="request()->routeIs('admin.personal.*')">
    <x-heroicon-o-user-group class="w-5 h-5" /> Personal
</x-nav-link>
<x-nav-link :href="route('admin.reportes.index')" :active="request()->routeIs('admin.reportes.*')">
    <x-heroicon-o-chart-bar class="w-5 h-5" /> Reportes
</x-nav-link>
<x-nav-link :href="route('admin.auditoria.index')" :active="request()->routeIs('admin.auditoria.*')">
    <x-heroicon-o-shield-check class="w-5 h-5" /> Auditoría
</x-nav-link>
<x-nav-link :href="route('admin.configuracion.index')" :active="request()->routeIs('admin.configuracion.*')">
    <x-heroicon-o-cog-6-tooth class="w-5 h-5" /> Configuración
</x-nav-link>