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

    <div class="max-w-xl mx-auto" x-data="{
        especialidadId: '',
        medicoId: '',
        fecha: '',
        horaInicio: '',
        horaFin: '',
        medicos: [],
        slots: [],
        cargandoMedicos: false,
        cargandoSlots: false,
        metodoPago: 'ventanilla',
    
        async cargarMedicos() {
            if (!this.especialidadId) {
                this.medicos = [];
                this.medicoId = '';
                this.slots = [];
                return;
            }
            this.cargandoMedicos = true;
            this.medicos = [];
            this.medicoId = '';
            this.slots = [];
            try {
                const res = await fetch(`{{ route('paciente.citas.medicos-por-especialidad') }}?especialidad_id=${this.especialidadId}`);
                this.medicos = await res.json();
            } catch (e) { console.error(e); }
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
            } catch (e) { console.error(e); }
            this.cargandoSlots = false;
        },
    
        seleccionarSlot(slot) {
            this.horaInicio = slot.hora_inicio;
            this.horaFin = slot.hora_fin;
        }
    }">

        <form method="POST" action="{{ route('paciente.citas.store') }}" enctype="multipart/form-data"
            class="space-y-5">
            @csrf
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-700">
                    <p class="font-bold mb-1">Por favor corrige estos errores:</p>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            {{-- Paso 1: Especialidad --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span
                        class="w-6 h-6 rounded-full bg-clinic-blue text-white text-xs flex items-center justify-center">1</span>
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
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5" x-show="especialidadId" x-cloak>
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span
                        class="w-6 h-6 rounded-full bg-clinic-blue text-white text-xs flex items-center justify-center">2</span>
                    Médico
                </h2>

                <div x-show="cargandoMedicos" class="text-sm text-gray-400 flex items-center gap-2 py-2">
                    <svg class="animate-spin w-4 h-4 text-clinic-blue" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    Cargando médicos...
                </div>

                <div x-show="!cargandoMedicos && medicos.length === 0 && especialidadId"
                    class="text-sm text-gray-400 py-2">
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
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5" x-show="medicoId" x-cloak>
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span
                        class="w-6 h-6 rounded-full bg-clinic-blue text-white text-xs flex items-center justify-center">3</span>
                    Fecha
                </h2>

                <input type="date" name="fecha" x-model="fecha" @change="cargarSlots()"
                    :min="new Date().toISOString().split('T')[0]" required
                    class="w-full rounded-xl border-gray-300 focus:border-clinic-blue focus:ring-clinic-blue text-sm" />
                <x-input-error :messages="$errors->get('fecha')" class="mt-2" />
            </div>

            {{-- Paso 4: Horario disponible --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5" x-show="medicoId && fecha" x-cloak>
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span
                        class="w-6 h-6 rounded-full bg-clinic-blue text-white text-xs flex items-center justify-center">4</span>
                    Horario disponible
                </h2>

                <div x-show="cargandoSlots" class="text-sm text-gray-400 flex items-center gap-2 py-2">
                    <svg class="animate-spin w-4 h-4 text-clinic-blue" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    Cargando horarios...
                </div>

                <div x-show="!cargandoSlots && slots.length === 0 && medicoId && fecha"
                    class="text-sm text-amber-600 bg-amber-50 rounded-xl p-3">
                    No hay horarios disponibles para esta fecha. Intenta con otra fecha.
                </div>

                <div class="grid grid-cols-3 sm:grid-cols-4 gap-2" x-show="!cargandoSlots && slots.length > 0">
                    <template x-for="slot in slots" :key="slot.hora_inicio">
                        <button type="button" @click="seleccionarSlot(slot)"
                            :class="horaInicio === slot.hora_inicio ?
                                'bg-clinic-blue text-white border-clinic-blue' :
                                'bg-white text-gray-700 border-gray-200 hover:border-clinic-blue hover:text-clinic-blue'"
                            class="border rounded-xl py-2 text-sm font-medium transition">
                            <span x-text="slot.hora_inicio"></span>
                        </button>
                    </template>
                </div>

                <input type="hidden" name="hora_inicio" x-bind:value="horaInicio" id="input_hora_inicio" />
                <input type="hidden" name="hora_fin" x-bind:value="horaFin" id="input_hora_fin" />
                <x-input-error :messages="$errors->get('hora_inicio')" class="mt-2" />
            </div>

            {{-- Paso 5: Motivo (opcional) --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5" x-show="horaInicio" x-cloak>
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span
                        class="w-6 h-6 rounded-full bg-clinic-blue text-white text-xs flex items-center justify-center">5</span>
                    Motivo de consulta <span class="text-gray-400 font-normal text-sm ml-1">(opcional)</span>
                </h2>
                <textarea name="motivo" rows="3" placeholder="Describe brevemente tu motivo de consulta..."
                    class="w-full rounded-xl border-gray-300 focus:border-clinic-blue focus:ring-clinic-blue text-sm resize-none">{{ old('motivo') }}</textarea>
            </div>

            {{-- Paso 6: Pago (opcional) --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5" x-show="horaInicio" x-cloak>
                <h2 class="font-bold text-gray-800 mb-1 flex items-center gap-2">
                    <span
                        class="w-6 h-6 rounded-full bg-clinic-blue text-white text-xs flex items-center justify-center">6</span>
                    Pago de la consulta
                </h2>
                <p class="text-xs text-gray-400 mb-4">
                    Si pagas ahora, tu cita se confirmará automáticamente sin esperar a recepción.
                </p>

                {{-- Crédito disponible --}}
                @if ($paciente->tieneCreditoVigente())
                    <div class="bg-green-50 border border-green-100 rounded-xl p-3 mb-3">
                        <p class="text-sm font-medium text-clinic-green flex items-center gap-2">
                            <x-heroicon-o-gift class="w-4 h-4" />
                            Tienes Bs. {{ number_format($paciente->credito_vigente, 2) }} de crédito disponible
                            (vence {{ $paciente->credito_expira_en->format('d/m/Y') }})
                        </p>
                        <label class="inline-flex items-center gap-2 mt-2">
                            <input type="checkbox" name="usar_credito" value="1"
                                @click="metodoPago = ($event.target.checked ? 'credito' : 'ventanilla')"
                                class="rounded border-gray-300 text-clinic-blue focus:ring-clinic-blue" />
                            <span class="text-sm text-gray-700">Usar mi crédito para esta cita</span>
                        </label>
                    </div>
                @endif

                {{-- Métodos de pago --}}
                <div class="flex gap-3 flex-wrap" x-show="metodoPago !== 'credito'">
                    <button type="button" @click="metodoPago = 'qr'"
                        :class="metodoPago === 'qr' ? 'bg-clinic-blue text-white' : 'bg-gray-100 text-gray-600'"
                        class="flex-1 py-2 rounded-lg text-sm font-medium transition flex items-center justify-center gap-2">
                        <x-heroicon-o-qr-code class="w-4 h-4" />
                        Pagar por QR ahora
                    </button>
                    <button type="button" @click="metodoPago = 'ventanilla'"
                        :class="metodoPago === 'ventanilla' ? 'bg-gray-600 text-white' : 'bg-gray-100 text-gray-600'"
                        class="flex-1 py-2 rounded-lg text-sm font-medium transition flex items-center justify-center gap-2">
                        <x-heroicon-o-building-office class="w-4 h-4" />
                        Pagar en ventanilla
                    </button>
                </div>

                {{-- Info QR --}}
                <div x-show="metodoPago === 'qr'" x-cloak
                    class="mt-4 bg-blue-50 border border-blue-100 rounded-xl p-4" x-data="{ modalQr: false }">

                    {{-- Modal QR grande --}}
                    <div x-show="modalQr" x-cloak @click="modalQr = false"
                        class="fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4">
                        <div @click.stop class="bg-white rounded-2xl p-6 max-w-xs w-full text-center">
                            <p class="font-bold text-gray-800 mb-4">Escanea para pagar</p>
                            @if ($qrImagen)
                                <img src="{{ asset('storage/' . $qrImagen) }}" alt="QR de pago"
                                    class="w-full rounded-xl mb-4" />
                            @endif
                            <div class="text-xs space-y-1 text-gray-600 mb-4">
                                <p><span class="font-medium">Banco:</span> {{ $qrDatos['banco'] }}</p>
                                <p><span class="font-medium">Titular:</span> {{ $qrDatos['titular'] }}</p>
                                <p><span class="font-medium">Cuenta:</span> {{ $qrDatos['cuenta'] }}</p>
                            </div>
                            <button @click="modalQr = false"
                                class="w-full py-2 rounded-lg bg-gray-100 text-gray-600 text-sm font-medium">
                                Cerrar
                            </button>
                        </div>
                    </div>

                    <p class="text-xs font-bold text-clinic-blue mb-3">
                        Escanea el QR y transfiere el monto exacto
                    </p>
                    <div class="flex gap-4 items-start flex-wrap">
                        @if ($qrImagen)
                            <button type="button" @click="modalQr = true" class="flex-shrink-0 relative group">
                                <img src="{{ asset('storage/' . $qrImagen) }}" alt="QR de pago"
                                    class="w-28 h-28 rounded-xl border border-blue-100 shadow-sm" />
                                <div
                                    class="absolute inset-0 bg-black/30 rounded-xl flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                    <x-heroicon-o-magnifying-glass-plus class="w-8 h-8 text-white" />
                                </div>
                                <p class="text-xs text-clinic-blue mt-1 text-center">Toca para ampliar</p>
                            </button>
                        @else
                            <div
                                class="w-28 h-28 rounded-xl border-2 border-dashed border-blue-200 flex items-center justify-center">
                                <x-heroicon-o-qr-code class="w-10 h-10 text-blue-300" />
                            </div>
                        @endif
                        <div class="text-xs space-y-1 text-gray-600 flex-1">
                            <p><span class="font-medium">Banco:</span> {{ $qrDatos['banco'] }}</p>
                            <p><span class="font-medium">Titular:</span> {{ $qrDatos['titular'] }}</p>
                            <p><span class="font-medium">Cuenta:</span> {{ $qrDatos['cuenta'] }}</p>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="block text-xs font-medium text-gray-500 mb-1">
                            Sube tu comprobante <span class="text-red-400">*</span>
                        </label>
                        <input type="file" name="comprobante" accept="image/*,.pdf"
                            class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-clinic-blue hover:file:bg-blue-100" />
                        <p class="text-xs text-gray-400 mt-1">
                            La recepción verificará el comprobante y confirmará tu cita.
                        </p>
                    </div>
                </div>

                {{-- Aviso ventanilla --}}
                <div x-show="metodoPago === 'ventanilla'" x-cloak
                    class="mt-3 bg-amber-50 border border-amber-100 rounded-xl p-3 text-xs text-amber-700">
                    <p class="font-medium mb-1">Pago en ventanilla</p>
                    <p>Tu cita quedará en estado <strong>pendiente</strong> hasta que realices el pago en recepción.
                        También puedes subir el comprobante más tarde desde <strong>Mis Pagos</strong>.</p>
                </div>

                {{-- Políticas --}}
                <div class="mt-4 p-3 bg-gray-50 rounded-xl text-xs text-gray-500 space-y-1">
                    <p class="font-medium text-gray-600">Políticas de pago y cancelación:</p>
                    <p>• Si cancelas con más de
                        {{ \App\Models\Configuracion::obtener('citas_horas_cancelacion_limite', 24) }} horas de
                        anticipación, el monto queda como crédito para reagendar.</p>
                    <p>• Si no asistes sin cancelar previamente, el monto queda como crédito válido por 30 días.</p>
                    <p>• No se realizan reembolsos de dinero — el crédito solo aplica para reagendar en la misma
                        clínica.</p>
                </div>
            </div>

            {{-- Resumen y confirmar --}}
            <div class="bg-clinic-softgreen border border-green-200 rounded-2xl p-5" x-show="horaInicio" x-cloak>
                <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                    <x-heroicon-o-check-circle class="w-5 h-5 text-clinic-green" />
                    Resumen de tu cita
                </h3>
                <div class="space-y-1 text-sm text-gray-600 mb-4">
                    <p><span class="font-medium">Fecha:</span> <span x-text="fecha"></span></p>
                    <p><span class="font-medium">Horario:</span> <span x-text="horaInicio"></span> — <span
                            x-text="horaFin"></span></p>
                </div>

                <button type="submit"
                    @click.prevent="
                            if (!horaInicio) {
                                alert('Por favor selecciona un horario disponible.');
                                return;
                            }
                            $el.closest('form').submit();
                        "
                    class="w-full py-3 rounded-xl bg-clinic-blue text-white font-semibold text-sm hover:bg-blue-600 transition shadow-lg shadow-blue-200">
                    Confirmar solicitud de cita
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
