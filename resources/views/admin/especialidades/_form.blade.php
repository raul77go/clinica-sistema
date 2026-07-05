@php $especialidad = $especialidad ?? null; @endphp

<div class="grid sm:grid-cols-2 gap-4">
    <div class="sm:col-span-2">
        <x-input-label for="nombre" value="Nombre de la especialidad" />
        <x-text-input id="nombre" name="nombre" type="text" required
                       value="{{ old('nombre', $especialidad?->nombre) }}"
                       placeholder="Ej: Cardiología"
                       class="block mt-1 w-full" />
        <x-input-error :messages="$errors->get('nombre')" class="mt-1" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label for="descripcion" value="Descripción" />
        <textarea id="descripcion" name="descripcion" rows="3"
                  class="block mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue resize-none"
                  placeholder="Descripción breve para mostrar en el landing...">{{ old('descripcion', $especialidad?->descripcion) }}</textarea>
    </div>

    <div>
        <x-input-label for="precio_base" value="Precio base de consulta (Bs.)" />
        <x-text-input id="precio_base" name="precio_base" type="number"
                       step="0.01" min="0" required
                       value="{{ old('precio_base', $especialidad?->precio_base) }}"
                       placeholder="0.00"
                       class="block mt-1 w-full" />
        <x-input-error :messages="$errors->get('precio_base')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="duracion_consulta" value="Duración de consulta (minutos)" />
        <x-text-input id="duracion_consulta" name="duracion_consulta" type="number"
                       min="10" max="240" required
                       value="{{ old('duracion_consulta', $especialidad?->duracion_consulta ?? 30) }}"
                       class="block mt-1 w-full" />
        <p class="text-xs text-gray-400 mt-1">Define el intervalo de los slots de cita disponibles.</p>
        <x-input-error :messages="$errors->get('duracion_consulta')" class="mt-1" />
    </div>

    @if ($especialidad)
        <div>
            <input type="hidden" name="activo" value="0" />
            <label class="inline-flex items-center gap-2 mt-6">
                <input type="checkbox" name="activo" value="1"
                       {{ old('activo', $especialidad->activo) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-clinic-blue focus:ring-clinic-blue" />
                <span class="text-sm text-gray-700">Especialidad activa</span>
            </label>
        </div>
    @else
        <input type="hidden" name="activo" value="1" />
    @endif
</div>