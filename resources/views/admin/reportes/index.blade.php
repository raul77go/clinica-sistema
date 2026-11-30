<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-800">Centro de Reportes</h1>
                <p class="text-sm text-gray-500">Análisis interactivo para toma de decisiones</p>
            </div>
        </div>
    </x-slot>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    @endpush

    @push('styles')
        <style>
            @media print {
                body * {
                    visibility: hidden;
                }

                #contenedorReporte,
                #contenedorReporte * {
                    visibility: visible;
                }

                #contenedorReporte {
                    position: absolute;
                    left: 0;
                    top: 0;
                    width: 100%;
                }

                .no-imprimir {
                    display: none !important;
                }
            }
        </style>
    @endpush

    <div x-data="reportes()" x-init="init()">

        {{-- Panel de control --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-5">
            <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                {{-- Módulo --}}
                <div class="lg:col-span-1" x-data="{ abierto: false }">
                    <label class="block text-xs font-medium text-gray-500 mb-1">
                        Módulo de reporte
                    </label>

                    <!-- Botón -->
                    <button type="button" @click="abierto = !abierto" @click.away="abierto = false"
                        class="w-full flex items-center justify-between rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm hover:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">

                        <div class="flex items-center gap-2">

                            <!-- Icono según módulo -->
                            <template x-if="modulo=='citas'">
                                <x-heroicon-o-clipboard-document-list class="w-5 h-5 text-blue-600" />
                            </template>

                            <template x-if="modulo=='ingresos'">
                                <x-heroicon-o-banknotes class="w-5 h-5 text-green-600" />
                            </template>

                            <template x-if="modulo=='pacientes'">
                                <x-heroicon-o-users class="w-5 h-5 text-indigo-600" />
                            </template>

                            <template x-if="modulo=='productividad'">
                                <x-heroicon-o-user-group class="w-5 h-5 text-purple-600" />
                            </template>

                            <template x-if="modulo=='inventario'">
                                <x-heroicon-o-beaker class="w-5 h-5 text-pink-600" />
                            </template>

                            <template x-if="modulo=='ocupacion'">
                                <x-heroicon-o-chart-bar class="w-5 h-5 text-orange-600" />
                            </template>

                            <template x-if="modulo=='cancelaciones'">
                                <x-heroicon-o-x-circle class="w-5 h-5 text-red-600" />
                            </template>

                            <template x-if="modulo=='retencion'">
                                <x-heroicon-o-arrow-path class="w-5 h-5 text-cyan-600" />
                            </template>

                            <!-- Texto -->
                            <span
                                x-text="{
                citas:'Citas médicas',
                ingresos:'Ingresos',
                pacientes:'Pacientes',
                productividad:'Productividad médicos',
                inventario:'Inventario / Farmacia',
                ocupacion:'Tasa de ocupación',
                cancelaciones:'Análisis de cancelaciones',
                retencion:'Retención de pacientes'
            }[modulo]"></span>

                        </div>

                        <x-heroicon-o-chevron-down class="w-5 h-5 text-gray-500" />
                    </button>

                    <!-- Menú -->
                    <div x-show="abierto" x-transition
                        class="absolute z-50 mt-1 w-full rounded-lg border border-gray-200 bg-white shadow-lg">

                        <!-- Citas -->
                        <button @click="modulo='citas'; cargarDatos(); abierto=false"
                            class="flex w-full items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100">
                            <x-heroicon-o-clipboard-document-list class="w-5 h-5 text-blue-600" />
                            Citas médicas
                        </button>

                        <!-- Ingresos -->
                        <button @click="modulo='ingresos'; cargarDatos(); abierto=false"
                            class="flex w-full items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100">
                            <x-heroicon-o-banknotes class="w-5 h-5 text-green-600" />
                            Ingresos
                        </button>

                        <!-- Pacientes -->
                        <button @click="modulo='pacientes'; cargarDatos(); abierto=false"
                            class="flex w-full items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100">
                            <x-heroicon-o-users class="w-5 h-5 text-indigo-600" />
                            Pacientes
                        </button>

                        <!-- Productividad -->
                        <button @click="modulo='productividad'; cargarDatos(); abierto=false"
                            class="flex w-full items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100">
                            <x-heroicon-o-user-group class="w-5 h-5 text-purple-600" />
                            Productividad médicos
                        </button>

                        <!-- Inventario -->
                        <button @click="modulo='inventario'; cargarDatos(); abierto=false"
                            class="flex w-full items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100">
                            <x-heroicon-o-beaker class="w-5 h-5 text-pink-600" />
                            Inventario / Farmacia
                        </button>

                        <!-- Ocupación -->
                        <button @click="modulo='ocupacion'; cargarDatos(); abierto=false"
                            class="flex w-full items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100">
                            <x-heroicon-o-chart-bar class="w-5 h-5 text-orange-600" />
                            Tasa de ocupación
                        </button>

                        <!-- Cancelaciones -->
                        <button @click="modulo='cancelaciones'; cargarDatos(); abierto=false"
                            class="flex w-full items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100">
                            <x-heroicon-o-x-circle class="w-5 h-5 text-red-600" />
                            Análisis de cancelaciones
                        </button>

                        <!-- Retención -->
                        <button @click="modulo='retencion'; cargarDatos(); abierto=false"
                            class="flex w-full items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100">
                            <x-heroicon-o-arrow-path class="w-5 h-5 text-cyan-600" />
                            Retención de pacientes
                        </button>

                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Período rápido</label>
                    <select @change="aplicarPeriodo($event.target.value)"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                        <option value="">Personalizado</option>
                        <option value="hoy">Hoy</option>
                        <option value="semana">Esta semana</option>
                        <option value="mes">Este mes</option>
                        <option value="mes_anterior">Mes anterior</option>
                        <option value="trimestre">Este trimestre</option>
                        <option value="anio">Este año</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Desde</label>
                    <input type="date" x-model="desde"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Hasta</label>
                    <input type="date" x-model="hasta"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Agrupación</label>
                    <div class="flex gap-2">
                        <select x-model="agrupacion"
                            class="flex-1 rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                            <option value="dia">Por día</option>
                            <option value="semana">Por semana</option>
                            <option value="mes">Por mes</option>
                            <option value="anio">Por año</option>
                        </select>
                        <button @click="cargarDatos()"
                            class="px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition flex-shrink-0">
                            <span x-show="!cargando">↺</span>
                            <svg x-show="cargando" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-2 mt-4 no-imprimir" x-show="!cargando && datos">
                <button @click="abrirPdf()"
                    class="flex items-center gap-1.5 px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                    <x-heroicon-o-arrow-down-tray class="w-4 h-4" />
                    Descargar PDF
                </button>
            </div>
        </div>

        {{-- Cargando --}}
        <div x-show="cargando" class="text-center py-20">
            <svg class="animate-spin w-10 h-10 text-clinic-blue mx-auto mb-3" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                    stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
            </svg>
            <p class="text-gray-400 text-sm">Generando reporte...</p>
        </div>

        <div id="contenedorReporte" x-show="!cargando && datos" x-cloak class="space-y-5">

            {{-- Encabezado solo visible en impresión/PDF --}}
            <div class="hidden print:block mb-2">
                <h2 class="text-lg font-bold text-gray-900" x-text="tituloModulo()"></h2>
                <p class="text-xs text-gray-500" x-text="desde + ' al ' + hasta"></p>
            </div>

            {{-- KPIs en fila completa --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                <template x-for="(valor, clave) in datos?.resumen" :key="clave">
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
                        <p class="text-xs text-gray-400 mb-1" x-text="formatearClave(clave)"></p>
                        <p class="text-2xl font-bold text-gray-900" x-text="formatearValor(clave, valor)"></p>
                        <p class="text-xs mt-1" :class="colorKpi(clave, valor)" x-text="descripcionKpi(clave, valor)">
                        </p>
                    </div>
                </template>
            </div>

            {{-- Gráfica 1: Tendencia — columna completa --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6" x-show="datos?.tendencia">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-bold text-gray-800 text-lg" x-text="tituloGrafica('tendencia')"></h3>
                        <p class="text-xs text-gray-400 mt-0.5" x-text="subtituloGrafica('tendencia')"></p>
                    </div>
                    <div class="flex gap-2" x-show="datos?.tendencia?.consultas !== undefined">
                        <span class="flex items-center gap-1 text-xs text-gray-500">
                            <span class="w-3 h-3 rounded-full bg-blue-500 inline-block"></span> Consultas
                        </span>
                        <span class="flex items-center gap-1 text-xs text-gray-500">
                            <span class="w-3 h-3 rounded-full bg-green-500 inline-block"></span> Medicamentos
                        </span>
                    </div>
                </div>
                <canvas id="graficaTendencia" height="80"></canvas>
            </div>

            {{-- Gráfica 2: Distribución — columna completa --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6"
                x-show="datos?.por_estado || datos?.por_genero || datos?.por_tipo || datos?.por_metodo || datos?.distribucion">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-bold text-gray-800 text-lg" x-text="tituloGrafica('distribucion')"></h3>
                        <p class="text-xs text-gray-400 mt-0.5" x-text="subtituloGrafica('distribucion')"></p>
                    </div>
                </div>
                <div class="flex items-center justify-center">
                    <div style="max-width: 400px; width: 100%;">
                        <canvas id="graficaDistribucion" height="150"></canvas>
                    </div>
                </div>
            </div>

            {{-- Gráfica 3: Por categoría — columna completa --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6"
                x-show="datos?.por_especialidad || datos?.ranking_consultas || datos?.mas_vendidos || datos?.grafico || datos?.por_edad || (modulo === 'ingresos' && datos?.resumen)">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-bold text-gray-800 text-lg" x-text="tituloGrafica('categoria')"></h3>
                        <p class="text-xs text-gray-400 mt-0.5" x-text="subtituloGrafica('categoria')"></p>
                    </div>
                </div>
                <canvas id="graficaCategoria" height="80"></canvas>
            </div>

            {{-- Gráfica 4: Secundaria — columna completa --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6"
                x-show="datos?.por_medico || datos?.ranking_ingresos || datos?.por_sangre || datos?.especialidades_retencion || datos?.mas_vendidos?.ingresos">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-bold text-gray-800 text-lg" x-text="tituloGrafica('secundaria')"></h3>
                        <p class="text-xs text-gray-400 mt-0.5" x-text="subtituloGrafica('secundaria')"></p>
                    </div>
                </div>
                <canvas id="graficaSecundaria" height="80"></canvas>
            </div>

            {{-- Tabla de detalle — columna completa --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden"
                x-show="datos?.medicos || datos?.stock_critico || datos?.por_vencer">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h3 class="font-bold text-gray-800 text-lg" x-text="tituloGrafica('tabla')"></h3>
                </div>

                {{-- Tabla médicos --}}
                <div x-show="datos?.medicos" class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-500 text-left">
                            <tr>
                                <th class="px-6 py-3 font-medium">Médico</th>
                                <th class="px-6 py-3 font-medium">Especialidad</th>
                                <th class="px-6 py-3 font-medium text-center">Total citas</th>
                                <th class="px-6 py-3 font-medium text-center">Atendidas</th>
                                <th class="px-6 py-3 font-medium text-center">Canceladas</th>
                                <th class="px-6 py-3 font-medium text-center">No asistió</th>
                                <th class="px-6 py-3 font-medium text-center">Tasa asistencia</th>
                                <th class="px-6 py-3 font-medium text-right">Ingresos generados</th>
                                <th class="px-6 py-3 font-medium text-center">Espera prom.</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <template x-for="medico in datos?.medicos" :key="medico.nombre">
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium text-gray-800" x-text="medico.nombre"></td>
                                    <td class="px-6 py-4 text-gray-500" x-text="medico.especialidad"></td>
                                    <td class="px-6 py-4 text-center text-gray-700" x-text="medico.total_citas"></td>
                                    <td class="px-6 py-4 text-center font-medium text-clinic-green"
                                        x-text="medico.atendidas"></td>
                                    <td class="px-6 py-4 text-center text-red-500" x-text="medico.canceladas"></td>
                                    <td class="px-6 py-4 text-center text-gray-400" x-text="medico.no_asistio"></td>
                                    <td class="px-6 py-4 text-center">
                                        <span
                                            :class="medico.tasa_asistencia >= 80 ? 'text-clinic-green bg-green-50' : (medico
                                                .tasa_asistencia >= 60 ? 'text-amber-600 bg-amber-50' :
                                                'text-red-500 bg-red-50')"
                                            class="px-2 py-1 rounded-full text-xs font-bold"
                                            x-text="medico.tasa_asistencia + '%'"></span>
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold text-gray-800"
                                        x-text="'Bs. ' + medico.ingresos.toFixed(2)"></td>
                                    <td class="px-6 py-4 text-center text-gray-500"
                                        x-text="medico.tiempo_promedio_espera + ' días'"></td>
                                </tr>
                            </template>
                        </tbody>
                        <tfoot x-show="datos?.medicos?.length > 1" class="bg-gray-50 font-bold text-sm">
                            <tr>
                                <td colspan="2" class="px-6 py-3 text-gray-600">TOTALES</td>
                                <td class="px-6 py-3 text-center"
                                    x-text="datos?.medicos?.reduce((s,m) => s + m.total_citas, 0)"></td>
                                <td class="px-6 py-3 text-center text-clinic-green"
                                    x-text="datos?.medicos?.reduce((s,m) => s + m.atendidas, 0)"></td>
                                <td class="px-6 py-3 text-center text-red-500"
                                    x-text="datos?.medicos?.reduce((s,m) => s + m.canceladas, 0)"></td>
                                <td class="px-6 py-3 text-center text-gray-400"
                                    x-text="datos?.medicos?.reduce((s,m) => s + m.no_asistio, 0)"></td>
                                <td class="px-6 py-3 text-center">—</td>
                                <td class="px-6 py-3 text-right text-clinic-blue"
                                    x-text="'Bs. ' + datos?.medicos?.reduce((s,m) => s + m.ingresos, 0).toFixed(2)">
                                </td>
                                <td class="px-6 py-3 text-center">—</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Stock crítico --}}
                <div x-show="datos?.stock_critico?.length > 0" class="overflow-x-auto">
                    <div class="px-6 py-3 bg-red-50 border-b border-red-100 flex items-center gap-2">
                        <span class="text-red-500 font-bold text-sm">⚠ Medicamentos con stock bajo del mínimo
                            establecido</span>
                    </div>
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-500 text-left">
                            <tr>
                                <th class="px-6 py-3 font-medium">Medicamento</th>
                                <th class="px-6 py-3 font-medium text-center">Stock actual</th>
                                <th class="px-6 py-3 font-medium text-center">Stock mínimo</th>
                                <th class="px-6 py-3 font-medium text-center">Déficit</th>
                                <th class="px-6 py-3 font-medium">Acción recomendada</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <template x-for="med in datos?.stock_critico" :key="med.nombre">
                                <tr class="hover:bg-red-50">
                                    <td class="px-6 py-4 font-medium text-gray-800" x-text="med.nombre"></td>
                                    <td class="px-6 py-4 text-center font-bold text-red-500" x-text="med.stock"></td>
                                    <td class="px-6 py-4 text-center text-gray-600" x-text="med.minimo"></td>
                                    <td class="px-6 py-4 text-center font-bold text-red-600"
                                        x-text="(med.minimo - med.stock) + ' unidades'"></td>
                                    <td class="px-6 py-4 text-amber-600 text-xs">Realizar compra urgente</td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                {{-- Por vencer --}}
                <div x-show="datos?.por_vencer?.length > 0" class="overflow-x-auto">
                    <div
                        class="px-6 py-3 bg-amber-50 border-b border-amber-100 border-t border-amber-100 flex items-center gap-2">
                        <span class="text-amber-600 font-bold text-sm">⏰ Medicamentos próximos a vencer (30 días) —
                            Priorizar despacho FIFO</span>
                    </div>
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-500 text-left">
                            <tr>
                                <th class="px-6 py-3 font-medium">Medicamento</th>
                                <th class="px-6 py-3 font-medium text-center">Stock disponible</th>
                                <th class="px-6 py-3 font-medium text-center">Fecha vencimiento</th>
                                <th class="px-6 py-3 font-medium text-center">Días restantes</th>
                                <th class="px-6 py-3 font-medium">Acción recomendada</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <template x-for="med in datos?.por_vencer" :key="med.nombre + med.vence">
                                <tr class="hover:bg-amber-50">
                                    <td class="px-6 py-4 font-medium text-gray-800" x-text="med.nombre"></td>
                                    <td class="px-6 py-4 text-center text-gray-700" x-text="med.stock"></td>
                                    <td class="px-6 py-4 text-center font-medium text-amber-600" x-text="med.vence">
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span
                                            :class="med.dias <= 7 ? 'text-red-600 bg-red-50 font-bold' :
                                                'text-amber-600 bg-amber-50'"
                                            class="px-2 py-1 rounded-full text-xs" x-text="med.dias + ' días'"></span>
                                    </td>
                                    <td class="px-6 py-4 text-xs"
                                        :class="med.dias <= 7 ? 'text-red-600 font-bold' : 'text-amber-600'"
                                        x-text="med.dias <= 7 ? 'Despachar inmediatamente (CRÍTICO)' : 'Priorizar en despacho FIFO'">
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Sin datos --}}
        <div x-show="!cargando && !datos"
            class="bg-white rounded-2xl border border-gray-100 p-16 text-center shadow-sm">
            <x-heroicon-o-chart-bar class="w-16 h-16 text-gray-200 mx-auto mb-4" />
            <p class="text-gray-500">Selecciona un módulo y un rango de fechas para generar el reporte.</p>
        </div>
    </div>

    @push('scripts')
        <script>
            function reportes() {
                return {
                    modulo: 'citas',
                    desde: new Date(new Date().getFullYear(), new Date().getMonth(), 1).toISOString().split('T')[0],
                    hasta: new Date().toISOString().split('T')[0],
                    agrupacion: 'dia',
                    cargando: false,
                    datos: null,
                    graficas: {},

                    init() {
                        this.cargarDatos();
                    },

                    aplicarPeriodo(periodo) {
                        const hoy = new Date();
                        switch (periodo) {
                            case 'hoy':
                                this.desde = this.hasta = hoy.toISOString().split('T')[0];
                                this.agrupacion = 'dia';
                                break;
                            case 'semana':
                                const lunes = new Date(hoy);
                                lunes.setDate(hoy.getDate() - hoy.getDay() + 1);
                                this.desde = lunes.toISOString().split('T')[0];
                                this.hasta = hoy.toISOString().split('T')[0];
                                this.agrupacion = 'dia';
                                break;
                            case 'mes':
                                this.desde = new Date(hoy.getFullYear(), hoy.getMonth(), 1).toISOString().split('T')[0];
                                this.hasta = hoy.toISOString().split('T')[0];
                                this.agrupacion = 'dia';
                                break;
                            case 'mes_anterior':
                                this.desde = new Date(hoy.getFullYear(), hoy.getMonth() - 1, 1).toISOString().split('T')[0];
                                this.hasta = new Date(hoy.getFullYear(), hoy.getMonth(), 0).toISOString().split('T')[0];
                                this.agrupacion = 'dia';
                                break;
                            case 'trimestre':
                                const mesInicio = Math.floor(hoy.getMonth() / 3) * 3;
                                this.desde = new Date(hoy.getFullYear(), mesInicio, 1).toISOString().split('T')[0];
                                this.hasta = hoy.toISOString().split('T')[0];
                                this.agrupacion = 'mes';
                                break;
                            case 'anio':
                                this.desde = new Date(hoy.getFullYear(), 0, 1).toISOString().split('T')[0];
                                this.hasta = hoy.toISOString().split('T')[0];
                                this.agrupacion = 'mes';
                                break;
                        }
                        if (periodo) this.cargarDatos();
                    },

                    async cargarDatos() {
                        this.cargando = true;
                        this.datos = null;
                        this.destruirGraficas();

                        try {
                            const res = await fetch(
                                `{{ route('admin.reportes.citas') }}?modulo=${this.modulo}&desde=${this.desde}&hasta=${this.hasta}&agrupacion=${this.agrupacion}`
                            );
                            this.datos = await res.json();
                            await this.$nextTick();
                            this.renderizarGraficas();
                        } catch (e) {
                            console.error('Error cargando datos:', e);
                        } finally {
                            this.cargando = false;
                        }
                    },

                    destruirGraficas() {
                        Object.values(this.graficas).forEach(g => g?.destroy());
                        this.graficas = {};
                    },

                    tituloModulo() {
                        const nombres = {
                            citas: 'Reporte de Citas Médicas',
                            ingresos: 'Reporte de Ingresos',
                            pacientes: 'Reporte de Pacientes',
                            productividad: 'Reporte de Productividad Médica',
                            inventario: 'Reporte de Inventario / Farmacia',
                            ocupacion: 'Reporte de Tasa de Ocupación',
                            cancelaciones: 'Reporte de Análisis de Cancelaciones',
                            retencion: 'Reporte de Retención de Pacientes',
                        };
                        return nombres[this.modulo] ?? 'Reporte';
                    },

                    abrirPdf() {

                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = "{{ route('admin.reportes.exportar-pdf') }}";
                        form.target = "_blank";

                        // CSRF
                        let csrf = document.createElement('input');
                        csrf.type = 'hidden';
                        csrf.name = '_token';
                        csrf.value = "{{ csrf_token() }}";
                        form.appendChild(csrf);

                        // Parámetros
                        [
                            ['modulo', this.modulo],
                            ['desde', this.desde],
                            ['hasta', this.hasta],
                            ['agrupacion', this.agrupacion]
                        ].forEach(([k, v]) => {
                            let i = document.createElement('input');
                            i.type = 'hidden';
                            i.name = k;
                            i.value = v;
                            form.appendChild(i);
                        });

                        // Gráficos
                        Object.keys(this.graficas).forEach(nombre => {

                            if (this.graficas[nombre]) {

                                let i = document.createElement('input');
                                i.type = 'hidden';
                                i.name = 'graficos[' + nombre + ']';
                                i.value = this.graficas[nombre].toBase64Image();

                                form.appendChild(i);

                            }

                        });

                        document.body.appendChild(form);

                        form.submit();

                        document.body.removeChild(form);

                    },
                    
                    renderizarGraficas() {
                        const C = {
                            azul: '#3B82F6',
                            verde: '#10B981',
                            ambar: '#F59E0B',
                            rojo: '#EF4444',
                            morado: '#8B5CF6',
                            cielo: '#0EA5E9',
                            gris: '#6B7280',
                            rosado: '#EC4899',
                            naranja: '#F97316',
                            lima: '#84CC16',
                        };
                        const paleta = Object.values(C);

                        const opcionesBase = {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    callbacks: {
                                        label: (ctx) => {
                                            const val = ctx.parsed.y ?? ctx.parsed;
                                            const esMonetario = ['ingresos'].includes(this.modulo);
                                            return esMonetario ? ` Bs. ${val.toFixed(2)}` : ` ${val}`;
                                        }
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    grid: {
                                        color: '#f3f4f6'
                                    }
                                },
                                x: {
                                    grid: {
                                        display: false
                                    }
                                }
                            }
                        };

                        // Gráfica 1: Tendencia (líneas)
                        if (this.datos?.tendencia) {
                            const ctx = document.getElementById('graficaTendencia');
                            if (ctx) {
                                const d = this.datos.tendencia;
                                const tieneDosSeries = d.consultas !== undefined;
                                const datasets = tieneDosSeries ? [{
                                        label: 'Consultas',
                                        data: d.consultas,
                                        borderColor: C.azul,
                                        backgroundColor: C.azul + '15',
                                        tension: 0.4,
                                        fill: true,
                                        pointRadius: 4,
                                        pointBackgroundColor: C.azul
                                    },
                                    {
                                        label: 'Medicamentos',
                                        data: d.medicamentos,
                                        borderColor: C.verde,
                                        backgroundColor: C.verde + '15',
                                        tension: 0.4,
                                        fill: true,
                                        pointRadius: 4,
                                        pointBackgroundColor: C.verde
                                    },
                                ] : [{
                                    label: 'Total',
                                    data: d.data,
                                    borderColor: C.azul,
                                    backgroundColor: C.azul + '15',
                                    tension: 0.4,
                                    fill: true,
                                    pointRadius: 4,
                                    pointBackgroundColor: C.azul
                                }];

                                this.graficas.tendencia = new Chart(ctx, {
                                    type: 'line',
                                    data: {
                                        labels: d.labels,
                                        datasets
                                    },
                                    options: {
                                        ...opcionesBase,
                                        plugins: {
                                            ...opcionesBase.plugins,
                                            legend: {
                                                display: tieneDosSeries,
                                                position: 'top'
                                            }
                                        }
                                    }
                                });
                            }
                        }

                        // Gráfica 2: Distribución (dona)
                        const distData = this.datos?.por_estado || this.datos?.por_genero || this.datos?.por_tipo || this.datos
                            ?.por_metodo || this.datos?.distribucion;
                        if (distData) {
                            const ctx = document.getElementById('graficaDistribucion');
                            if (ctx) {
                                this.graficas.distribucion = new Chart(ctx, {
                                    type: 'doughnut',
                                    data: {
                                        labels: distData.labels,
                                        datasets: [{
                                            data: distData.data,
                                            backgroundColor: paleta.slice(0, distData.data.length),
                                            borderWidth: 3,
                                            borderColor: '#fff',
                                            hoverOffset: 8,
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        cutout: '65%',
                                        plugins: {
                                            legend: {
                                                position: 'right',
                                                labels: {
                                                    padding: 15,
                                                    usePointStyle: true
                                                }
                                            },
                                            tooltip: {
                                                callbacks: {
                                                    label: (ctx) =>
                                                        ` ${ctx.label}: ${ctx.parsed} (${((ctx.parsed / ctx.dataset.data.reduce((a,b)=>a+b,0))*100).toFixed(1)}%)`
                                                }
                                            }
                                        }
                                    }
                                });
                            }
                        }

                        // Gráfica 3: Categoría (barras horizontales)
                        const catData = this.datos?.por_especialidad || this.datos?.ranking_consultas ||
                            (this.datos?.mas_vendidos ? {
                                labels: this.datos.mas_vendidos.labels,
                                data: this.datos.mas_vendidos.cantidades
                            } : null) ||
                            this.datos?.grafico || this.datos?.por_edad ||
                            (this.modulo === 'ingresos' && this.datos?.resumen ? {
                                    labels: ['Consultas', 'Medicamentos'],
                                    data: [this.datos.resumen.consultas, this.datos.resumen.medicamentos]
                                } :
                                null);

                        if (catData) {
                            const ctx = document.getElementById('graficaCategoria');
                            if (ctx) {
                                const isOcupacion = this.datos?.grafico?.ocupacion;
                                const esMonetarioCategoria = this.modulo === 'ingresos';
                                this.graficas.categoria = new Chart(ctx, {
                                    type: 'bar',
                                    data: {
                                        labels: catData.labels,
                                        datasets: isOcupacion ? [{
                                                label: 'Ocupado %',
                                                data: catData.ocupacion,
                                                backgroundColor: C.azul + 'CC',
                                                borderRadius: 4
                                            },
                                            {
                                                label: 'Disponible %',
                                                data: catData.disponible,
                                                backgroundColor: C.verde + 'CC',
                                                borderRadius: 4
                                            },
                                        ] : [{
                                            label: esMonetarioCategoria ? 'Ingresos (Bs.)' : 'Total',
                                            data: catData.data,
                                            backgroundColor: paleta.map(c => c + 'CC'),
                                            borderRadius: 4,
                                        }]
                                    },
                                    options: {
                                        indexAxis: 'y',
                                        responsive: true,
                                        plugins: {
                                            legend: {
                                                display: !!isOcupacion,
                                                position: 'top'
                                            },
                                            tooltip: {
                                                callbacks: {
                                                    label: (ctx) => {
                                                        if (isOcupacion) return ` ${ctx.parsed.x}%`;
                                                        if (esMonetarioCategoria)
                                                            return ` Bs. ${ctx.parsed.x.toFixed(2)}`;
                                                        return ` ${ctx.parsed.x}`;
                                                    }
                                                }
                                            }
                                        },
                                        scales: {
                                            x: {
                                                beginAtZero: true,
                                                stacked: !!isOcupacion,
                                                grid: {
                                                    color: '#f3f4f6'
                                                }
                                            },
                                            y: {
                                                stacked: !!isOcupacion,
                                                grid: {
                                                    display: false
                                                }
                                            }
                                        }
                                    }
                                });
                            }
                        }

                        // Gráfica 4: Secundaria
                        const secData = this.datos?.por_medico || this.datos?.ranking_ingresos || this.datos?.por_sangre || this
                            .datos?.especialidades_retencion ||
                            (this.datos?.mas_vendidos?.ingresos ? {
                                labels: this.datos.mas_vendidos.labels,
                                data: this.datos.mas_vendidos.ingresos
                            } : null);
                        if (secData) {
                            const ctx = document.getElementById('graficaSecundaria');
                            if (ctx) {
                                const esMonetario = !!this.datos?.ranking_ingresos || !!this.datos?.mas_vendidos?.ingresos;
                                this.graficas.secundaria = new Chart(ctx, {
                                    type: 'bar',
                                    data: {
                                        labels: secData.labels,
                                        datasets: [{
                                            label: esMonetario ? 'Ingresos (Bs.)' : 'Total',
                                            data: secData.data,
                                            backgroundColor: C.morado + 'CC',
                                            borderRadius: 4,
                                        }]
                                    },
                                    options: {
                                        indexAxis: 'y',
                                        responsive: true,
                                        plugins: {
                                            legend: {
                                                display: false
                                            },
                                            tooltip: {
                                                callbacks: {
                                                    label: (ctx) => esMonetario ? ` Bs. ${ctx.parsed.x.toFixed(2)}` :
                                                        ` ${ctx.parsed.x}`
                                                }
                                            }
                                        },
                                        scales: {
                                            x: {
                                                beginAtZero: true,
                                                grid: {
                                                    color: '#f3f4f6'
                                                }
                                            },
                                            y: {
                                                grid: {
                                                    display: false
                                                }
                                            }
                                        }
                                    }
                                });
                            }
                        }
                    },

                    tituloGrafica(tipo) {
                        const titulos = {
                            citas: {
                                tendencia: 'Evolución de citas en el período',
                                distribucion: 'Distribución por estado de cita',
                                categoria: 'Citas por especialidad médica',
                                secundaria: 'Citas por médico',
                                tabla: ''
                            },
                            ingresos: {
                                tendencia: 'Ingresos totales en el tiempo (Bs.)',
                                distribucion: 'Distribución por método de pago',
                                categoria: 'Ingresos: Consultas vs Medicamentos',
                                secundaria: '',
                                tabla: ''
                            },
                            pacientes: {
                                tendencia: 'Nuevos pacientes registrados',
                                distribucion: 'Distribución por género',
                                categoria: 'Pacientes por rango de edad',
                                secundaria: 'Distribución por tipo de sangre',
                                tabla: ''
                            },
                            productividad: {
                                tendencia: '',
                                distribucion: '',
                                categoria: 'Consultas atendidas por médico',
                                secundaria: 'Ingresos generados por médico (Bs.)',
                                tabla: 'Reporte detallado de productividad médica'
                            },
                            inventario: {
                                tendencia: '',
                                distribucion: '',
                                categoria: 'Top 10 medicamentos más despachados',
                                secundaria: 'Monto generado por medicamento (Bs.)',
                                tabla: 'Alertas de inventario — Acción requerida'
                            },
                            ocupacion: {
                                tendencia: '',
                                distribucion: '',
                                categoria: 'Tasa de ocupación por médico (%)',
                                secundaria: '',
                                tabla: ''
                            },
                            cancelaciones: {
                                tendencia: '',
                                distribucion: 'Canceladas vs No asistió',
                                categoria: 'Cancelaciones por especialidad',
                                secundaria: 'Cancelaciones por médico',
                                tabla: ''
                            },
                            retencion: {
                                tendencia: '',
                                distribucion: 'Frecuencia de visitas por paciente',
                                categoria: 'Especialidades con mayor retención',
                                secundaria: '',
                                tabla: ''
                            },
                        };
                        return titulos[this.modulo]?.[tipo] ?? '';
                    },

                    subtituloGrafica(tipo) {
                        const subtitulos = {
                            citas: {
                                tendencia: 'Número de citas registradas agrupadas por período seleccionado',
                                distribucion: 'Proporción de citas según su estado final',
                                categoria: 'Cantidad de citas agendadas por cada especialidad médica',
                                secundaria: 'Citas asignadas a cada médico en el período',
                            },
                            ingresos: {
                                tendencia: 'Monto total cobrado en Bs. agrupado por período',
                                distribucion: 'Porcentaje de pagos en efectivo vs transferencia QR',
                                categoria: 'Comparativo de ingresos por consultas médicas vs medicamentos',
                            },
                            pacientes: {
                                tendencia: 'Pacientes nuevos registrados por período',
                                distribucion: 'Proporción de pacientes por género',
                                categoria: 'Segmentación de pacientes por grupo etario',
                                secundaria: 'Distribución de tipos de sangre en la base de pacientes',
                            },
                            productividad: {
                                categoria: 'Número de consultas efectivamente atendidas por médico',
                                secundaria: 'Total de ingresos en Bs. generados por cada médico',
                                tabla: 'Incluye tasa de asistencia, ingresos y tiempo promedio de espera',
                            },
                            inventario: {
                                categoria: 'Medicamentos con mayor volumen de despacho en el período',
                                secundaria: 'Ingresos generados por la venta de cada medicamento',
                                tabla: 'Medicamentos que requieren atención inmediata',
                            },
                            ocupacion: {
                                categoria: '% de slots de consulta usados vs disponibles según horario asignado',
                            },
                            cancelaciones: {
                                distribucion: 'Proporción entre citas canceladas y pacientes que no asistieron',
                                categoria: 'Especialidades con mayor índice de cancelación',
                                secundaria: 'Médicos con mayor número de cancelaciones/inasistencias',
                            },
                            retencion: {
                                distribucion: 'Pacientes por número de visitas en el período',
                                categoria: 'Especialidades donde los pacientes retornan con mayor frecuencia',
                            },
                        };
                        return subtitulos[this.modulo]?.[tipo] ?? '';
                    },

                    formatearClave(clave) {
                        const nombres = {
                            total: 'Total citas',
                            atendidas: 'Atendidas',
                            canceladas: 'Canceladas',
                            no_asistio: 'No asistió',
                            pendientes: 'Pendientes',
                            consultas: 'Ingresos consultas',
                            medicamentos: 'Ingresos farmacia',
                            efectivo: 'Cobrado efectivo',
                            qr: 'Cobrado QR',
                            transacciones: 'N° transacciones',
                            nuevos: 'Pacientes nuevos',
                            recurrentes: 'Recurrentes',
                            tasa_retencion: 'Tasa de retención',
                            total_pacientes_activos: 'Pacientes activos',
                            una_visita: '1 sola visita',
                            dos_visitas: '2 visitas',
                            tres_mas_visitas: '3+ visitas',
                            total_canceladas: 'Citas canceladas',
                            total_no_asistio: 'No asistieron',
                            tasa_cancelacion: 'Tasa cancelación',
                            anticipacion_promedio: 'Anticipación cancelación',
                            total_medicamentos: 'Medicamentos en catálogo',
                            stock_critico: 'Con stock crítico',
                            por_vencer: 'Por vencer (30 días)',
                            total_compras: 'Total compras',
                            total_ventas: 'Total ventas',
                            margen: 'Margen bruto',
                        };
                        return nombres[clave] ?? clave.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                    },

                    formatearValor(clave, valor) {
                        const monetarios = ['consultas', 'medicamentos', 'efectivo', 'qr', 'total_compras', 'total_ventas',
                            'margen'
                        ];
                        const porcentajes = ['tasa_retencion', 'tasa_cancelacion'];
                        const dias = ['anticipacion_promedio'];
                        if (monetarios.includes(clave) && typeof valor === 'number') return 'Bs. ' + valor.toFixed(2);
                        if (clave === 'total' && typeof valor === 'number' && valor > 0 && ['ingresos'].includes(this.modulo))
                            return 'Bs. ' + valor.toFixed(2);
                        if (porcentajes.includes(clave)) return valor + '%';
                        if (dias.includes(clave)) return valor + ' días';
                        return valor;
                    },

                    colorKpi(clave, valor) {
                        const positivos = ['atendidas', 'total', 'nuevos', 'recurrentes', 'consultas', 'medicamentos',
                            'efectivo', 'qr', 'total_ventas', 'margen'
                        ];
                        const negativos = ['canceladas', 'no_asistio', 'total_canceladas', 'total_no_asistio', 'stock_critico',
                            'por_vencer'
                        ];
                        if (positivos.includes(clave) && valor > 0) return 'text-clinic-green text-xs';
                        if (negativos.includes(clave) && valor > 0) return 'text-red-500 text-xs';
                        return 'text-gray-400 text-xs';
                    },

                    descripcionKpi(clave, valor) {
                        const textos = {
                            atendidas: '✓ consultas completadas',
                            canceladas: '✗ cancelaciones',
                            no_asistio: '✗ inasistencias',
                            pendientes: '⏳ por atender',
                            tasa_retencion: 'de pacientes vuelven',
                            tasa_cancelacion: 'tasa de cancelación',
                            stock_critico: 'requieren compra urgente',
                            por_vencer: 'lotes próximos a vencer',
                            margen: valor >= 0 ? '↑ margen positivo' : '↓ pérdida',
                        };
                        return textos[clave] ?? '';
                    }
                }
            }
        </script>
    @endpush
</x-app-layout>
