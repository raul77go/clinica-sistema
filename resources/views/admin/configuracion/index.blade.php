<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold text-gray-800">Configuración del Sistema</h1>
        <p class="text-sm text-gray-500">Datos generales de la clínica y parámetros del sistema</p>
    </x-slot>

    <form method="POST" action="{{ route('admin.configuracion.update') }}"
          enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        {{-- Datos generales --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <x-heroicon-o-building-office-2 class="w-5 h-5 text-clinic-blue" />
                Datos generales de la clínica
            </h2>
            <div class="grid sm:grid-cols-2 gap-4">
                @foreach (['clinica_nombre' => 'Nombre de la clínica', 'clinica_slogan' => 'Slogan', 'clinica_direccion' => 'Dirección', 'clinica_telefono' => 'Teléfono', 'clinica_email' => 'Email de contacto', 'clinica_horario_general' => 'Horario general'] as $clave => $label)
                    <div class="{{ in_array($clave, ['clinica_slogan', 'clinica_horario_general']) ? 'sm:col-span-2' : '' }}">
                        <label class="block text-xs font-medium text-gray-500 mb-1">{{ $label }}</label>
                        <input type="text"
                               name="configuraciones[{{ $clave }}]"
                               value="{{ \App\Models\Configuracion::obtener($clave) }}"
                               class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Contenido institucional --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <x-heroicon-o-document-text class="w-5 h-5 text-clinic-blue" />
                Contenido institucional (Landing page)
            </h2>
            <div class="space-y-4">
                @foreach (['clinica_historia' => 'Historia', 'clinica_mision' => 'Misión', 'clinica_vision' => 'Visión', 'clinica_compromiso' => 'Compromiso con los pacientes'] as $clave => $label)
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">{{ $label }}</label>
                        <textarea name="configuraciones[{{ $clave }}]" rows="3"
                                  class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue resize-none">{{ \App\Models\Configuracion::obtener($clave) }}</textarea>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Horario laboral para restricción de acceso --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-bold text-gray-800 mb-1 flex items-center gap-2">
                <x-heroicon-o-clock class="w-5 h-5 text-clinic-blue" />
                Horario laboral (restricción de acceso)
            </h2>
            <p class="text-xs text-gray-400 mb-4">
                Recepcionistas y farmacéuticos sin excepción solo pueden iniciar sesión dentro de este horario.
            </p>
            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Hora de inicio</label>
                    <input type="time" name="configuraciones[horario_laboral_inicio]"
                           value="{{ \App\Models\Configuracion::obtener('horario_laboral_inicio', '07:00') }}"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Hora de fin</label>
                    <input type="time" name="configuraciones[horario_laboral_fin]"
                           value="{{ \App\Models\Configuracion::obtener('horario_laboral_fin', '19:00') }}"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Días permitidos</label>
                    <input type="text" name="configuraciones[horario_laboral_dias]"
                           value="{{ \App\Models\Configuracion::obtener('horario_laboral_dias', '1,2,3,4,5,6') }}"
                           placeholder="0=Dom, 1=Lun ... 6=Sáb"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                    <p class="text-xs text-gray-400 mt-1">Separados por coma. Ej: 1,2,3,4,5,6 (Lun-Sáb)</p>
                </div>
            </div>
        </div>

        {{-- Política de citas --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <x-heroicon-o-calendar class="w-5 h-5 text-clinic-blue" />
                Política de citas
            </h2>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">
                        Horas mínimas para cancelar/reprogramar
                    </label>
                    <input type="number" min="0" name="configuraciones[citas_horas_cancelacion_limite]"
                           value="{{ \App\Models\Configuracion::obtener('citas_horas_cancelacion_limite', '24') }}"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                    <p class="text-xs text-gray-400 mt-1">0 = sin límite de tiempo para cancelar</p>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">
                        Horas antes para enviar recordatorio
                    </label>
                    <input type="number" min="1" name="configuraciones[citas_recordatorio_horas_antes]"
                           value="{{ \App\Models\Configuracion::obtener('citas_recordatorio_horas_antes', '24') }}"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                </div>
            </div>
        </div>

        {{-- Pagos QR --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <x-heroicon-o-qr-code class="w-5 h-5 text-clinic-blue" />
                Datos de pago QR
            </h2>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Banco</label>
                    <input type="text" name="configuraciones[qr_banco_nombre]"
                           value="{{ \App\Models\Configuracion::obtener('qr_banco_nombre') }}"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Titular de la cuenta</label>
                    <input type="text" name="configuraciones[qr_titular_cuenta]"
                           value="{{ \App\Models\Configuracion::obtener('qr_titular_cuenta') }}"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Número de cuenta</label>
                    <input type="text" name="configuraciones[qr_numero_cuenta]"
                           value="{{ \App\Models\Configuracion::obtener('qr_numero_cuenta') }}"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-clinic-blue focus:ring-clinic-blue" />
                </div>

                {{-- Imagen QR --}}
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Imagen QR de pago</label>
                    @php $qrActual = \App\Models\Configuracion::obtener('qr_imagen'); @endphp
                    @if ($qrActual)
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$qrActual) }}"
                                 alt="QR actual" class="w-24 h-24 rounded-xl border border-gray-100 shadow-sm" />
                            <p class="text-xs text-gray-400 mt-1">QR actual. Sube uno nuevo para reemplazarlo.</p>
                        </div>
                    @endif
                    <input type="file" name="qr_imagen" accept="image/*"
                           class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-clinic-blue hover:file:bg-blue-100" />
                </div>
            </div>
        </div>

        <button type="submit"
                class="w-full py-3 rounded-xl bg-clinic-blue text-white font-semibold text-sm hover:bg-blue-600 transition shadow-lg shadow-blue-200">
            Guardar Configuración
        </button>
    </form>
</x-app-layout>