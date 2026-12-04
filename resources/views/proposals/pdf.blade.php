{{-- PDF de la propuesta (dompdf). Mismo diseño que la vista previa, con tablas porque dompdf no soporta flex. --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Propuesta {{ $document['number'] }}</title>
    <style>
        @page { margin: 48px 52px; }
        * { box-sizing: border-box; }
        body { font-family: 'Helvetica', sans-serif; font-size: 12.5px; color: #1F1416; margin: 0; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 0; }
        .muted { color: #6B5A5D; }
        .text-2 { color: #5B4A4D; }
        .right { text-align: right; }
        .eyebrow { font-size: 10.5px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; color: #B61C32; }
        h1 { margin: 6px 0 4px; font-size: 22px; letter-spacing: -0.2px; }
        .head-cell { padding: 9px 0; border-bottom: 1px solid #1F1416; font-size: 10.5px; font-weight: bold; letter-spacing: 0.8px; text-transform: uppercase; color: #6B5A5D; }
        .row-cell { padding: 11px 0; border-bottom: 1px solid #EADFDF; }
        ul { margin: 6px 0 0; padding-left: 14px; color: #5B4A4D; font-size: 11.5px; }
        li { margin-bottom: 2px; }
        .totals td { padding: 3px 0; color: #5B4A4D; }
        .total-row td { padding-top: 8px; border-top: 1px solid #1F1416; color: #1F1416; }
        .total-row .total-amount { font-size: 20px; font-weight: bold; color: #5E0D20; }
        .hosting { margin-top: 22px; background: #F6E9EA; color: #5E0D20; border-radius: 8px; }
        .hosting td { padding: 12px 14px; }
        .notes { margin: 22px 0 0; color: #5B4A4D; line-height: 1.6; white-space: pre-wrap; }
        .footer { margin-top: 26px; border-top: 1px solid #EADFDF; font-size: 11px; color: #6B5A5D; }
        .footer td { padding-top: 14px; }
    </style>
</head>
<body>
    <table>
        <tr>
            <td>
                @if ($logo)
                    <img src="{{ $logo }}" alt="Trepstom" style="height: 26px;">
                @else
                    <span style="font-size: 22px; font-weight: bold; color: #B61C32;">Trepstom</span>
                @endif
            </td>
            <td class="right text-2" style="font-size: 11.5px; line-height: 1.5;">
                <strong style="color: #1F1416;">{{ $document['number'] }}</strong><br>
                Emitida: {{ $document['issued'] }}<br>
                Válida hasta: {{ $document['validUntil'] }}
            </td>
        </tr>
    </table>

    <div style="margin-top: 26px;">
        <span class="eyebrow">Propuesta tentativa</span>
        <h1>{{ $document['planName'] }} para {{ $document['clientBusiness'] }}</h1>
        <span class="text-2">Atención: {{ $document['clientName'] }}</span>
    </div>

    <table style="margin-top: 24px;">
        <tr>
            <td class="head-cell">Concepto</td>
            <td class="head-cell right">Monto</td>
        </tr>
        <tr>
            <td class="row-cell">
                <strong>{{ $document['planName'] }}</strong>
                <ul>
                    @foreach ($document['planItems'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
            <td class="row-cell right" style="white-space: nowrap;">{{ $document['planPrice'] }}</td>
        </tr>
        @foreach ($document['lines'] as $line)
            <tr>
                <td class="row-cell">{{ $line['description'] }}</td>
                <td class="row-cell right" style="white-space: nowrap;">{{ $line['amount'] }}</td>
            </tr>
        @endforeach
    </table>

    <table style="width: 260px; margin: 14px 0 0 auto;" class="totals">
        <tr><td>Subtotal</td><td class="right">{{ $document['subtotal'] }}</td></tr>
        @if ($document['discountPercent'] > 0)
            <tr><td>Descuento {{ rtrim(rtrim(number_format($document['discountPercent'], 2), '0'), '.') }}%</td><td class="right">− {{ $document['discount'] }}</td></tr>
        @endif
        <tr class="total-row">
            <td><strong>Total (pago único)</strong></td>
            <td class="right total-amount">{{ $document['total'] }}</td>
        </tr>
    </table>

    @if ($document['includeHosting'])
        <table class="hosting">
            <tr>
                <td>Administración anual de dominio y hosting</td>
                <td class="right" style="white-space: nowrap;"><strong>{{ $document['hosting'] }}</strong></td>
            </tr>
        </table>
    @endif

    @if ($document['notes'] !== '')
        <p class="notes">{{ $document['notes'] }}</p>
    @endif

    <table class="footer">
        <tr>
            <td>{{ config('trepstom.remitente.address') }}</td>
            <td style="text-align: center;">{{ config('trepstom.whatsapp_visible') }}</td>
            <td class="right">trepstom.com</td>
        </tr>
    </table>
</body>
</html>
