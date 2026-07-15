<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Flujo de Caja - {{ $mes }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #0f172a; padding-bottom: 10px; }
        .title { font-size: 20px; font-weight: bold; margin: 0; }
        .subtitle { font-size: 12px; color: #6b7280; margin: 5px 0; }
        
        .summary-box { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .summary-box td { padding: 10px; text-align: center; border: 1px solid #e5e7eb; background: #f9fafb; font-size: 14px; }
        .summary-box strong { display: block; font-size: 18px; margin-top: 5px; }
        .text-green { color: #10b981; }
        .text-red { color: #ef4444; }
        
        .section-title { font-size: 14px; font-weight: bold; background: #0f172a; color: white; padding: 5px 10px; margin-top: 20px; }
        
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th, .data-table td { border: 1px solid #e5e7eb; padding: 6px; text-align: left; }
        .data-table th { background-color: #f3f4f6; }
        .amount-col { text-align: right; white-space: nowrap; }
        
        .footer { text-align: center; margin-top: 40px; font-size: 10px; color: #9ca3af; border-top: 1px solid #e5e7eb; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">REPORTE FINANCIERO MENSUAL</h1>
        <p class="subtitle">Proyecto: {{ $proyecto->nombre }} | Mes: {{ \Carbon\Carbon::parse($mes . '-01')->translatedFormat('F Y') }}</p>
    </div>

    <table class="summary-box">
        <tr>
            <td>Ingresos Totales<strong class="text-green">$ {{ number_format($ingresosMes, 2) }}</strong></td>
            <td>Egresos Totales<strong class="text-red">$ {{ number_format($egresosMes, 2) }}</strong></td>
            <td>Balance (Rentabilidad)<strong class="{{ $balanceMes >= 0 ? 'text-green' : 'text-red' }}">$ {{ number_format($balanceMes, 2) }}</strong></td>
        </tr>
    </table>

    <div class="section-title">Detalle de Ingresos</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="15%">Fecha</th>
                <th width="70%">Concepto</th>
                <th width="15%" class="amount-col">Monto ($)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ingresos as $ingreso)
            <tr>
                <td>{{ \Carbon\Carbon::parse($ingreso->fecha)->format('d/m/Y') }}</td>
                <td>{{ $ingreso->concepto }}</td>
                <td class="amount-col">{{ number_format($ingreso->monto, 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" style="text-align: center; color: #9ca3af;">No hay ingresos este mes</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">Detalle de Egresos</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="15%">Fecha</th>
                <th width="20%">Categoría</th>
                <th width="50%">Descripción</th>
                <th width="15%" class="amount-col">Monto ($)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($egresos as $egreso)
            <tr>
                <td>{{ \Carbon\Carbon::parse($egreso->fecha)->format('d/m/Y') }}</td>
                <td>{{ $egreso->categoria }}</td>
                <td>{{ $egreso->descripcion }}</td>
                <td class="amount-col">{{ number_format($egreso->monto, 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; color: #9ca3af;">No hay egresos este mes</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Generado el {{ now()->format('d/m/Y H:i') }} - Sistema Inmobiliaria
    </div>
</body>
</html>
