<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('farmacia.compras.index') }}" class="text-gray-400 hover:text-gray-600">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <h1 class="text-xl font-bold text-gray-800">Registrar Compra</h1>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto"
         x-data="{
            items: [{ nombre: '', concentracion: '', unidad: 'unidades', laboratorio: '', cantidad: 1, precio_compra: '', precio_venta: '', stock_minimo: 10, fecha_vencimiento: '', numero_lote: '', subtotal: 0, resultados: [], buscando: false, abierto: false, esMedicamentoExistente: false }],
            total: 0,

            unidades: ['tabletas','cápsulas','ampollas','frascos','sobres','ml','mg','unidades','parches','supositorios','gotas'],

            agregarItem() {
                this.items.push({ nombre: '', concentracion: '', unidad: 'unidades', laboratorio: '', cantidad: 1, precio_compra: '', precio_venta: '', stock_minimo: 10, fecha_vencimiento: '', numero_lote: '', subtotal: 0, resultados: [], buscando: false, abierto: false, esMedicamentoExistente: false });
            },

            quitarItem(index) {
                if (this.items.length > 1) {
                    this.items.splice(index, 1);
                    this.calcularTotal();
                }
            },

            async buscarMedicamento(index) {
                const item = this.items[index];
                item.esMedicamentoExistente = false;
                if (item.nombre.length < 2) { item.resultados = []; item.abierto = false; return; }
                item.buscando = true;
                try {
                    const res = await fetch(`{{ route('farmacia.medicamentos.buscar') }}?q=${encodeURIComponent(item.nombre)}`);
                    item.resultados = await res.json();
                    item.abierto = item.resultados.length > 0;
                } catch(e) { console.error(e); }
                item.buscando = false;
            },

            seleccionarMedicamento(index, med) {
                const item = this.items[index];
                item.nombre = med.nombre_base ?? med.nombre;
                item.concentracion = med.concentracion ?? '';
                item.unidad = med.unidad ?? 'unidades';
                item.laboratorio = med.laboratorio ?? '';
                item.precio_venta = med.precio_venta ?? '';
                item.esMedicamentoExistente = true;
                item.resultados = [];
                item.abierto = false;
            },

            calcularSubtotal(index) {
                const item = this.items[index];
                item.subtotal = (parseFloat(item.cantidad) || 0) * (parseFloat(item.precio_compra) || 0);
                this.calcularTotal();
            },

            calcularTotal() {
                this.total = this.items.reduce((sum, i) => sum + (parseFloat(i.subtotal) || 0), 0);
            }
         }">

        <form method="POST" action="{{ route('farmacia.compras.store') }}" class="space-y-5">
            @csrf

            {{-- Datos de la compra --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-bold text-gray-800 mb-4">Datos de la compra</h2>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <x-input-label for="proveedor" value="Proveedor" />
                        <x-text-input id="proveedor" name="proveedor" type="text" required
                                       value="{{ old('proveedor') }}" class="block mt-1 w-full" />
                        <x-input-error :messages="$errors->get('proveedor')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="numero_factura" value="N° de Compra" />
                        <x-text-input id="numero_factura" name="numero_factura" type="text"
                                       value="{{ old('numero_factura', $numeroCompra) }}"
                                       class="block mt-1 w-full font-mono" />
                        <p class="text-xs text-gray-400 mt-1">Autogenerado. Puedes editarlo con el N° real de factura.</p>
                    </div>
                    <div>
                        <x-input-label for="fecha_compra" value="Fecha de compra" />
                        <x-text-input id="fecha_compra" name="fecha_compra" type="date" required
                                       value="{{ old('fecha_compra', now()->toDateString()) }}"
                                       class="block mt-1 w-full" />
                        <x-input-error :messages="$errors->get('fecha_compra')" class="mt-1" />
                    </div>
                    <div class="sm:col-span-2">
                        <x-input-label for="observaciones" value="Observaciones" />
                        <textarea id="observaciones" name="observaciones" rows="2"
                                  class="block mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue resize-none">{{ old('observaciones') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Items de la compra --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-bold text-gray-800 mb-1 flex items-center gap-2">
                    <x-heroicon-o-archive-box class="w-5 h-5 text-clinic-blue" />
                    Medicamentos comprados
                </h2>
                <p class="text-xs text-gray-400 mb-4">Si el medicamento ya existe en el catálogo, selecciónalo desde la búsqueda. Si es nuevo, escribe sus datos manualmente.</p>

                <template x-for="(item, index) in items" :key="index">
                    <div class="border border-gray-200 rounded-xl p-4 mb-4 relative">

                        <div class="flex items-center justify-between mb-3">
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wide">
                                Medicamento <span x-text="index + 1"></span>
                                <span x-show="item.esMedicamentoExistente" class="ml-2 text-clinic-green normal-case font-medium">✓ Existente en catálogo</span>
                                <span x-show="!item.esMedicamentoExistente && item.nombre.length > 0" class="ml-2 text-amber-500 normal-case font-medium">+ Nuevo en catálogo</span>
                            </p>
                            <button type="button" x-show="items.length > 1" @click="quitarItem(index)"
                                    class="text-gray-300 hover:text-red-500 transition">
                                <x-heroicon-o-trash class="w-4 h-4" />
                            </button>
                        </div>

                        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">

                            {{-- Nombre con autocompletado --}}
                            <div class="lg:col-span-2 relative" @click.outside="item.abierto = false">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Nombre del medicamento</label>
                                <input type="text"
                                       :name="`items[${index}][nombre]`"
                                       x-model="item.nombre"
                                       @input.debounce.300ms="buscarMedicamento(index)"
                                       @focus="if (item.resultados.length > 0) item.abierto = true"
                                       autocomplete="off"
                                       required
                                       placeholder="Ej: Paracetamol (busca o escribe nuevo)"
                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />

                                {{-- Spinner --}}
                                <div x-show="item.buscando" class="absolute right-2 top-7">
                                    <svg class="animate-spin w-4 h-4 text-clinic-blue" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                                    </svg>
                                </div>

                                {{-- Resultados --}}
                                <div x-show="item.abierto && item.resultados.length > 0" x-cloak
                                     class="absolute z-20 left-0 right-0 mt-1 bg-white border border-gray-200 rounded-xl shadow-lg max-h-48 overflow-y-auto">
                                    <template x-for="med in item.resultados" :key="med.id">
                                        <button type="button" @click="seleccionarMedicamento(index, med)"
                                                class="w-full text-left px-4 py-2.5 text-sm hover:bg-blue-50 transition border-b border-gray-50 last:border-0">
                                            <span x-text="med.nombre" class="font-medium text-gray-800"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            {{-- Concentración --}}
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Concentración</label>
                                <input type="text" :name="`items[${index}][concentracion]`"
                                       x-model="item.concentracion"
                                       placeholder="Ej: 500mg"
                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                            </div>

                            {{-- Unidad --}}
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Unidad</label>
                                <select :name="`items[${index}][unidad]`" x-model="item.unidad" required
                                        class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                                    <template x-for="u in unidades" :key="u">
                                        <option :value="u" x-text="u.charAt(0).toUpperCase() + u.slice(1)"></option>
                                    </template>
                                </select>
                            </div>

                            {{-- Laboratorio --}}
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Laboratorio</label>
                                <input type="text" :name="`items[${index}][laboratorio]`"
                                       x-model="item.laboratorio"
                                       placeholder="Ej: Farmindustria"
                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                            </div>

                            {{-- Cantidad --}}
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">
                                    Cantidad (<span x-text="item.unidad"></span>)
                                </label>
                                <input type="number" min="1"
                                       :name="`items[${index}][cantidad]`"
                                       x-model="item.cantidad"
                                       @input="calcularSubtotal(index)"
                                       required
                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                            </div>

                            {{-- Precio compra --}}
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Precio compra unitario (Bs.)</label>
                                <input type="number" step="0.01" min="0"
                                       :name="`items[${index}][precio_compra]`"
                                       x-model="item.precio_compra"
                                       @input="calcularSubtotal(index)"
                                       required
                                       placeholder="0.00"
                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                            </div>

                            {{-- Precio venta --}}
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Precio venta unitario (Bs.)</label>
                                <input type="number" step="0.01" min="0"
                                       :name="`items[${index}][precio_venta]`"
                                       x-model="item.precio_venta"
                                       required
                                       placeholder="0.00"
                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                            </div>

                            {{-- Stock mínimo --}}
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Stock mínimo alerta</label>
                                <input type="number" min="0"
                                       :name="`items[${index}][stock_minimo]`"
                                       x-model="item.stock_minimo"
                                       required
                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                            </div>

                            {{-- Fecha vencimiento --}}
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">
                                    Fecha vencimiento del lote
                                    <span class="text-red-400">*</span>
                                </label>
                                <input type="date"
                                       :name="`items[${index}][fecha_vencimiento]`"
                                       x-model="item.fecha_vencimiento"
                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                            </div>

                            {{-- Número de lote --}}
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">N° de lote del fabricante</label>
                                <input type="text"
                                       :name="`items[${index}][numero_lote]`"
                                       x-model="item.numero_lote"
                                       placeholder="Opcional"
                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                            </div>

                            {{-- Subtotal --}}
                            <div class="flex items-end">
                                <div class="bg-gray-50 border border-gray-100 rounded-lg px-4 py-2.5 w-full">
                                    <p class="text-xs text-gray-400 mb-0.5">Subtotal</p>
                                    <p class="font-bold text-gray-800">
                                        Bs. <span x-text="parseFloat(item.subtotal || 0).toFixed(2)"></span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                <button type="button" @click="agregarItem()"
                        class="inline-flex items-center gap-2 text-sm font-medium text-clinic-blue hover:text-blue-700 transition mt-1">
                    <x-heroicon-o-plus-circle class="w-5 h-5" />
                    Agregar otro medicamento
                </button>
            </div>

            {{-- Total --}}
            <div class="bg-clinic-softgreen border border-green-200 rounded-2xl p-5 flex items-center justify-between flex-wrap gap-4">
                <div>
                    <p class="text-sm text-gray-500">Total de la compra</p>
                    <p class="text-2xl font-bold text-gray-900">
                        Bs. <span x-text="parseFloat(total).toFixed(2)"></span>
                    </p>
                </div>
                <button type="submit"
                        class="px-6 py-3 rounded-xl bg-clinic-blue text-white font-semibold text-sm hover:bg-blue-600 transition shadow-lg shadow-blue-200">
                    Registrar Compra
                </button>
            </div>
        </form>
    </div>
</x-app-layout>