<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Reporte</title>
    <style>
        @page {
            margin: 18px 24px;
        }

        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #000;
        }

        h1 {
            font-size: 16px;
            margin: 0 0 2px 0;
        }

        h2 {
            font-size: 12px;
            margin: 18px 0 6px 0;
            border-bottom: 1px solid #000;
            padding-bottom: 3px;
        }

        .subtitulo {
            font-size: 10px;
            color: #333;
            margin: 0 0 14px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 4px 6px;
            text-align: left;
        }

        th {
            font-weight: bold;
            background: #f2f2f2;
        }

        td.num,
        th.num {
            text-align: center;
        }

        td.der,
        th.der {
            text-align: right;
        }

        .kpis {
            width: 100%;
            margin-bottom: 6px;
        }

        .kpis td {
            border: 1px solid #000;
            text-align: center;
            padding: 6px;
        }

        .kpis .valor {
            font-size: 13px;
            font-weight: bold;
            display: block;
        }

        .kpis .etiqueta {
            font-size: 9px;
            color: #333;
        }

        .pie {
            margin-top: 16px;
            font-size: 9px;
            color: #555;
            text-align: right;
        }

        .sin-datos {
            font-size: 10px;
            color: #555;
            font-style: italic;
        }
    </style>
</head>

<body>

    @php
        $etiquetasKpi = [
            'total' => 'Total',
            'atendidas' => 'Atendidas',
            'canceladas' => 'Canceladas',
            'no_asistio' => 'No asistió',
            'pendientes' => 'Pendientes',
            'consultas' => 'Ingresos consultas',
            'medicamentos' => 'Ingresos farmacia',
            'efectivo' => 'Cobrado efectivo',
            'qr' => 'Cobrado QR',
            'transacciones' => 'N° transacciones',
            'nuevos' => 'Pacientes nuevos',
            'recurrentes' => 'Recurrentes',
            'tasa_retencion' => 'Tasa de retención',
            'total_pacientes_activos' => 'Pacientes activos',
            'una_visita' => '1 sola visita',
            'dos_visitas' => '2 visitas',
            'tres_mas_visitas' => '3+ visitas',
            'total_canceladas' => 'Citas canceladas',
            'total_no_asistio' => 'No asistieron',
            'tasa_cancelacion' => 'Tasa cancelación',
            'anticipacion_promedio' => 'Anticipación (días)',
            'total_medicamentos' => 'Medicamentos en catálogo',
            'stock_critico' => 'Con stock crítico',
            'por_vencer' => 'Por vencer (30 días)',
            'total_compras' => 'Total compras',
            'total_ventas' => 'Total ventas',
            'margen' => 'Margen bruto',
        ];
        $monetarios = ['consultas', 'medicamentos', 'efectivo', 'qr', 'total_compras', 'total_ventas', 'margen'];
        $porcentajes = ['tasa_retencion', 'tasa_cancelacion'];
        $dias = ['anticipacion_promedio'];

        $titulosModulo = [
            'citas' => 'Reporte de Citas Médicas',
            'ingresos' => 'Reporte de Ingresos',
            'pacientes' => 'Reporte de Pacientes',
            'productividad' => 'Reporte de Productividad Médica',
            'inventario' => 'Reporte de Inventario / Farmacia',
            'ocupacion' => 'Reporte de Tasa de Ocupación',
            'cancelaciones' => 'Reporte de Análisis de Cancelaciones',
            'retencion' => 'Reporte de Retención de Pacientes',
        ];

        function formatearValorKpi($clave, $valor, $monetarios, $porcentajes, $dias)
        {
            if (in_array($clave, $monetarios) && is_numeric($valor)) {
                return 'Bs. ' . number_format($valor, 2);
            }
            if (in_array($clave, $porcentajes)) {
                return $valor . '%';
            }
            if (in_array($clave, $dias)) {
                return $valor . ' días';
            }
            return $valor;
        }
    @endphp

    <h1>{{ $titulosModulo[$modulo] ?? 'Reporte' }}</h1>
    <p class="subtitulo">
        Período: {{ \Carbon\Carbon::parse($desde)->format('d/m/Y') }} al
        {{ \Carbon\Carbon::parse($hasta)->format('d/m/Y') }}
        &nbsp;·&nbsp; Generado el {{ now()->format('d/m/Y H:i') }}
    </p>

    {{-- KPIs (si el módulo los trae) --}}
    @if (!empty($datos['resumen']))
        <table class="kpis">
            <tr>
                @foreach ($datos['resumen'] as $clave => $valor)
                    <td style="width: {{ 100 / count($datos['resumen']) }}%">
                        <span
                            class="valor">{{ formatearValorKpi($clave, $valor, $monetarios, $porcentajes, $dias) }}</span>
                        <span
                            class="etiqueta">{{ $etiquetasKpi[$clave] ?? ucfirst(str_replace('_', ' ', $clave)) }}</span>
                    </td>
                @endforeach
            </tr>
        </table>
    @endif

    {{-- ===================== GRÁFICOS ===================== --}}
    @if (!empty($graficos))

        <h2>Gráficos del reporte</h2>

        @if (isset($graficos['tendencia']))
            <div style="margin-bottom:15px; text-align:center;">
                <strong>Tendencia</strong><br><br>
                <img src="{{ $graficos['tendencia'] }}" style="width:100%; height:220px;">
            </div>
        @endif

        @if (isset($graficos['distribucion']))
            <div style="margin-bottom:15px; text-align:center;">
                <strong>Distribución</strong><br><br>
                <img src="{{ $graficos['distribucion'] }}" style="width:45%; height:220px;">
            </div>
        @endif

        @if (isset($graficos['categoria']))
            <div style="margin-bottom:15px; text-align:center;">
                <strong>Gráfico por categoría</strong><br><br>
                <img src="{{ $graficos['categoria'] }}" style="width:100%; height:220px;">
            </div>
        @endif

        @if (isset($graficos['secundaria']))
            <div style="margin-bottom:15px; text-align:center;">
                <strong>Gráfico secundario</strong><br><br>
                <img src="{{ $graficos['secundaria'] }}" style="width:100%; max-height:300px;">
            </div>
        @endif

    @endif

    {{-- ===================== CITAS ===================== --}}
    @if ($modulo === 'citas')
        <h2>Citas por estado</h2>
        <table>
            <tr>
                <th>Estado</th>
                <th class="num">Cantidad</th>
            </tr>
            @foreach ($datos['por_estado']['labels'] ?? [] as $i => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td class="num">{{ $datos['por_estado']['data'][$i] ?? 0 }}</td>
                </tr>
            @endforeach
        </table>

        <h2>Citas por especialidad</h2>
        <table>
            <tr>
                <th>Especialidad</th>
                <th class="num">Cantidad</th>
            </tr>
            @foreach ($datos['por_especialidad']['labels'] ?? [] as $i => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td class="num">{{ $datos['por_especialidad']['data'][$i] ?? 0 }}</td>
                </tr>
            @endforeach
        </table>

        <h2>Citas por médico</h2>
        <table>
            <tr>
                <th>Médico</th>
                <th class="num">Cantidad</th>
            </tr>
            @foreach ($datos['por_medico']['labels'] ?? [] as $i => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td class="num">{{ $datos['por_medico']['data'][$i] ?? 0 }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    {{-- ===================== INGRESOS ===================== --}}
    @if ($modulo === 'ingresos')
        <h2>Ingresos por método de pago</h2>
        <table>
            <tr>
                <th>Método</th>
                <th class="der">Monto</th>
            </tr>
            @foreach ($datos['por_metodo']['labels'] ?? [] as $i => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td class="der">Bs. {{ number_format($datos['por_metodo']['data'][$i] ?? 0, 2) }}</td>
                </tr>
            @endforeach
        </table>

        <h2>Ingresos por origen: consultas vs. farmacia</h2>
        <table>
            <tr>
                <th>Origen</th>
                <th class="der">Monto</th>
            </tr>
            <tr>
                <td>Consultas</td>
                <td class="der">Bs. {{ number_format($datos['resumen']['consultas'] ?? 0, 2) }}</td>
            </tr>
            <tr>
                <td>Medicamentos</td>
                <td class="der">Bs. {{ number_format($datos['resumen']['medicamentos'] ?? 0, 2) }}</td>
            </tr>
        </table>
    @endif

    {{-- ===================== PACIENTES ===================== --}}
    @if ($modulo === 'pacientes')
        <h2>Pacientes por género</h2>
        <table>
            <tr>
                <th>Género</th>
                <th class="num">Cantidad</th>
            </tr>
            @foreach ($datos['por_genero']['labels'] ?? [] as $i => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td class="num">{{ $datos['por_genero']['data'][$i] ?? 0 }}</td>
                </tr>
            @endforeach
        </table>

        <h2>Distribución por edad</h2>
        <table>
            <tr>
                <th>Rango de edad</th>
                <th class="num">Cantidad</th>
            </tr>
            @foreach ($datos['por_edad']['labels'] ?? [] as $i => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td class="num">{{ $datos['por_edad']['data'][$i] ?? 0 }}</td>
                </tr>
            @endforeach
        </table>

        <h2>Distribución por tipo de sangre</h2>
        <table>
            <tr>
                <th>Tipo de sangre</th>
                <th class="num">Cantidad</th>
            </tr>
            @foreach ($datos['por_sangre']['labels'] ?? [] as $i => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td class="num">{{ $datos['por_sangre']['data'][$i] ?? 0 }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    {{-- ===================== PRODUCTIVIDAD ===================== --}}
    @if ($modulo === 'productividad')
        <h2>Productividad por médico</h2>
        <table>
            <tr>
                <th>Médico</th>
                <th>Especialidad</th>
                <th class="num">Total citas</th>
                <th class="num">Atendidas</th>
                <th class="num">Canceladas</th>
                <th class="num">No asistió</th>
                <th class="num">Tasa asistencia</th>
                <th class="der">Ingresos</th>
                <th class="num">Espera prom.</th>
            </tr>
            @foreach ($datos['medicos'] ?? [] as $m)
                <tr>
                    <td>{{ $m['nombre'] }}</td>
                    <td>{{ $m['especialidad'] }}</td>
                    <td class="num">{{ $m['total_citas'] }}</td>
                    <td class="num">{{ $m['atendidas'] }}</td>
                    <td class="num">{{ $m['canceladas'] }}</td>
                    <td class="num">{{ $m['no_asistio'] }}</td>
                    <td class="num">{{ $m['tasa_asistencia'] }}%</td>
                    <td class="der">Bs. {{ number_format($m['ingresos'], 2) }}</td>
                    <td class="num">{{ $m['tiempo_promedio_espera'] }} días</td>
                </tr>
            @endforeach
        </table>
    @endif

    {{-- ===================== INVENTARIO ===================== --}}
    @if ($modulo === 'inventario')
        <h2>Medicamentos más despachados</h2>
        <table>
            <tr>
                <th>Medicamento</th>
                <th class="num">Cantidad</th>
                <th class="der">Monto generado</th>
            </tr>
            @foreach ($datos['mas_vendidos']['labels'] ?? [] as $i => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td class="num">{{ $datos['mas_vendidos']['cantidades'][$i] ?? 0 }}</td>
                    <td class="der">Bs. {{ number_format($datos['mas_vendidos']['ingresos'][$i] ?? 0, 2) }}</td>
                </tr>
            @endforeach
        </table>

        <h2>Stock crítico</h2>
        @if (!empty($datos['stock_critico']))
            <table>
                <tr>
                    <th>Medicamento</th>
                    <th class="num">Stock actual</th>
                    <th class="num">Stock mínimo</th>
                    <th class="num">Déficit</th>
                </tr>
                @foreach ($datos['stock_critico'] as $m)
                    <tr>
                        <td>{{ $m['nombre'] }}</td>
                        <td class="num">{{ $m['stock'] }}</td>
                        <td class="num">{{ $m['minimo'] }}</td>
                        <td class="num">{{ $m['minimo'] - $m['stock'] }}</td>
                    </tr>
                @endforeach
            </table>
        @else
            <p class="sin-datos">Sin medicamentos en stock crítico.</p>
        @endif

        <h2>Próximos a vencer (30 días)</h2>
        @if (!empty($datos['por_vencer']))
            <table>
                <tr>
                    <th>Medicamento</th>
                    <th class="num">Stock</th>
                    <th class="num">Vence</th>
                    <th class="num">Días restantes</th>
                </tr>
                @foreach ($datos['por_vencer'] as $l)
                    <tr>
                        <td>{{ $l['nombre'] }}</td>
                        <td class="num">{{ $l['stock'] }}</td>
                        <td class="num">{{ $l['vence'] }}</td>
                        <td class="num">{{ $l['dias'] }}</td>
                    </tr>
                @endforeach
            </table>
        @else
            <p class="sin-datos">Sin lotes próximos a vencer.</p>
        @endif
    @endif

    {{-- ===================== OCUPACIÓN ===================== --}}
    @if ($modulo === 'ocupacion')
        <h2>Tasa de ocupación por médico</h2>
        <table>
            <tr>
                <th>Médico</th>
                <th>Especialidad</th>
                <th class="num">Slots totales</th>
                <th class="num">Slots usados</th>
                <th class="num">Tasa ocupación</th>
            </tr>
            @foreach ($datos['medicos'] ?? [] as $m)
                <tr>
                    <td>{{ $m['nombre'] }}</td>
                    <td>{{ $m['especialidad'] }}</td>
                    <td class="num">{{ $m['slots_totales'] }}</td>
                    <td class="num">{{ $m['slots_usados'] }}</td>
                    <td class="num">{{ $m['tasa_ocupacion'] }}%</td>
                </tr>
            @endforeach
        </table>
    @endif

    {{-- ===================== CANCELACIONES ===================== --}}
    @if ($modulo === 'cancelaciones')
        <h2>Cancelaciones por especialidad</h2>
        <table>
            <tr>
                <th>Especialidad</th>
                <th class="num">Cantidad</th>
            </tr>
            @foreach ($datos['por_especialidad']['labels'] ?? [] as $i => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td class="num">{{ $datos['por_especialidad']['data'][$i] ?? 0 }}</td>
                </tr>
            @endforeach
        </table>

        <h2>Cancelaciones por médico</h2>
        <table>
            <tr>
                <th>Médico</th>
                <th class="num">Cantidad</th>
            </tr>
            @foreach ($datos['por_medico']['labels'] ?? [] as $i => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td class="num">{{ $datos['por_medico']['data'][$i] ?? 0 }}</td>
                </tr>
            @endforeach
        </table>

        <h2>Canceladas vs. no asistió</h2>
        <table>
            <tr>
                <th>Tipo</th>
                <th class="num">Cantidad</th>
            </tr>
            @foreach ($datos['por_tipo']['labels'] ?? [] as $i => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td class="num">{{ $datos['por_tipo']['data'][$i] ?? 0 }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    {{-- ===================== RETENCIÓN ===================== --}}
    @if ($modulo === 'retencion')
        <h2>Pacientes por número de visitas</h2>
        <table>
            <tr>
                <th>Visitas</th>
                <th class="num">Cantidad</th>
            </tr>
            @foreach ($datos['distribucion']['labels'] ?? [] as $i => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td class="num">{{ $datos['distribucion']['data'][$i] ?? 0 }}</td>
                </tr>
            @endforeach
        </table>

        <h2>Especialidades con mayor retención</h2>
        <table>
            <tr>
                <th>Especialidad</th>
                <th class="num">Pacientes recurrentes</th>
            </tr>
            @foreach ($datos['especialidades_retencion']['labels'] ?? [] as $i => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td class="num">{{ $datos['especialidades_retencion']['data'][$i] ?? 0 }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    <p class="pie">Clínica Vida Salud — Sistema de gestión clínica</p>

</body>

</html>
