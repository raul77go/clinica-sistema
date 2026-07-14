<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('medico.agenda.index') }}" class="text-gray-400 hover:text-gray-600">
                    <x-heroicon-o-arrow-left class="w-5 h-5" />
                </a>
                <div>
                    <h1 class="text-xl font-bold text-gray-800">{{ $cita->paciente->nombre_completo }}</h1>
                    <p class="text-sm text-gray-500">
                        {{ $cita->especialidad->nombre }} ·
                        {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                        {{ \Carbon\Carbon::parse($cita->hora_inicio)->format('H:i') }}
                    </p>
                </div>
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium"
                style="background-color: {{ $cita->color_estado }}20; color: {{ $cita->color_estado }};">
                {{ $cita->estado_label }}
            </span>
        </div>
    </x-slot>

    <div class="grid lg:grid-cols-3 gap-4">

        {{-- Columna izquierda: Datos del paciente + Historial --}}
        <div class="lg:col-span-1 space-y-4">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                    <x-heroicon-o-identification class="w-5 h-5 text-clinic-blue" />
                    Datos del paciente
                </h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-gray-400">CI</span><span
                            class="font-medium text-gray-800">{{ $cita->paciente->ci }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-400">Edad</span><span
                            class="font-medium text-gray-800">{{ $cita->paciente->edad }} años</span></div>
                    <div class="flex justify-between"><span class="text-gray-400">Género</span><span
                            class="font-medium text-gray-800">{{ ucfirst($cita->paciente->genero) }}</span></div>
                    @if ($cita->paciente->tipo_sangre)
                        <div class="flex justify-between"><span class="text-gray-400">Tipo de sangre</span><span
                                class="font-bold text-red-600">{{ $cita->paciente->tipo_sangre }}</span></div>
                    @endif
                </div>

                @if ($cita->paciente->alergias)
                    <div class="mt-3 p-3 bg-red-50 border border-red-100 rounded-xl">
                        <p class="text-xs font-bold text-red-600 flex items-center gap-1 mb-1">
                            <x-heroicon-o-exclamation-triangle class="w-4 h-4" /> Alergias
                        </p>
                        <p class="text-sm text-red-700">{{ $cita->paciente->alergias }}</p>
                    </div>
                @endif

                @if ($cita->paciente->enfermedades_cronicas)
                    <div class="mt-2 p-3 bg-amber-50 border border-amber-100 rounded-xl">
                        <p class="text-xs font-bold text-amber-600 mb-1">Enfermedades crónicas</p>
                        <p class="text-sm text-amber-700">{{ $cita->paciente->enfermedades_cronicas }}</p>
                    </div>
                @endif

                @if ($cita->motivo)
                    <div class="mt-3 pt-3 border-t border-gray-100">
                        <p class="text-xs text-gray-400 mb-1">Motivo de la cita</p>
                        <p class="text-sm text-gray-700">{{ $cita->motivo }}</p>
                    </div>
                @endif

                <div class="mt-3 pt-3 border-t border-gray-100">
                    <a href="{{ route('medico.pacientes.historial', $cita->paciente) }}"
                        class="text-sm text-clinic-blue hover:underline flex items-center gap-1">
                        <x-heroicon-o-document-text class="w-4 h-4" />
                        Ver historial clínico completo
                    </a>
                </div>
            </div>

            {{-- Historial reciente --}}
            @if ($historialPrevio->isNotEmpty())
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <h2 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                        <x-heroicon-o-clock class="w-5 h-5 text-gray-400" />
                        Consultas previas
                    </h2>
                    <div class="space-y-3">
                        @foreach ($historialPrevio as $item)
                            <div class="text-sm border-l-2 border-gray-100 pl-3">
                                <p class="text-xs text-gray-400">{{ $item->fecha->format('d/m/Y') }}</p>
                                <p class="text-gray-700">{{ Str::limit($item->descripcion, 100) }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Columna derecha: Consulta activa --}}
        <div class="lg:col-span-2 space-y-4">

            @if (!$cita->consulta || !$cita->consulta->iniciada_en)
                {{-- Sin iniciar --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 text-center">
                    <x-heroicon-o-play-circle class="w-12 h-12 text-clinic-blue mx-auto mb-3" />
                    <h2 class="font-bold text-gray-800 mb-1">Consulta no iniciada</h2>
                    <p class="text-sm text-gray-500 mb-4">Inicia la consulta para comenzar a registrar la atención.</p>
                    <form method="POST" action="{{ route('medico.consultas.iniciar', $cita) }}">
                        @csrf @method('PATCH')
                        <button
                            class="px-6 py-3 rounded-xl bg-clinic-blue text-white font-semibold text-sm hover:bg-blue-600 transition shadow-lg shadow-blue-200">
                            Iniciar Consulta
                        </button>
                    </form>
                </div>
            @else
                @php $consulta = $cita->consulta; @endphp

                {{-- Signos vitales --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <x-heroicon-o-heart class="w-5 h-5 text-clinic-blue" />
                        Signos vitales y diagnóstico
                    </h2>

                    <form method="POST" action="{{ route('medico.consultas.update', $consulta) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Peso (kg)</label>
                                <input type="number" step="0.01" name="peso"
                                    value="{{ old('peso', $consulta->peso) }}"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Talla (cm)</label>
                                <input type="number" step="0.01" name="talla"
                                    value="{{ old('talla', $consulta->talla) }}"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Temperatura (°C)</label>
                                <input type="number" step="0.1" name="temperatura"
                                    value="{{ old('temperatura', $consulta->temperatura) }}"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Presión sistólica</label>
                                <input type="number" step="0.1" name="presion_sistolica"
                                    value="{{ old('presion_sistolica', $consulta->presion_sistolica) }}"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Presión diastólica</label>
                                <input type="number" step="0.1" name="presion_diastolica"
                                    value="{{ old('presion_diastolica', $consulta->presion_diastolica) }}"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Motivo de consulta
                                (detalle)</label>
                            <textarea name="motivo_consulta" rows="2"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue resize-none">{{ old('motivo_consulta', $consulta->motivo_consulta) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">
                                Diagnóstico <span class="text-red-500">*</span>
                            </label>
                            <textarea name="diagnostico" rows="3" required
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue resize-none">{{ old('diagnostico', $consulta->diagnostico) }}</textarea>
                            <x-input-error :messages="$errors->get('diagnostico')" class="mt-1" />
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Observaciones</label>
                            <textarea name="observaciones" rows="2"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue resize-none">{{ old('observaciones', $consulta->observaciones) }}</textarea>
                        </div>

                        <button type="submit"
                            class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-medium hover:bg-gray-200 transition">
                            Guardar avance
                        </button>
                    </form>
                </div>

                {{-- Recetas --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-bold text-gray-800 flex items-center gap-2">
                            <x-heroicon-o-clipboard-document-list class="w-5 h-5 text-clinic-green" />
                            Recetas emitidas
                        </h2>
                        @if ($cita->consulta && $cita->consulta->iniciada_en && $cita->estado !== 'atendida')
                            <a href="{{ route('medico.recetas.create', $cita->consulta) }}"
                                class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-clinic-green text-white text-xs font-medium hover:bg-green-600 transition">
                                <x-heroicon-o-plus class="w-4 h-4" />
                                Nueva receta
                            </a>
                        @endif
                    </div>

                    @if ($consulta->recetas->isEmpty())
                        <p class="text-sm text-gray-400 text-center py-4">No se han emitido recetas para esta consulta.
                        </p>
                    @else
                        <div class="space-y-3">
                            @foreach ($consulta->recetas as $receta)
                                <div class="border border-gray-100 rounded-xl p-3">
                                    <div class="flex items-center justify-between mb-2">
                                        <p class="text-xs text-gray-400">{{ $receta->fecha_emision->format('d/m/Y') }}
                                        </p>
                                        <span
                                            class="text-xs font-medium px-2 py-0.5 rounded-full
                                            {{ $receta->estado_despacho === 'completo' ? 'bg-green-50 text-clinic-green' : ($receta->estado_despacho === 'parcial' ? 'bg-amber-50 text-amber-600' : 'bg-gray-100 text-gray-500') }}">
                                            {{ $receta->estado_despacho_label }}
                                        </span>
                                    </div>
                                    <ul class="text-sm text-gray-700 space-y-1">
                                        @foreach ($receta->detalles as $detalle)
                                            <li>• {{ $detalle->medicamento->nombre }}
                                                {{ $detalle->medicamento->concentracion }} — {{ $detalle->dosis }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Finalizar --}}
                @if ($cita->estado !== 'atendida')
                    <form method="POST" action="{{ route('medico.consultas.finalizar', $cita) }}"
                        onsubmit="return confirm('¿Finalizar esta consulta? Asegúrate de haber guardado el diagnóstico.')">
                        @csrf @method('PATCH')
                        <button type="submit"
                            class="w-full py-3 rounded-xl bg-clinic-green text-white font-semibold text-sm hover:bg-green-600 transition shadow-lg shadow-green-200">
                            Finalizar Consulta
                        </button>
                    </form>
                @else
                    <div class="bg-clinic-softgreen border border-green-200 rounded-2xl p-4 text-center">
                        <p class="text-sm font-medium text-clinic-green flex items-center justify-center gap-2">
                            <x-heroicon-o-check-circle class="w-5 h-5" />
                            Consulta finalizada el {{ $consulta->finalizada_en->format('d/m/Y H:i') }}
                        </p>
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
