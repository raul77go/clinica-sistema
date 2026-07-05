@php
    $dias = ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];
    $horario = $horario ?? null;
@endphp

<div class="grid sm:grid-cols-2 gap-4">
    <div class="sm:col-span-2">
        <x-input-label for="medico_id" value="Médico" />
        <select id="medico_id" name="medico_id" required
                class="block mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
            <option value="">Selecciona un médico...</option>
            @foreach ($medicos as $medico)
                <option value="{{ $medico->id }}"
                        @selected(old('medico_id', $horario?->medico_id) == $medico->id)>
                    {{ $medico->nombre_completo }} — {{ $medico->especialidad->nombre }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('medico_id')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="dia_semana" value="Día de la semana" />
        <select id="dia_semana" name="dia_semana" required
                class="block mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue">
            <option value="">Selecciona el día...</option>
            @foreach ($dias as $num => $nombre)
                <option value="{{ $num }}"
                        @selected(old('dia_semana', $horario?->dia_semana) == $num)>
                    {{ $nombre }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('dia_semana')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="consultorio" value="Consultorio" />
        <x-text-input id="consultorio" name="consultorio" type="text"
                       value="{{ old('consultorio', $horario?->consultorio) }}"
                       placeholder="Ej: Consultorio 1"
                       class="block mt-1 w-full" />
    </div>

    <div>
        <x-input-label for="hora_inicio" value="Hora de inicio" />
        <x-text-input id="hora_inicio" name="hora_inicio" type="time" required
                       value="{{ old('hora_inicio', $horario?->hora_inicio ? \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i') : '') }}"
                       class="block mt-1 w-full" />
        <x-input-error :messages="$errors->get('hora_inicio')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="hora_fin" value="Hora de fin" />
        <x-text-input id="hora_fin" name="hora_fin" type="time" required
                       value="{{ old('hora_fin', $horario?->hora_fin ? \Carbon\Carbon::parse($horario->hora_fin)->format('H:i') : '') }}"
                       class="block mt-1 w-full" />
        <x-input-error :messages="$errors->get('hora_fin')" class="mt-1" />
    </div>

    @if ($horario)
        <div class="sm:col-span-2">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="activo" value="1"
                       {{ old('activo', $horario->activo) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-clinic-blue focus:ring-clinic-blue" />
                <span class="text-sm text-gray-700">Horario activo</span>
            </label>
        </div>
    @else
        <input type="hidden" name="activo" value="1" />
    @endif
</div>