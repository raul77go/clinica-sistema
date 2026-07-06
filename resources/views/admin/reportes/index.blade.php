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

    <div x-data="reportes()" x-init="init()">

        {{-- Panel de control --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-5">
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

                {{-- Período rápido --}}
                <div class="lg:col-span-1">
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

                {{-- Fecha desde --}}
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Desde</label>
                    <input type="date" x-model="desde"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                </div>

                {{-- Fecha hasta --}}
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Hasta</label>
                    <input type="date" x-model="hasta"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                </div>

                {{-- Agrupación --}}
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
                            <x-heroicon-o-arrow-path class="w-4 h-4" x-show="!cargando" />
                            <svg x-show="cargando" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Acciones --}}
            <div class="flex gap-2 mt-3 pt-3 border-t border-gray-100">
                <a :href="`{{ route('admin.reportes.exportar-pdf', '') }}?modulo=${modulo}&desde=${desde}&hasta=${hasta}&agrupacion=${agrupacion}`"
                    target="_blank"
                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs font-medium hover:bg-red-100 transition">
                    <x-heroicon-o-document-arrow-down class="w-4 h-4" />
                    Exportar PDF
                </a>
            </div>
        </div>

        {{-- Estado de carga --}}
        <div x-show="cargando" class="text-center py-16">
            <svg class="animate-spin w-10 h-10 text-clinic-blue mx-auto mb-3" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                    stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
            </svg>
            <p class="text-gray-400 text-sm">Cargando datos...</p>
        </div>

        {{-- Contenido dinámico --}}
        <div x-show="!cargando && datos" x-cloak>

            {{-- KPIs / Resumen --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-3 mb-5">
                <template x-for="(valor, clave) in datos?.resumen" :key="clave">
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
                        <p class="text-xs text-gray-400 capitalize mb-1" x-text="formatearClave(clave)"></p>
                        <p class="text-xl font-bold text-gray-900" x-text="formatearValor(clave, valor)"></p>
                    </div>
                </template>
            </div>

            {{-- Gráficas principales --}}
            <div class="grid lg:grid-cols-2 gap-5 mb-5">

                {{-- Gráfica 1: Tendencia --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5" x-show="datos?.tendencia">
                    <h3 class="font-bold text-gray-800 mb-4" x-text="tituloGrafica('tendencia')"></h3>
                    <canvas id="graficaTendencia" height="200"></canvas>
                </div>

                {{-- Gráfica 2: Distribución principal --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5"
                    x-show="datos?.por_estado || datos?.por_genero || datos?.por_tipo || datos?.distribucion">
                    <h3 class="font-bold text-gray-800 mb-4" x-text="tituloGrafica('distribucion')"></h3>
                    <canvas id="graficaDistribucion" height="200"></canvas>
                </div>

                {{-- Gráfica 3: Por categoría (especialidad, médico, etc.) --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5"
                    x-show="datos?.por_especialidad || datos?.ranking_consultas || datos?.mas_vendidos || datos?.grafico">
                    <h3 class="font-bold text-gray-800 mb-4" x-text="tituloGrafica('categoria')"></h3>
                    <canvas id="graficaCategoria" height="200"></canvas>
                </div>

                {{-- Gráfica 4: Secundaria --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5"
                    x-show="datos?.por_medico || datos?.ranking_ingresos || datos?.por_edad || datos?.especialidades_retencion">
                    <h3 class="font-bold text-gray-800 mb-4" x-text="tituloGrafica('secundaria')"></h3>
                    <canvas id="graficaSecundaria" height="200"></canvas>
                </div>
            </div>

            {{-- Tabla de detalle --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden"
                x-show="datos?.medicos || datos?.stock_critico || datos?.por_vencer">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800" x-text="tituloGrafica('tabla')"></h3>
                </div>

                {{-- Tabla médicos --}}
                <div x-show="datos?.medicos" class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-500 text-left">
                            <tr>
                                <th class="px-4 py-3 font-medium">Médico</th>
                                <th class="px-4 py-3 font-medium">Especialidad</th>
                                <th class="px-4 py-3 font-medium">Total citas</th>
                                <th class="px-4 py-3 font-medium">Atendidas</th>
                                <th class="px-4 py-3 font-medium">Tasa asistencia</th>
                                <th class="px-4 py-3 font-medium">Ingresos</th>
                                <th class="px-4 py-3 font-medium">Espera prom.</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <template x-for="medico in datos?.medicos" :key="medico.nombre">
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 font-medium text-gray-800" x-text="medico.nombre"></td>
                                    <td class="px-4 py-3 text-gray-500" x-text="medico.especialidad"></td>
                                    <td class="px-4 py-3 text-gray-700" x-text="medico.total_citas"></td>
                                    <td class="px-4 py-3 text-gray-700" x-text="medico.atendidas"></td>
                                    <td class="px-4 py-3">
                                        <span
                                            :class="medico.tasa_asistencia >= 80 ? 'text-clinic-green' : (medico
                                                .tasa_asistencia >= 60 ? 'text-amber-600' : 'text-red-500')"
                                            class="font-bold" x-text="medico.tasa_asistencia + '%'"></span>
                                    </td>
                                    <td class="px-4 py-3 font-bold text-gray-800"
                                        x-text="'Bs. ' + medico.ingresos.toFixed(2)"></td>
                                    <td class="px-4 py-3 text-gray-600"
                                        x-text="medico.tiempo_promedio_espera + ' días'"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                {{-- Tabla stock crítico --}}
                <div x-show="datos?.stock_critico && datos?.stock_critico.length > 0" class="overflow-x-auto">
                    <div class="px-5 py-3 bg-red-50 border-b border-red-100">
                        <p class="text-xs font-bold text-red-600">⚠ Medicamentos con stock bajo</p>
                    </div>
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-500 text-left">
                            <tr>
                                <th class="px-4 py-3 font-medium">Medicamento</th>
                                <th class="px-4 py-3 font-medium">Stock actual</th>
                                <th class="px-4 py-3 font-medium">Stock mínimo</th>
                                <th class="px-4 py-3 font-medium">Déficit</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <template x-for="med in datos?.stock_critico" :key="med.nombre">
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 font-medium text-gray-800" x-text="med.nombre"></td>
                                    <td class="px-4 py-3 font-bold text-red-500" x-text="med.stock"></td>
                                    <td class="px-4 py-3 text-gray-600" x-text="med.minimo"></td>
                                    <td class="px-4 py-3 font-bold text-red-600" x-text="(med.minimo - med.stock)">
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                {{-- Tabla por vencer --}}
                <div x-show="datos?.por_vencer && datos?.por_vencer.length > 0" class="overflow-x-auto">
                    <div class="px-5 py-3 bg-amber-50 border-b border-amber-100">
                        <p class="text-xs font-bold text-amber-600">⏰ Medicamentos próximos a vencer (30 días)</p>
                    </div>
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-500 text-left">
                            <tr>
                                <th class="px-4 py-3 font-medium">Medicamento</th>
                                <th class="px-4 py-3 font-medium">Stock disponible</th>
                                <th class="px-4 py-3 font-medium">Vence</th>
                                <th class="px-4 py-3 font-medium">Días restantes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <template x-for="med in datos?.por_vencer" :key="med.nombre + med.vence">
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 font-medium text-gray-800" x-text="med.nombre"></td>
                                    <td class="px-4 py-3 text-gray-700" x-text="med.stock"></td>
                                    <td class="px-4 py-3 font-medium text-amber-600" x-text="med.vence"></td>
                                    <td class="px-4 py-3">
                                        <span :class="med.dias <= 7 ? 'text-red-600 font-bold' : 'text-amber-600'"
                                            x-text="med.dias + ' días'"></span>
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
            class="bg-white rounded-2xl border border-gray-100 p-10 text-center shadow-sm">
            <x-heroicon-o-chart-bar class="w-12 h-12 text-gray-300 mx-auto mb-3" />
            <p class="text-gray-500 text-sm">Selecciona un módulo y un rango de fechas para ver los reportes.</p>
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
                                const primerDiaMesAnterior = new Date(hoy.getFullYear(), hoy.getMonth() - 1, 1);
                                const ultimoDiaMesAnterior = new Date(hoy.getFullYear(), hoy.getMonth(), 0);
                                this.desde = primerDiaMesAnterior.toISOString().split('T')[0];
                                this.hasta = ultimoDiaMesAnterior.toISOString().split('T')[0];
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

                    renderizarGraficas() {
                        const colores = {
                            azul: '#3B82F6',
                            verde: '#10B981',
                            ambar: '#F59E0B',
                            rojo: '#EF4444',
                            morado: '#8B5CF6',
                            cielo: '#0EA5E9',
                            gris: '#6B7280',
                            rosado: '#EC4899',
                        };
                        const paleta = Object.values(colores);

                        // Gráfica 1: Tendencia (líneas)
                        if (this.datos?.tendencia) {
                            const ctx = document.getElementById('graficaTendencia');
                            if (ctx) {
                                const d = this.datos.tendencia;
                                const datasets = d.consultas !== undefined ?
                                    [{
                                            label: 'Consultas',
                                            data: d.consultas,
                                            borderColor: colores.azul,
                                            backgroundColor: colores.azul + '20',
                                            tension: 0.4,
                                            fill: true
                                        },
                                        {
                                            label: 'Medicamentos',
                                            data: d.medicamentos,
                                            borderColor: colores.verde,
                                            backgroundColor: colores.verde + '20',
                                            tension: 0.4,
                                            fill: true
                                        },
                                    ] :
                                    [{
                                        label: 'Total',
                                        data: d.data,
                                        borderColor: colores.azul,
                                        backgroundColor: colores.azul + '20',
                                        tension: 0.4,
                                        fill: true
                                    }];

                                this.graficas.tendencia = new Chart(ctx, {
                                    type: 'line',
                                    data: {
                                        labels: d.labels,
                                        datasets
                                    },
                                    options: {
                                        responsive: true,
                                        plugins: {
                                            legend: {
                                                display: datasets.length > 1
                                            }
                                        },
                                        scales: {
                                            y: {
                                                beginAtZero: true
                                            }
                                        }
                                    }
                                });
                            }
                        }

                        // Gráfica 2: Distribución (dona)
                        const distData = this.datos?.por_estado || this.datos?.por_genero || this.datos?.por_tipo || this.datos
                            ?.distribucion;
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
                                            borderWidth: 2,
                                            borderColor: '#fff'
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        plugins: {
                                            legend: {
                                                position: 'bottom'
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
                            this.datos?.grafico;
                        if (catData) {
                            const ctx = document.getElementById('graficaCategoria');
                            if (ctx) {
                                const isOcupacion = this.datos?.grafico?.ocupacion;
                                this.graficas.categoria = new Chart(ctx, {
                                    type: 'bar',
                                    data: {
                                        labels: catData.labels,
                                        datasets: isOcupacion ?
                                            [{
                                                    label: 'Ocupado %',
                                                    data: catData.ocupacion,
                                                    backgroundColor: colores.azul + 'CC'
                                                },
                                                {
                                                    label: 'Disponible %',
                                                    data: catData.disponible,
                                                    backgroundColor: colores.verde + 'CC'
                                                },
                                            ] :
                                            [{
                                                label: 'Total',
                                                data: catData.data,
                                                backgroundColor: paleta.map(c => c + 'CC')
                                            }]
                                    },
                                    options: {
                                        indexAxis: 'y',
                                        responsive: true,
                                        plugins: {
                                            legend: {
                                                display: !!isOcupacion
                                            }
                                        },
                                        scales: {
                                            x: {
                                                beginAtZero: true,
                                                stacked: !!isOcupacion
                                            },
                                            y: {
                                                stacked: !!isOcupacion
                                            }
                                        }
                                    }
                                });
                            }
                        }

                        // Gráfica 4: Secundaria (barras)
                        const secData = this.datos?.por_medico || this.datos?.ranking_ingresos || this.datos?.por_edad || this
                            .datos?.especialidades_retencion;
                        if (secData) {
                            const ctx = document.getElementById('graficaSecundaria');
                            if (ctx) {
                                this.graficas.secundaria = new Chart(ctx, {
                                    type: 'bar',
                                    data: {
                                        labels: secData.labels,
                                        datasets: [{
                                            label: 'Total',
                                            data: secData.data,
                                            backgroundColor: colores.morado + 'CC'
                                        }]
                                    },
                                    options: {
                                        indexAxis: 'y',
                                        responsive: true,
                                        plugins: {
                                            legend: {
                                                display: false
                                            }
                                        },
                                        scales: {
                                            x: {
                                                beginAtZero: true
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
                                tendencia: 'Evolución de citas',
                                distribucion: 'Distribución por estado',
                                categoria: 'Citas por especialidad',
                                secundaria: 'Citas por médico',
                                tabla: ''
                            },
                            ingresos: {
                                tendencia: 'Ingresos en el tiempo',
                                distribucion: 'Por método de pago',
                                categoria: 'Consultas vs Medicamentos',
                                secundaria: '',
                                tabla: ''
                            },
                            pacientes: {
                                tendencia: 'Nuevos pacientes',
                                distribucion: 'Por género',
                                categoria: 'Por rango de edad',
                                secundaria: 'Tipo de sangre',
                                tabla: ''
                            },
                            productividad: {
                                tendencia: '',
                                distribucion: '',
                                categoria: 'Consultas por médico',
                                secundaria: 'Ingresos por médico',
                                tabla: 'Detalle de productividad'
                            },
                            inventario: {
                                tendencia: '',
                                distribucion: '',
                                categoria: 'Más despachados',
                                secundaria: '',
                                tabla: 'Alertas de inventario'
                            },
                            ocupacion: {
                                tendencia: '',
                                distribucion: '',
                                categoria: 'Tasa de ocupación por médico',
                                secundaria: '',
                                tabla: ''
                            },
                            cancelaciones: {
                                tendencia: '',
                                distribucion: 'Canceladas vs No asistió',
                                categoria: 'Por especialidad',
                                secundaria: 'Por médico',
                                tabla: ''
                            },
                            retencion: {
                                tendencia: '',
                                distribucion: 'Frecuencia de visitas',
                                categoria: 'Especialidades con más retención',
                                secundaria: '',
                                tabla: ''
                            },
                        };
                        return titulos[this.modulo]?.[tipo] ?? '';
                    },

                    formatearClave(clave) {
                        const nombres = {
                            total: 'Total',
                            atendidas: 'Atendidas',
                            canceladas: 'Canceladas',
                            no_asistio: 'No asistió',
                            pendientes: 'Pendientes',
                            consultas: 'Consultas',
                            medicamentos: 'Medicamentos',
                            efectivo: 'Efectivo',
                            qr: 'QR',
                            transacciones: 'Transacciones',
                            nuevos: 'Nuevos',
                            recurrentes: 'Recurrentes',
                            tasa_retencion: 'Tasa retención',
                            total_pacientes_activos: 'Pacientes activos',
                            una_visita: '1 visita',
                            dos_visitas: '2 visitas',
                            tres_mas_visitas: '3+ visitas',
                            total_canceladas: 'Canceladas',
                            total_no_asistio: 'No asistió',
                            tasa_cancelacion: 'Tasa cancelación',
                            anticipacion_promedio: 'Anticipación prom.',
                            total_medicamentos: 'Medicamentos',
                            stock_critico: 'Stock crítico',
                            por_vencer: 'Por vencer',
                            total_compras: 'Compras',
                            total_ventas: 'Ventas',
                            margen: 'Margen',
                        };
                        return nombres[clave] ?? clave;
                    },

                    formatearValor(clave, valor) {
                        const monetarios = ['total', 'consultas', 'medicamentos', 'efectivo', 'qr', 'total_compras',
                            'total_ventas', 'margen'
                        ];
                        const porcentajes = ['tasa_retencion', 'tasa_cancelacion', 'anticipacion_promedio'];
                        if (monetarios.includes(clave) && typeof valor === 'number' && valor > 100) return 'Bs. ' + valor
                            .toFixed(2);
                        if (porcentajes.includes(clave)) return valor + (clave.includes('promedio') ? ' días' : '%');
                        return valor;
                    }
                }
            }
        </script>
    @endpush
</x-app-layout>
