<x-nav-link :href="route('paciente.dashboard')" :active="request()->routeIs('paciente.dashboard')">
    <x-heroicon-o-home class="w-5 h-5" /> Inicio
</x-nav-link>
<x-nav-link :href="route('paciente.citas.index')" :active="request()->routeIs('paciente.citas.*')">
    <x-heroicon-o-calendar class="w-5 h-5" /> Mis Citas
</x-nav-link>
<x-nav-link :href="route('paciente.recetas.index')" :active="request()->routeIs('paciente.recetas.*')">
    <x-heroicon-o-clipboard-document-list class="w-5 h-5" /> Mis Recetas
</x-nav-link>
<x-nav-link :href="route('paciente.historial.index')" :active="request()->routeIs('paciente.historial.*')">
    <x-heroicon-o-document-text class="w-5 h-5" /> Historial Clínico
</x-nav-link>
<x-nav-link :href="route('paciente.pagos.index')" :active="request()->routeIs('paciente.pagos.*')">
    <x-heroicon-o-credit-card class="w-5 h-5" /> Mis Pagos
</x-nav-link>