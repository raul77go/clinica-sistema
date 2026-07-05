<x-nav-link :href="route('farmacia.dashboard')" :active="request()->routeIs('farmacia.dashboard')">
    <x-heroicon-o-home class="w-5 h-5" /> Inicio
</x-nav-link>
<x-nav-link :href="route('farmacia.inventario.index')" :active="request()->routeIs('farmacia.inventario.*')">
    <x-heroicon-o-archive-box class="w-5 h-5" /> Inventario
</x-nav-link>
<x-nav-link :href="route('farmacia.compras.index')" :active="request()->routeIs('farmacia.compras.*')">
    <x-heroicon-o-shopping-cart class="w-5 h-5" /> Compras
</x-nav-link>
<x-nav-link :href="route('farmacia.despacho.index')" :active="request()->routeIs('farmacia.despacho.*')">
    <x-heroicon-o-clipboard-document-check class="w-5 h-5" /> Despacho de Recetas
</x-nav-link>
<x-nav-link :href="route('farmacia.caja.index')" :active="request()->routeIs('farmacia.caja.*')">
    <x-heroicon-o-banknotes class="w-5 h-5" /> Caja
</x-nav-link>