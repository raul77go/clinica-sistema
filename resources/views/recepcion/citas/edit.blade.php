<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('recepcion.citas.index') }}" class="text-gray-400 hover:text-gray-600">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <div>
                <h1 class="text-xl font-bold text-gray-800">Reprogramar Cita #{{ $cita->id }}</h1>
                <p class="text-sm text-gray-500">{{ $cita->paciente->nombre_completo }}</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-xl mx-auto"
         x-data="{
            medicoId: {{ $cita->medico_id }},
            fecha: '{{ old('fecha', $cita->fecha->toDateString()) }}',
            horaInicio: '{{ old('hora_inicio', \Carbon\Carbon::parse($cita->hora_inicio)->format('H:i')) }}',
            horaFin: '{{ old('hora_fin', \Carbon\Carbon::parse($cita->hora_fin)->format('H:i')) }}',
            slots: [],
            cargandoSlots: false,

            async cargarSlots() {
                this.cargandoSlots = true;
                const horaActual = this.horaInicio;
                this.slots = [];
                try {
                    const res = await fetch(`{{ route('recepcion.citas.horarios-disponibles') }}?medico_id=${this.medicoId}&fecha=${this.fecha}&cita_id={{ $cita->id }}`);
                    this.slots = await res.json();
                } catch(e) { console.error(e); }
                this.cargandoSlots = false;

                // Si el horario actual sigue en la lista, mantenerlo seleccionado
                if (!this.slots.some(s => s.hora_inicio === horaActual)) {
                    this.horaInicio = '';
                    this.horaFin = '';
                }
            },

            seleccionarSlot(slot) {
                this.horaInicio = slot.hora_inicio;
                this.horaFin = slot.hora_fin;
            }
         }"
         x-init="cargarSlots()">

        {{-- Info no editable --}}
        <div class="bg-gray-50 rounded-2xl border border-gray-100 p-5 mb-5 text-sm space-y-1">
            <p><span class="text-gray-400">Paciente:</span> <span class="font-medium text-gray-800">{{ $cita->paciente->nombre_completo }}</span></p>
            <p><span class="text-gray-400">Especialidad:</span> <span class="font-medium text-gray-800">{{ $cita->especialidad->nombre }}</span></p>
            <p><span class="text-gray-400">Médico:</span> <span class="font-medium text-gray-800">{{ $cita->medico->nombre_completo }}</span></p>
            <p class="text-xs text-gray-400 mt-2">Para cambiar de médico o especialidad, cancela esta cita y crea una nueva.</p>
        </div>

        <form method="POST" action="{{ route('recepcion.citas.update', $cita) }}" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Fecha --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-bold text-gray-800 mb-4">Nueva fecha</h2>
                <input type="date" name="fecha" x-model="fecha" @change="cargarSlots()"
                       :min="new Date().toISOString().split('T')[0]" required
                       class="w-full rounded-xl border-gray-300 focus:border-clinic-blue focus:ring-clinic-blue text-sm" />
                <x-input-error :messages="$errors->get('fecha')" class="mt-2" />
            </div>

            {{-- Horario --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-bold text-gray-800 mb-4">Horario disponible</h2>

                <div x-show="cargandoSlots" class="text-sm text-gray-400 py-2">Cargando horarios...</div>
                <div x-show="!cargandoSlots && slots.length === 0" class="text-sm text-amber-600 bg-amber-50 rounded-xl p-3">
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

            {{-- Motivo --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-bold text-gray-800 mb-4">Motivo <span class="text-gray-400 font-normal text-sm">(opcional)</span></h2>
                <textarea name="motivo" rows="2"
                          class="w-full rounded-xl border-gray-300 focus:border-clinic-blue focus:ring-clinic-blue text-sm resize-none">{{ old('motivo', $cita->motivo) }}</textarea>
            </div>

            <button type="submit" x-bind:disabled="!horaInicio"
                    :class="horaInicio ? 'bg-clinic-blue hover:bg-blue-600' : 'bg-gray-300 cursor-not-allowed'"
                    class="w-full py-3 rounded-xl text-white font-semibold text-sm transition shadow-lg shadow-blue-200">
                Guardar Cambios
            </button>
        </form>
    </div>
</x-app-layout>