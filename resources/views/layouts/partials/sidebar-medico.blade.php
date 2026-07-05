<x-nav-link :href="route('medico.dashboard')" :active="request()->routeIs('medico.dashboard')">
    <x-heroicon-o-home class="w-5 h-5" /> Inicio
</x-nav-link>
<x-nav-link :href="route('medico.agenda.index')" :active="request()->routeIs('medico.agenda.*')">
    <x-heroicon-o-calendar class="w-5 h-5" /> Mi Agenda
</x-nav-link>
<x-nav-link :href="route('medico.disponibilidad.index')" :active="request()->routeIs('medico.disponibilidad.*')">
    <x-heroicon-o-clock class="w-5 h-5" /> Mi Disponibilidad
</x-nav-link>