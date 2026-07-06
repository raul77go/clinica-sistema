<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; }
        h1 { color: #1d4ed8; font-size: 16px; }
        h2 { color: #374151; font-size: 13px; border-bottom: 1px solid #e5e7eb; padding-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th { background: #eff6ff; color: #1d4ed8; padding: 6px 8px; text-align: left; font-size: 10px; }
        td { padding: 5px 8px; border-bottom: 1px solid #f3f4f6; font-size: 10px; }
        .kpi { display: inline-block; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 8px 12px; margin: 4px; }
        .kpi-valor { font-size: 18px; font-weight: bold; color: #1d4ed8; }
        .kpi-label { font-size: 9px; color: #6b7280; }
        .header { border-bottom: 2px solid #3B82F6; padding-bottom: 8px; margin-bottom: 12px; }
        .footer { margin-top: 20px; text-align: center; color: #9ca3af; font-size: 9px; border-top: 1px solid #e5e7eb; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ \App\Models\Configuracion::obtener('clinica_nombre') }}</h1>
        <p>Reporte: <strong>{{ ucfirst($modulo) }}</strong> | Período: {{ \Carbon\Carbon::parse($desde)->format('d/m/Y') }} — {{ \Carbon\Carbon::parse($hasta)->format('d/m/Y') }}</p>
        <p>Generado el: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    @if (isset($datos['resumen']))
        <h2>Resumen</h2>
        <div>
            @foreach ($datos['resumen'] as $clave => $valor)
                <div class="kpi">
                    <div class="kpi-valor">{{ is_float($valor) ? number_format($valor, 2) : $valor }}</div>
                    <div class="kpi-label">{{ ucfirst(str_replace('_', ' ', $clave)) }}</div>
                </div>
            @endforeach
        </div>
    @endif

    @if (isset($datos['medicos']) && count($datos['medicos']) > 0)
        <h2>Productividad por médico</h2>
        <table>
            <thead>
                <tr>
                    <th>Médico</th>
                    <th>Especialidad</th>
                    <th>Atendidas</th>
                    <th>Tasa asistencia</th>
                    <th>Ingresos</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($datos['medicos'] as $medico)
                    <tr>
                        <td>{{ $medico['nombre'] }}</td>
                        <td>{{ $medico['especialidad'] }}</td>
                        <td>{{ $medico['atendidas'] }}</td>
                        <td>{{ $medico['tasa_asistencia'] }}%</td>
                        <td>Bs. {{ number_format($medico['ingresos'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        {{ \App\Models\Configuracion::obtener('clinica_nombre') }} · Sistema de Gestión de Citas · {{ now()->format('d/m/Y') }}
    </div>
</body>
</html>