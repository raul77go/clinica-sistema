<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('medico.consultas.show', $consulta->cita) }}" class="text-gray-400 hover:text-gray-600">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <div>
                <h1 class="text-xl font-bold text-gray-800">Nueva Receta</h1>
                <p class="text-sm text-gray-500">{{ $consulta->cita->paciente->nombre_completo }}</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto"
         x-data="{
            filas: [
                { medicamento_id: '', medicamento_query: '', resultados: [], buscando: false, abierto: false, dosis: '', via_administracion: '', duracion_dias: '', cantidad_prescrita: '', indicaciones: '' }
            ],
            agregarFila() {
                this.filas.push({ medicamento_id: '', medicamento_query: '', resultados: [], buscando: false, abierto: false, dosis: '', via_administracion: '', duracion_dias: '', cantidad_prescrita: '', indicaciones: '' });
            },
            quitarFila(index) {
                if (this.filas.length > 1) this.filas.splice(index, 1);
            },
            async buscarMedicamento(index) {
                const fila = this.filas[index];
                fila.medicamento_id = ''; // si edita el texto, invalida la selección previa
                if (fila.medicamento_query.length < 2) {
                    fila.resultados = [];
                    return;
                }
                fila.buscando = true;
                try {
                    const res = await fetch(`{{ route('medico.medicamentos.buscar') }}?q=${encodeURIComponent(fila.medicamento_query)}`);
                    fila.resultados = await res.json();
                    fila.abierto = true;
                } catch(e) { console.error(e); }
                fila.buscando = false;
            },
            seleccionarMedicamento(index, medicamento) {
                this.filas[index].medicamento_id = medicamento.id;
                this.filas[index].medicamento_query = medicamento.nombre;
                this.filas[index].resultados = [];
                this.filas[index].abierto = false;
            }
         }">

        <form method="POST" action="{{ route('medico.recetas.store', $consulta) }}" class="space-y-5">
            @csrf

            {{-- Medicamentos --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <x-heroicon-o-clipboard-document-list class="w-5 h-5 text-clinic-green" />
                    Medicamentos
                </h2>

                <template x-for="(fila, index) in filas" :key="index">
                    <div class="border border-gray-100 rounded-xl p-4 mb-3 relative">
                        <button type="button" x-show="filas.length > 1" @click="quitarFila(index)"
                                class="absolute top-3 right-3 text-gray-300 hover:text-red-500 transition">
                            <x-heroicon-o-trash class="w-4 h-4" />
                        </button>

                        <div class="grid sm:grid-cols-2 gap-3">
                            {{-- Autocompletado de medicamento --}}
                            <div class="sm:col-span-2 relative" @click.outside="fila.abierto = false">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Medicamento</label>
                                <div class="relative">
                                    <input type="text"
                                           x-model="fila.medicamento_query"
                                           @input.debounce.300ms="buscarMedicamento(index)"
                                           @focus="if (fila.resultados.length) fila.abierto = true"
                                           autocomplete="off"
                                           placeholder="Escribe para buscar (mín. 2 letras)..."
                                           required
                                           class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue pr-8" />

                                    <div x-show="fila.buscando" class="absolute right-2 top-1/2 -translate-y-1/2">
                                        <svg class="animate-spin w-4 h-4 text-clinic-blue" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                                        </svg>
                                    </div>

                                    <div x-show="fila.medicamento_id" class="absolute right-2 top-1/2 -translate-y-1/2">
                                        <x-heroicon-o-check-circle class="w-4 h-4 text-clinic-green" />
                                    </div>
                                </div>

                                {{-- Resultados --}}
                                <div x-show="fila.abierto && fila.resultados.length > 0" x-cloak
                                     class="absolute z-10 left-0 right-0 mt-1 bg-white border border-gray-200 rounded-xl shadow-lg max-h-56 overflow-y-auto">
                                    <template x-for="med in fila.resultados" :key="med.id">
                                        <button type="button" @click="seleccionarMedicamento(index, med)"
                                                class="w-full text-left px-4 py-2 text-sm hover:bg-blue-50 transition"
                                                x-text="med.nombre"></button>
                                    </template>
                                </div>

                                {{-- Sin resultados --}}
                                <div x-show="fila.abierto && !fila.buscando && fila.medicamento_query.length >= 2 && fila.resultados.length === 0" x-cloak
                                     class="absolute z-10 left-0 right-0 mt-1 bg-white border border-gray-200 rounded-xl shadow-lg px-4 py-3 text-sm text-gray-400">
                                    No se encontraron medicamentos con ese nombre.
                                </div>

                                <input type="hidden" :name="`medicamentos[${index}][medicamento_id]`" :value="fila.medicamento_id" />
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Dosis</label>
                                <input type="text" :name="`medicamentos[${index}][dosis]`" x-model="fila.dosis" required
                                       placeholder="Ej: 500mg cada 8 horas"
                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Vía de administración</label>
                                <select :name="`medicamentos[${index}][via_administracion]`" x-model="fila.via_administracion"
                                        class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                                    <option value="">Selecciona...</option>
                                    <option value="Oral">Oral</option>
                                    <option value="Tópica">Tópica</option>
                                    <option value="Intramuscular">Intramuscular</option>
                                    <option value="Intravenosa">Intravenosa</option>
                                    <option value="Sublingual">Sublingual</option>
                                    <option value="Inhalada">Inhalada</option>
                                    <option value="Oftálmica">Oftálmica</option>
                                    <option value="Ótica">Ótica</option>
                                    <option value="Rectal">Rectal</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Duración (días)</label>
                                <input type="number" min="1" :name="`medicamentos[${index}][duracion_dias]`" x-model="fila.duracion_dias"
                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Cantidad a entregar</label>
                                <input type="number" min="1" :name="`medicamentos[${index}][cantidad_prescrita]`" x-model="fila.cantidad_prescrita" required
                                       placeholder="Ej: 20 tabletas"
                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Indicaciones específicas</label>
                                <input type="text" :name="`medicamentos[${index}][indicaciones]`" x-model="fila.indicaciones"
                                       placeholder="Ej: Tomar con alimentos"
                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                            </div>
                        </div>
                    </div>
                </template>

                <button type="button" @click="agregarFila()"
                        class="inline-flex items-center gap-2 text-sm text-clinic-blue hover:underline">
                    <x-heroicon-o-plus class="w-4 h-4" />
                    Agregar otro medicamento
                </button>
            </div>

            {{-- Indicaciones generales --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-bold text-gray-800 mb-3">Indicaciones generales</h2>
                <textarea name="indicaciones_generales" rows="3" placeholder="Indicaciones generales para el paciente..."
                          class="w-full rounded-xl border-gray-300 focus:border-clinic-blue focus:ring-clinic-blue text-sm resize-none">{{ old('indicaciones_generales') }}</textarea>
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-xl bg-clinic-green text-white font-semibold text-sm hover:bg-green-600 transition shadow-lg shadow-green-200">
                Emitir Receta
            </button>
        </form>
    </div>
</x-app-layout>