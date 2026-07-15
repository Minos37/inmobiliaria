<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Pago - {{ str_pad($pago->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 14px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #14b8a6; padding-bottom: 10px; }
        .title { font-size: 24px; font-weight: bold; color: #1f2937; margin: 0; }
        .subtitle { font-size: 14px; color: #6b7280; margin: 5px 0; }
        .info-table { w-full; border-collapse: collapse; margin-bottom: 20px; width: 100%; }
        .info-table th, .info-table td { text-align: left; padding: 8px; vertical-align: top; }
        .info-table th { width: 150px; color: #4b5563; font-weight: bold; }
        .amount-box { text-align: right; margin-top: 30px; padding: 15px; background-color: #f3f4f6; border-radius: 8px; font-size: 18px; }
        .amount-box strong { font-size: 24px; color: #14b8a6; }
        .footer { text-align: center; margin-top: 50px; font-size: 12px; color: #9ca3af; border-top: 1px solid #e5e7eb; padding-top: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">RECIBO DE PAGO</h1>
        <p class="subtitle">Comprobante N° {{ str_pad($pago->id, 6, '0', STR_PAD_LEFT) }}</p>
    </div>

    <table class="info-table">
        <tr>
            <th>Proyecto:</th>
            <td>{{ $proyecto->nombre }}</td>
        </tr>
        <tr>
            <th>Cliente:</th>
            <td>{{ $pago->cliente->apellidos }}, {{ $pago->cliente->nombres }} (DNI: {{ $pago->cliente->dni }})</td>
        </tr>
        <tr>
            <th>Lote:</th>
            <td>Mz. {{ $pago->lote->manzana ?? 'N/A' }} - Lote {{ $pago->lote->numero ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Fecha de Pago:</th>
            <td>{{ \Carbon\Carbon::parse($pago->fecha_pago)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <th>Concepto:</th>
            <td>{{ $pago->notas ?: 'Pago de cuota' }}</td>
        </tr>
    </table>

    <div class="amount-box">
        TOTAL PAGADO: <strong>$ {{ number_format($pago->monto, 2) }}</strong>
    </div>

    <div class="footer">
        Este documento es un comprobante de recepción de dinero válido para <strong>{{ $proyecto->nombre }}</strong>.<br>
        Generado el {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
