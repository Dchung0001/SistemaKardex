<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kardex Valorizado - {{ $product->code }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 10px;
            color: #334155;
            margin: 0;
            padding: 0;
        }
        .header {
            margin-bottom: 20px;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 10px;
        }
        .header table {
            width: 100%;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            color: #1e293b;
            text-transform: uppercase;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
            background: #f8fafc;
            padding: 10px;
            border-radius: 5px;
        }
        .info-table td {
            padding: 3px 0;
        }
        .label {
            font-weight: bold;
            color: #64748b;
            width: 100px;
        }
        .main-table {
            width: 100%;
            border-collapse: collapse;
        }
        .main-table th {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8px;
            padding: 5px;
            border: 1px solid #e2e8f0;
        }
        .main-table td {
            padding: 5px;
            border: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bg-green { background-color: #f0fdf4; }
        .bg-red { background-color: #fef2f2; }
        .bg-blue { background-color: #eff6ff; }
        .font-bold { font-weight: bold; }
        .footer {
            position: fixed;
            bottom: -30px;
            left: 0;
            right: 0;
            height: 30px;
            font-size: 8px;
            text-align: center;
            color: #94a3b8;
            border-top: 1px solid #f1f5f9;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td class="title">Kardex Valorizado</td>
                <td class="text-right" style="font-size: 12px; font-weight: bold; color: #3b82f6;">KARDEX PRO</td>
            </tr>
        </table>
    </div>

    <table class="info-table">
        <tr>
            <td class="label">PRODUCTO:</td>
            <td>{{ "[{$product->code}] {$product->name}" }}</td>
            <td class="label">UNIDAD:</td>
            <td>{{ $product->unit_of_measure }}</td>
        </tr>
        <tr>
            <td class="label">ALMACÉN:</td>
            <td>{{ $warehouse ? $warehouse->name : 'TODOS' }}</td>
            <td class="label">PRECIO BASE:</td>
            <td>S/ {{ number_format($product->price, 2) }}</td>
        </tr>
        <tr>
            <td class="label">FECHA REPORTE:</td>
            <td>{{ date('d/m/Y H:i') }}</td>
            <td class="label">RANGO:</td>
            <td>{{ ($startDate ?: '...') . ' al ' . ($endDate ?: 'Hoy') }}</td>
        </tr>
    </table>

    <table class="main-table">
        <thead>
            <tr>
                <th rowspan="2" style="width: 70px;">Fecha</th>
                <th rowspan="2">Motivo / Documento</th>
                <th colspan="3" class="bg-green">Entradas</th>
                <th colspan="3" class="bg-red">Salidas</th>
                <th colspan="3" class="bg-blue">Saldos</th>
            </tr>
            <tr>
                <th class="bg-green" style="width: 40px;">Cant.</th>
                <th class="bg-green" style="width: 50px;">P.U.</th>
                <th class="bg-green" style="width: 60px;">Total</th>
                <th class="bg-red" style="width: 40px;">Cant.</th>
                <th class="bg-red" style="width: 50px;">P.U.</th>
                <th class="bg-red" style="width: 60px;">Total</th>
                <th class="bg-blue" style="width: 40px;">Cant.</th>
                <th class="bg-blue" style="width: 50px;">P.U.</th>
                <th class="bg-blue" style="width: 60px;">Total</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $running_qty = 0; 
                $product_price = $product->price;
            @endphp
            @foreach($movements as $m)
                @php
                    $is_entry = $m->movement_type === 'entry';
                    $qty = (float)$m->quantity;
                    if ($is_entry) {
                        $running_qty += $qty;
                    } else {
                        $running_qty -= $qty;
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ $m->movement_date->format('d/m/Y') }}<br><span style="font-size: 7px; color: #94a3b8;">{{ $m->movement_date->format('H:i') }}</span></td>
                    <td>
                        <div class="font-bold">{{ strtoupper($m->movement_reason) }}</div>
                        <div style="font-size: 7px; color: #64748b;">{{ $m->warehouse->name }}</div>
                    </td>
                    <!-- ENTRADAS -->
                    <td class="text-center bg-green font-bold">{{ $is_entry ? number_format($qty, 2) : '' }}</td>
                    <td class="text-right bg-green" style="color: #94a3b8;">{{ $is_entry ? number_format($product_price, 2) : '' }}</td>
                    <td class="text-right bg-green font-bold">{{ $is_entry ? number_format($qty * $product_price, 2) : '' }}</td>
                    <!-- SALIDAS -->
                    <td class="text-center bg-red font-bold">{{ !$is_entry ? number_format($qty, 2) : '' }}</td>
                    <td class="text-right bg-red" style="color: #94a3b8;">{{ !$is_entry ? number_format($product_price, 2) : '' }}</td>
                    <td class="text-right bg-red font-bold">{{ !$is_entry ? number_format($qty * $product_price, 2) : '' }}</td>
                    <!-- SALDOS -->
                    <td class="text-center bg-blue font-bold">{{ number_format($running_qty, 2) }}</td>
                    <td class="text-right bg-blue" style="color: #94a3b8;">{{ number_format($product_price, 2) }}</td>
                    <td class="text-right bg-blue font-bold" style="color: #1e3a8a;">{{ number_format($running_qty * $product_price, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Generado automáticamente por el Sistema Kardex Pro el {{ date('d/m/Y H:i:s') }} - Página 1 de 1
    </div>
</body>
</html>
