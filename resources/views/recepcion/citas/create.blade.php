<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('recepcion.citas.index') }}" class="text-gray-400 hover:text-gray-600">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <div>
                <h1 class="text-xl font-bold text-gray-800">Agendar Cita</h1>
                <p class="text-sm text-gray-500">Registra una cita para un paciente</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-xl mx-auto"
         x-data="{
            pacientes: {{ $pacientes->map(fn($p) => ['id' => $p->id, 'nombre' => $p->nombre_completo.' — CI: '.$p->ci])->values()->toJson() }},
            pacienteId: '{{ old('paciente_id') }}',
            pacienteQuery: '',
            pacienteAbierto: false,

            especialidadId: '{{ old('especialidad_id') }}',
            medicoId: '',
            fecha: '{{ old('fecha') }}',
            horaInicio: '',
            horaFin: '',
            medicos: [],
            slots: [],
            cargandoMedicos: false,
            cargandoSlots: false,

            get pacientesFiltrados() {
                if (!this.pacienteQuery) return this.pacientes.slice(0, 8);
                const q = this.pacienteQuery.toLowerCase();
                return this.pacientes.filter(p => p.nombre.toLowerCase().includes(q)).slice(0, 8);
            },

            seleccionarPaciente(p) {
                this.pacienteId = p.id;
                this.pacienteQuery = p.nombre;
                this.pacienteAbierto = false;
            },

            async cargarMedicos() {
                if (!this.especialidadId) { this.medicos = []; this.medicoId = ''; this.slots = []; return; }
                this.cargandoMedicos = true;
                this.medicos = [];
                this.medicoId = '';
                this.slots = [];
                try {
                    const res = await fetch(`{{ route('recepcion.citas.medicos-por-especialidad') }}?especialidad_id=${this.especialidadId}`);
                    this.medicos = await res.json();
                } catch(e) { console.error(e); }
                this.cargandoMedicos = false;
            },

            async cargarSlots() {
                if (!this.medicoId || !this.fecha) { this.slots = []; return; }
                this.cargandoSlots = true;
                this.slots = [];
                this.horaInicio = '';
                this.horaFin = '';
                try {
                    const res = await fetch(`{{ route('recepcion.citas.horarios-disponibles') }}?medico_id=${this.medicoId}&fecha=${this.fecha}`);
                    this.slots = await res.json();
                } catch(e) { console.error(e); }
                this.cargandoSlots = false;
            },

            seleccionarSlot(slot) {
                this.horaInicio = slot.hora_inicio;
                this.horaFin = slot.hora_fin;
            }
         }">

        <form method="POST" action="{{ route('recepcion.citas.store') }}" class="space-y-5">
            @csrf

            {{-- Paso 1: Paciente (buscador) --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 relative">
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-clinic-blue text-white text-xs flex items-center justify-center">1</span>
                    Paciente
                </h2>

                <input type="text"
                       x-model="pacienteQuery"
                       @focus="pacienteAbierto = true"
                       @input="pacienteId = ''; pacienteAbierto = true"
                       placeholder="Buscar por nombre o CI..."
                       autocomplete="off"
                       class="w-full rounded-xl border-gray-300 focus:border-clinic-blue focus:ring-clinic-blue text-sm" />

                <div x-show="pacienteAbierto && pacientesFiltrados.length > 0" x-cloak
                     @click.outside="pacienteAbierto = false"
                     class="absolute z-10 left-5 right-5 mt-1 bg-white border border-gray-200 rounded-xl shadow-lg max-h-56 overflow-y-auto">
                    <template x-for="p in pacientesFiltrados" :key="p.id">
                        <button type="button" @click="seleccionarPaciente(p)"
                                class="w-full text-left px-4 py-2 text-sm hover:bg-blue-50 transition"
                                x-text="p.nombre"></button>
                    </template>
                </div>

                <input type="hidden" name="paciente_id" :value="pacienteId" />
                <x-input-error :messages="$errors->get('paciente_id')" class="mt-2" />

                <p class="text-xs text-gray-400 mt-2">
                    ¿El paciente no está registrado?
                    <a href="{{ route('recepcion.pacientes.create') }}" class="text-clinic-blue hover:underline">Regístralo aquí</a>
                </p>
            </div>

            {{-- Paso 2: Especialidad --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5" x-show="pacienteId" x-cloak>
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-clinic-blue text-white text-xs flex items-center justify-center">2</span>
                    Especialidad
                </h2>

                <select name="especialidad_id" x-model="especialidadId" @change="cargarMedicos()" required
                        class="w-full rounded-xl border-gray-300 focus:border-clinic-blue focus:ring-clinic-blue text-sm">
                    <option value="">Selecciona una especialidad...</option>
                    @foreach ($especialidades as $especialidad)
                        <option value="{{ $especialidad->id }}">
                            {{ $especialidad->nombre }} — Bs. {{ number_format($especialidad->precio_base, 2) }}
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('especialidad_id')" class="mt-2" />
            </div>

            {{-- Paso 3: Médico --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5" x-show="especialidadId" x-cloak>
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-clinic-blue text-white text-xs flex items-center justify-center">3</span>
                    Médico
                </h2>

                <div x-show="cargandoMedicos" class="text-sm text-gray-400 py-2">Cargando médicos...</div>
                <div x-show="!cargandoMedicos && medicos.length === 0 && especialidadId" class="text-sm text-gray-400 py-2">
                    No hay médicos disponibles para esta especialidad.
                </div>

                <select name="medico_id" x-model="medicoId" @change="cargarSlots()" required
                        x-show="!cargandoMedicos && medicos.length > 0"
                        class="w-full rounded-xl border-gray-300 focus:border-clinic-blue focus:ring-clinic-blue text-sm">
                    <option value="">Selecciona un médico...</option>
                    <template x-for="medico in medicos" :key="medico.id">
                        <option :value="medico.id" x-text="medico.nombre"></option>
                    </template>
                </select>
                <x-input-error :messages="$errors->get('medico_id')" class="mt-2" />
            </div>

            {{-- Paso 4: Fecha --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5" x-show="medicoId" x-cloak>
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-clinic-blue text-white text-xs flex items-center justify-center">4</span>
                    Fecha
                </h2>

                <input type="date" name="fecha" x-model="fecha" @change="cargarSlots()"
                       :min="new Date().toISOString().split('T')[0]" required
                       class="w-full rounded-xl border-gray-300 focus:border-clinic-blue focus:ring-clinic-blue text-sm" />
                <x-input-error :messages="$errors->get('fecha')" class="mt-2" />
            </div>

            {{-- Paso 5: Horario --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5" x-show="medicoId && fecha" x-cloak>
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-clinic-blue text-white text-xs flex items-center justify-center">5</span>
                    Horario disponible
                </h2>

                <div x-show="cargandoSlots" class="text-sm text-gray-400 py-2">Cargando horarios...</div>
                <div x-show="!cargandoSlots && slots.length === 0 && medicoId && fecha" class="text-sm text-amber-600 bg-amber-50 rounded-xl p-3">
                    No hay horarios disponibles para esta fecha.
                </div>

                <div class="grid grid-cols-3 sm:grid-cols-4 gap-2" x-show="!cargandoSlots && slots.length > 0">
                    <template x-for="slot in slots" :key="slot.hora_inicio">
                        <button type="button" @click="seleccionarSlot(slot)"
                                :class="horaInicio === slot.hora_inicio
                                    ? 'bg-clinic-blue text-white border-clinic-blue'
                                    : 'bg-white text-gray-700 border-gray-200 hover:border-clinic-blue hover:text-clinic-blue'"
                                class="border rounded-xl py-2 text-sm font-medium transition">
                            <span x-text="slot.hora_inicio"></span>
                        </button>
                    </template>
                </div>

                <input type="hidden" name="hora_inicio" :value="horaInicio" />
                <input type="hidden" name="hora_fin" :value="horaFin" />
                <x-input-error :messages="$errors->get('hora_inicio')" class="mt-2" />
            </div>

            {{-- Paso 6: Motivo --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5" x-show="horaInicio" x-cloak>
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-clinic-blue text-white text-xs flex items-center justify-center">6</span>
                    Motivo <span class="text-gray-400 font-normal text-sm ml-1">(opcional)</span>
                </h2>
                <textarea name="motivo" rows="2"
                          class="w-full rounded-xl border-gray-300 focus:border-clinic-blue focus:ring-clinic-blue text-sm resize-none">{{ old('motivo') }}</textarea>
            </div>

            <div x-show="horaInicio" x-cloak>
                <button type="submit"
                        class="w-full py-3 rounded-xl bg-clinic-blue text-white font-semibold text-sm hover:bg-blue-600 transition shadow-lg shadow-blue-200">
                    Agendar Cita
                </button>
            </div>
        </form>
    </div>
</x-app-layout>