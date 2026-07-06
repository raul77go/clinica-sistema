<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Agenda Médica</h1>
            <p class="text-sm text-gray-500">Visualiza la disponibilidad y citas de cada médico</p>
        </div>
    </x-slot>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
    @endpush

    <div x-data="agenda()" x-init="init()">

        {{-- Panel de control --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-4">
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3 items-end">

                {{-- Especialidad --}}
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Especialidad</label>
                    <select x-model="especialidadId" @change="filtrarMedicos()"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                        <option value="">Todas las especialidades</option>
                        @foreach ($especialidades as $esp)
                            <option value="{{ $esp->id }}">{{ $esp->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Médico --}}
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Médico</label>
                    <select x-model="medicoId" @change="cargarCalendario()"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                        <option value="">Selecciona un médico...</option>
                        @foreach ($medicos as $medico)
                            <option value="{{ $medico->id }}"
                                    data-especialidad="{{ $medico->especialidad_id }}"
                                    x-show="!especialidadId || especialidadId == '{{ $medico->especialidad_id }}'">
                                {{ $medico->nombre_completo }} — {{ $medico->especialidad->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Acciones --}}
                <div class="flex gap-2">
                    <a href="{{ route('recepcion.citas.create') }}"
                       class="flex-1 text-center px-4 py-2 rounded-lg bg-clinic-blue text-white text-sm font-medium hover:bg-blue-600 transition">
                        + Nueva cita
                    </a>
                    <button @click="verDisponibilidad = !verDisponibilidad"
                            :class="verDisponibilidad ? 'bg-clinic-green text-white' : 'bg-gray-100 text-gray-600'"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition">
                        Slots
                    </button>
                </div>
            </div>

            {{-- Leyenda de estados --}}
            <div class="flex flex-wrap gap-3 mt-3 pt-3 border-t border-gray-100">
                @foreach(['pendiente' => ['#F59E0B', 'Pendiente'], 'confirmada' => ['#3B82F6', 'Confirmada'], 'atendida' => ['#10B981', 'Atendida'], 'no_asistio' => ['#6B7280', 'No asistió']] as $estado => [$color, $label])
                    <span class="flex items-center gap-1.5 text-xs text-gray-600">
                        <span class="w-3 h-3 rounded-full" style="background-color: {{ $color }}"></span>
                        {{ $label }}
                    </span>
                @endforeach
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-4">

            {{-- Calendario --}}
            <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
                <div x-show="!medicoId" class="flex items-center justify-center h-64 text-gray-400">
                    <div class="text-center">
                        <x-heroicon-o-calendar class="w-12 h-12 mx-auto mb-2 text-gray-300" />
                        <p class="text-sm">Selecciona un médico para ver su agenda</p>
                    </div>
                </div>
                <div id="calendario" x-show="medicoId" class="min-h-96"></div>
            </div>

            {{-- Panel derecho --}}
            <div class="space-y-4">

                {{-- Slots disponibles --}}
                <div x-show="verDisponibilidad && medicoId" x-cloak
                     class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
                    <h3 class="font-bold text-gray-800 mb-3">Slots disponibles</h3>

                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Selecciona fecha</label>
                        <input type="date" x-model="fechaSlots"
                               @change="cargarSlots()"
                               :min="new Date().toISOString().split('T')[0]"
                               class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                    </div>

                    <div x-show="cargandoSlots" class="text-center py-4 text-sm text-gray-400">
                        Cargando slots...
                    </div>

                    <div x-show="!cargandoSlots && slots.length === 0 && fechaSlots"
                         class="text-center py-4 text-sm text-amber-600 bg-amber-50 rounded-xl mt-3">
                        No hay disponibilidad para esta fecha.
                    </div>

                    <div class="grid grid-cols-3 gap-2 mt-3" x-show="!cargandoSlots && slots.length > 0">
                        <template x-for="slot in slots" :key="slot.hora_inicio">
                            <a :href="`{{ route('recepcion.citas.create') }}?medico_id=${medicoId}&fecha=${fechaSlots}&hora_inicio=${slot.hora_inicio}&hora_fin=${slot.hora_fin}`"
                               class="text-center py-2 rounded-lg border border-clinic-blue text-clinic-blue text-xs font-medium hover:bg-clinic-blue hover:text-white transition">
                                <span x-text="slot.hora_inicio"></span>
                            </a>
                        </template>
                    </div>
                </div>

                {{-- Detalle del evento seleccionado --}}
                <div x-show="eventoSeleccionado" x-cloak
                     class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
                    <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                        <x-heroicon-o-calendar-days class="w-4 h-4 text-clinic-blue" />
                        Cita seleccionada
                    </h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-400">Paciente</span>
                            <span class="font-medium text-gray-800" x-text="eventoSeleccionado?.title"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Especialidad</span>
                            <span class="text-gray-700" x-text="eventoSeleccionado?.extendedProps?.especialidad"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Estado</span>
                            <span class="text-gray-700" x-text="eventoSeleccionado?.extendedProps?.estado"></span>
                        </div>
                        <div x-show="eventoSeleccionado?.extendedProps?.motivo">
                            <span class="text-gray-400">Motivo</span>
                            <p class="text-gray-700 mt-1" x-text="eventoSeleccionado?.extendedProps?.motivo"></p>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-gray-100">
                        <a :href="`{{ url('recepcion/citas') }}/${eventoSeleccionado?.id}`"
                           class="text-sm text-clinic-blue hover:underline">
                            Ver detalle de la cita →
                        </a>
                    </div>
                </div>

                {{-- Resumen del día --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4"
                     x-show="medicoId">
                    <h3 class="font-bold text-gray-800 mb-3">Hoy</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Total citas</span>
                            <span class="font-bold text-gray-800" x-text="resumenHoy.total"></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Confirmadas</span>
                            <span class="font-bold text-clinic-blue" x-text="resumenHoy.confirmadas"></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Atendidas</span>
                            <span class="font-bold text-clinic-green" x-text="resumenHoy.atendidas"></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Pendientes</span>
                            <span class="font-bold text-amber-500" x-text="resumenHoy.pendientes"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    function agenda() {
        return {
            especialidadId: '',
            medicoId: '',
            fechaSlots: '',
            slots: [],
            cargandoSlots: false,
            verDisponibilidad: false,
            eventoSeleccionado: null,
            calendario: null,
            resumenHoy: { total: 0, confirmadas: 0, atendidas: 0, pendientes: 0 },

            init() {},

            filtrarMedicos() {
                this.medicoId = '';
                this.slots = [];
            },

            cargarCalendario() {
                if (!this.medicoId) return;

                this.eventoSeleccionado = null;

                if (this.calendario) {
                    this.calendario.destroy();
                }

                const self = this;
                const el = document.getElementById('calendario');

                this.calendario = new FullCalendar.Calendar(el, {
                    initialView: 'timeGridWeek',
                    locale: 'es',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay',
                    },
                    buttonText: {
                        today: 'Hoy',
                        month: 'Mes',
                        week: 'Semana',
                        day: 'Día',
                    },
                    slotMinTime: '06:00:00',
                    slotMaxTime: '20:00:00',
                    allDaySlot: false,
                    height: 'auto',
                    events: function(fetchInfo, successCallback, failureCallback) {
                        fetch(`{{ route('recepcion.agenda.eventos') }}?medico_id=${self.medicoId}&start=${fetchInfo.startStr}&end=${fetchInfo.endStr}`)
                            .then(r => r.json())
                            .then(data => {
                                successCallback(data);
                                self.calcularResumenHoy(data);
                            })
                            .catch(failureCallback);
                    },
                    eventClick: function(info) {
                        self.eventoSeleccionado = info.event;
                    },
                    eventDidMount: function(info) {
                        info.el.title = info.event.extendedProps.especialidad + ' — ' + info.event.extendedProps.estado;
                    },
                });

                this.calendario.render();
            },

            calcularResumenHoy(eventos) {
                const hoy = new Date().toISOString().split('T')[0];
                const citasHoy = eventos.filter(e => e.start.startsWith(hoy));
                this.resumenHoy = {
                    total: citasHoy.length,
                    confirmadas: citasHoy.filter(e => e.backgroundColor === '#3B82F6').length,
                    atendidas: citasHoy.filter(e => e.backgroundColor === '#10B981').length,
                    pendientes: citasHoy.filter(e => e.backgroundColor === '#F59E0B').length,
                };
            },

            async cargarSlots() {
                if (!this.medicoId || !this.fechaSlots) return;
                this.cargandoSlots = true;
                this.slots = [];
                try {
                    const res = await fetch(`{{ route('recepcion.agenda.disponibilidad') }}?medico_id=${this.medicoId}&fecha=${this.fechaSlots}`);
                    const data = await res.json();
                    this.slots = data.slots ?? [];
                } catch(e) { console.error(e); }
                this.cargandoSlots = false;
            }
        }
    }
    </script>
    @endpush
</x-app-layout>