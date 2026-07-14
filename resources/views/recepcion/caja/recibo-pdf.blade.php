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
        .detail-box { background: #eff6ff; border-radius: 6px; padding: 8px; margin: 8px 0; }
        .total { font-weight: bold; font-size: 16px; text-align: center; color: #1d4ed8; margin-top: 12px; border-top: 2px solid #3B82F6; padding-top: 8px; }
        .footer { text-align: center; color: #9ca3af; font-size: 9px; margin-top: 15px; border-top: 1px solid #e5e7eb; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $clinica['nombre'] }}</h1>
        <p>{{ $clinica['direccion'] }}</p>
        <p>Tel: {{ $clinica['telefono'] }}</p>
        <div class="badge">RECIBO DE CONSULTA MÉDICA</div>
    </div>

    <div class="section">
        <div class="row">
            <span class="label">Recibo N°:</span>
            <strong>REC-{{ str_pad($pago->id, 6, '0', STR_PAD_LEFT) }}</strong>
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

    <div class="section">
        <div class="section-title">Detalle de consulta</div>
        <div class="detail-box">
            <div class="row">
                <span class="label">Especialidad:</span>
                <span>{{ $pago->pagable?->especialidad?->nombre ?? '—' }}</span>
            </div>
            <div class="row">
                <span class="label">Médico:</span>
                <span>{{ $pago->pagable?->medico?->nombre_completo ?? '—' }}</span>
            </div>
            <div class="row">
                <span class="label">Fecha consulta:</span>
                <span>{{ $pago->pagable?->fecha?->format('d/m/Y') ?? '—' }}</span>
            </div>
        </div>
    </div>

    <div class="total">
        TOTAL PAGADO: Bs. {{ number_format($pago->monto, 2) }}
    </div>

    <div class="footer">
        <p>Atendido por: {{ $pago->confirmadoPor?->name }}</p>
        <p>{{ $clinica['nombre'] }} — {{ now()->format('d/m/Y H:i') }}</p>
        <p>¡Gracias por su preferencia!</p>
    </div>
</body>
</html>