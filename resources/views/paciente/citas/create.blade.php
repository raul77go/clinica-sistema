<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('paciente.citas.index') }}" class="text-gray-400 hover:text-gray-600">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <div>
                <h1 class="text-xl font-bold text-gray-800">Solicitar Cita</h1>
                <p class="text-sm text-gray-500">Elige especialidad, médico, fecha y horario</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-xl mx-auto"
         x-data="{
            especialidadId: '',
            medicoId: '',
            fecha: '',
            horaInicio: '',
            horaFin: '',
            medicos: [],
            slots: [],
            cargandoMedicos: false,
            cargandoSlots: false,

            async cargarMedicos() {
                if (!this.especialidadId) { this.medicos = []; this.medicoId = ''; this.slots = []; return; }
                this.cargandoMedicos = true;
                this.medicos = [];
                this.medicoId = '';
                this.slots = [];
                try {
                    const res = await fetch(`{{ route('paciente.citas.medicos-por-especialidad') }}?especialidad_id=${this.especialidadId}`);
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
                    const res = await fetch(`{{ route('paciente.citas.horarios-disponibles') }}?medico_id=${this.medicoId}&fecha=${this.fecha}`);
                    this.slots = await res.json();
                } catch(e) { console.error(e); }
                this.cargandoSlots = false;
            },

            seleccionarSlot(slot) {
                this.horaInicio = slot.hora_inicio;
                this.horaFin = slot.hora_fin;
            }
         }">

        <form method="POST" action="{{ route('paciente.citas.store') }}" class="space-y-5">
            @csrf

            {{-- Paso 1: Especialidad --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-clinic-blue text-white text-xs flex items-center justify-center">1</span>
                    Especialidad
                </h2>

                <select name="especialidad_id" x-model="especialidadId" @change="cargarMedicos()" required
                        class="w-full rounded-xl border-gray-300 focus:border-clinic-blue focus:ring-clinic-blue text-sm">
                    <option value="">Selecciona una especialidad...</option>
                    @foreach ($especialidades as $especialidad)
                        <option value="{{ $especialidad->id }}" @selected(old('especialidad_id') == $especialidad->id)>
                            {{ $especialidad->nombre }} — Bs. {{ number_format($especialidad->precio_base, 2) }}
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('especialidad_id')" class="mt-2" />
            </div>

            {{-- Paso 2: Médico --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5"
                 x-show="especialidadId"
                 x-cloak>
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-clinic-blue text-white text-xs flex items-center justify-center">2</span>
                    Médico
                </h2>

                <div x-show="cargandoMedicos" class="text-sm text-gray-400 flex items-center gap-2 py-2">
                    <svg class="animate-spin w-4 h-4 text-clinic-blue" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    Cargando médicos...
                </div>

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

            {{-- Paso 3: Fecha --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5"
                 x-show="medicoId"
                 x-cloak>
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-clinic-blue text-white text-xs flex items-center justify-center">3</span>
                    Fecha
                </h2>

                <input type="date"
                       name="fecha"
                       x-model="fecha"
                       @change="cargarSlots()"
                       :min="new Date().toISOString().split('T')[0]"
                       required
                       class="w-full rounded-xl border-gray-300 focus:border-clinic-blue focus:ring-clinic-blue text-sm" />
                <x-input-error :messages="$errors->get('fecha')" class="mt-2" />
            </div>

            {{-- Paso 4: Horario disponible --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5"
                 x-show="medicoId && fecha"
                 x-cloak>
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-clinic-blue text-white text-xs flex items-center justify-center">4</span>
                    Horario disponible
                </h2>

                <div x-show="cargandoSlots" class="text-sm text-gray-400 flex items-center gap-2 py-2">
                    <svg class="animate-spin w-4 h-4 text-clinic-blue" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    Cargando horarios...
                </div>

                <div x-show="!cargandoSlots && slots.length === 0 && medicoId && fecha" class="text-sm text-amber-600 bg-amber-50 rounded-xl p-3">
                    No hay horarios disponibles para esta fecha. Intenta con otra fecha.
                </div>

                <div class="grid grid-cols-3 sm:grid-cols-4 gap-2" x-show="!cargandoSlots && slots.length > 0">
                    <template x-for="slot in slots" :key="slot.hora_inicio">
                        <button type="button"
                                @click="seleccionarSlot(slot)"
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

            {{-- Paso 5: Motivo (opcional) --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5"
                 x-show="horaInicio"
                 x-cloak>
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-clinic-blue text-white text-xs flex items-center justify-center">5</span>
                    Motivo de consulta <span class="text-gray-400 font-normal text-sm ml-1">(opcional)</span>
                </h2>

                <textarea name="motivo" rows="3" placeholder="Describe brevemente tu motivo de consulta..."
                          class="w-full rounded-xl border-gray-300 focus:border-clinic-blue focus:ring-clinic-blue text-sm resize-none">{{ old('motivo') }}</textarea>
            </div>

            {{-- Resumen y confirmar --}}
            <div class="bg-clinic-softgreen border border-green-200 rounded-2xl p-5"
                 x-show="horaInicio"
                 x-cloak>
                <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                    <x-heroicon-o-check-circle class="w-5 h-5 text-clinic-green" />
                    Resumen de tu cita
                </h3>
                <div class="space-y-1 text-sm text-gray-600 mb-4">
                    <p><span class="font-medium">Fecha:</span> <span x-text="fecha"></span></p>
                    <p><span class="font-medium">Horario:</span> <span x-text="horaInicio"></span> — <span x-text="horaFin"></span></p>
                </div>

                <button type="submit"
                        class="w-full py-3 rounded-xl bg-clinic-blue text-white font-semibold text-sm hover:bg-blue-600 transition shadow-lg shadow-blue-200">
                    Confirmar solicitud de cita
                </button>
            </div>

        </form>
    </div>
</x-app-layout>