<x-nav-link :href="route('recepcion.dashboard')" :active="request()->routeIs('recepcion.dashboard')">
    <x-heroicon-o-home class="w-5 h-5" /> Inicio
</x-nav-link>
<x-nav-link :href="route('recepcion.agenda.index')" :active="request()->routeIs('recepcion.agenda.*')">
    <x-heroicon-o-calendar class="w-5 h-5" /> Agenda
</x-nav-link>
<x-nav-link :href="route('recepcion.citas.index')" :active="request()->routeIs('recepcion.citas.*')">
    <x-heroicon-o-clipboard-document-list class="w-5 h-5" /> Citas
</x-nav-link>
<x-nav-link :href="route('recepcion.pacientes.index')" :active="request()->routeIs('recepcion.pacientes.*')">
    <x-heroicon-o-identification class="w-5 h-5" /> Pacientes
</x-nav-link>
<x-nav-link :href="route('recepcion.caja.index')" :active="request()->routeIs('recepcion.caja.*')">
    <x-heroicon-o-banknotes class="w-5 h-5" /> Caja
</x-nav-link>