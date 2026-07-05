<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; margin: 0; padding: 15px; }
        .header { text-align: center; border-bottom: 2px solid #3B82F6; padding-bottom: 10px; margin-bottom: 12px; }
        .header h1 { font-size: 14px; color: #1d4ed8; margin: 0 0 3px 0; }
        .header p { margin: 2px 0; color: #666; font-size: 10px; }
        .badge { background: #3B82F6; color: white; padding: 2px 8px; border-radius: 10px; font-size: 10px; display: inline-block; margin: 5px 0; }
        .section { margin-bottom: 10px; }
        .section-title { font-weight: bold; color: #1d4ed8; font-size: 10px; text-transform: uppercase; margin-bottom: 5px; border-bottom: 1px solid #e5e7eb; padding-bottom: 2px; }
        .row { display: flex; justify-content: space-between; margin-bottom: 3px; }
        .label { color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 5px; }
        th { background: #eff6ff; color: #1d4ed8; padding: 5px; text-align: left; font-size: 10px; }
        td { padding: 5px; border-bottom: 1px solid #f3f4f6; font-size: 10px; }
        .total { font-weight: bold; font-size: 13px; text-align: right; color: #1d4ed8; margin-top: 8px; border-top: 2px solid #3B82F6; padding-top: 5px; }
        .footer { text-align: center; color: #9ca3af; font-size: 9px; margin-top: 15px; border-top: 1px solid #e5e7eb; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ \App\Models\Configuracion::obtener('clinica_nombre', 'Clínica') }}</h1>
        <p>{{ \App\Models\Configuracion::obtener('clinica_direccion') }}</p>
        <p>Tel: {{ \App\Models\Configuracion::obtener('clinica_telefono') }}</p>
        <div class="badge">RECIBO DE FARMACIA</div>
    </div>

    <div class="section">
        <div class="row">
            <span class="label">Recibo N°:</span>
            <strong>FAR-{{ str_pad($pago->id, 6, '0', STR_PAD_LEFT) }}</strong>
        </div>
        <div class="row">
            <span class="label">Fecha:</span>
            <span>{{ $pago->confirmado_en->format('d/m/Y H:i') }}</span>
        </div>
        <div class="row">
            <span class="label">Método de pago:</span>
            <span>{{ $pago->metodo_label }}</span>
        </div>
        @if ($pago->referencia)
            <div class="row">
                <span class="label">Referencia:</span>
                <span>{{ $pago->referencia }}</span>
            </div>
        @endif
    </div>

    <div class="section">
        <div class="section-title">Paciente</div>
        <div class="row">
            <span class="label">Nombre:</span>
            <span>{{ $pago->pagable?->paciente?->nombre_completo ?? '—' }}</span>
        </div>
        <div class="row">
            <span class="label">CI:</span>
            <span>{{ $pago->pagable?->paciente?->ci ?? '—' }}</span>
        </div>
    </div>

    @if ($pago->pagable?->receta?->detalles)
        <div class="section">
            <div class="section-title">Medicamentos despachados</div>
            <table>
                <thead>
                    <tr>
                        <th>Medicamento</th>
                        <th style="text-align:center">Cant.</th>
                        <th style="text-align:right">Precio</th>
                        <th style="text-align:right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pago->pagable->receta->detalles as $detalle)
                        @if ($detalle->cantidad_entregada > 0)
                            <tr>
                                <td>{{ $detalle->medicamento->nombre }}</td>
                                <td style="text-align:center">{{ $detalle->cantidad_entregada }}</td>
                                <td style="text-align:right">
                                    Bs. {{ number_format($pago->pagable->detalles->firstWhere('receta_detalle_id', $detalle->id)?->precio_unitario ?? 0, 2) }}
                                </td>
                                <td style="text-align:right">
                                    Bs. {{ number_format($pago->pagable->detalles->firstWhere('receta_detalle_id', $detalle->id)?->subtotal ?? 0, 2) }}
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="total">
        TOTAL: Bs. {{ number_format($pago->monto, 2) }}
    </div>

    <div class="footer">
        <p>Atendido por: {{ $pago->confirmadoPor?->name }}</p>
        <p>{{ \App\Models\Configuracion::obtener('clinica_nombre') }} — {{ now()->format('d/m/Y H:i') }}</p>
        <p>¡Gracias por su preferencia!</p>
    </div>
</body>
</html>