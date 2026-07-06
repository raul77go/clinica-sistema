@php $paciente = $paciente ?? null; @endphp

<div class="space-y-5">

    {{-- Datos personales --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h3 class="font-bold text-gray-800 mb-4">Datos personales</h3>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="nombres" value="Nombres" />
                <x-text-input id="nombres" name="nombres" type="text" required
                               value="{{ old('nombres', $paciente?->nombres) }}"
                               class="block mt-1 w-full" />
                <x-input-error :messages="$errors->get('nombres')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="apellidos" value="Apellidos" />
                <x-text-input id="apellidos" name="apellidos" type="text" required
                               value="{{ old('apellidos', $paciente?->apellidos) }}"
                               class="block mt-1 w-full" />
                <x-input-error :messages="$errors->get('apellidos')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="ci" value="Cédula de Identidad" />
                <x-text-input id="ci" name="ci" type="text" required
                               value="{{ old('ci', $paciente?->ci) }}"
                               class="block mt-1 w-full" />
                <x-input-error :messages="$errors->get('ci')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="telefono" value="Teléfono" />
                <x-text-input id="telefono" name="telefono" type="text"
                               value="{{ old('telefono', $paciente?->telefono) }}"
                               class="block mt-1 w-full" />
            </div>
            <div>
                <x-input-label for="fecha_nacimiento" value="Fecha de nacimiento" />
                <x-text-input id="fecha_nacimiento" name="fecha_nacimiento" type="date" required
                               value="{{ old('fecha_nacimiento', $paciente?->fecha_nacimiento?->toDateString()) }}"
                               class="block mt-1 w-full" />
                <x-input-error :messages="$errors->get('fecha_nacimiento')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="genero" value="Género" />
                <select id="genero" name="genero" required
                        class="block mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                    <option value="">Selecciona...</option>
                    <option value="masculino" @selected(old('genero', $paciente?->genero) === 'masculino')>Masculino</option>
                    <option value="femenino" @selected(old('genero', $paciente?->genero) === 'femenino')>Femenino</option>
                    <option value="otro" @selected(old('genero', $paciente?->genero) === 'otro')>Otro</option>
                </select>
                <x-input-error :messages="$errors->get('genero')" class="mt-1" />
            </div>
            <div class="sm:col-span-2">
                <x-input-label for="direccion" value="Dirección" />
                <x-text-input id="direccion" name="direccion" type="text"
                               value="{{ old('direccion', $paciente?->direccion) }}"
                               class="block mt-1 w-full" />
            </div>
        </div>
    </div>

    {{-- Datos clínicos --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h3 class="font-bold text-gray-800 mb-4">Datos clínicos</h3>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="tipo_sangre" value="Tipo de sangre" />
                <select id="tipo_sangre" name="tipo_sangre"
                        class="block mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
                    <option value="">Desconocido</option>
                    @foreach(['O+','O-','A+','A-','B+','B-','AB+','AB-'] as $tipo)
                        <option value="{{ $tipo }}" @selected(old('tipo_sangre', $paciente?->tipo_sangre) === $tipo)>
                            {{ $tipo }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="alergias" value="Alergias conocidas" />
                <x-text-input id="alergias" name="alergias" type="text"
                               value="{{ old('alergias', $paciente?->alergias) }}"
                               placeholder="Ej: Penicilina, látex..."
                               class="block mt-1 w-full" />
            </div>
            <div class="sm:col-span-2">
                <x-input-label for="enfermedades_cronicas" value="Enfermedades crónicas" />
                <textarea id="enfermedades_cronicas" name="enfermedades_cronicas" rows="2"
                          class="block mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue resize-none"
                          placeholder="Ej: Diabetes tipo 2, hipertensión...">{{ old('enfermedades_cronicas', $paciente?->enfermedades_cronicas) }}</textarea>
            </div>
        </div>
    </div>

    {{-- Contacto de emergencia --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h3 class="font-bold text-gray-800 mb-4">Contacto de emergencia</h3>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="contacto_emergencia_nombre" value="Nombre" />
                <x-text-input id="contacto_emergencia_nombre" name="contacto_emergencia_nombre" type="text"
                               value="{{ old('contacto_emergencia_nombre', $paciente?->contacto_emergencia_nombre) }}"
                               class="block mt-1 w-full" />
            </div>
            <div>
                <x-input-label for="contacto_emergencia_telefono" value="Teléfono" />
                <x-text-input id="contacto_emergencia_telefono" name="contacto_emergencia_telefono" type="text"
                               value="{{ old('contacto_emergencia_telefono', $paciente?->contacto_emergencia_telefono) }}"
                               class="block mt-1 w-full" />
            </div>
        </div>
    </div>

    @if ($paciente)
        <div>
            <input type="hidden" name="activo" value="0" />
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="activo" value="1"
                       {{ old('activo', $paciente->activo) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-clinic-blue focus:ring-clinic-blue" />
                <span class="text-sm text-gray-700">Paciente activo</span>
            </label>
        </div>
    @else
        <input type="hidden" name="activo" value="1" />
    @endif
</div>