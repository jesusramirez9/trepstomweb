{{-- 04 · Propuesta de inversión: conceptos, totales, vigencia y forma de pago. --}}
<table>
    <tr>
        <td style="vertical-align: bottom;"><h1 class="h1">Propuesta de inversión</h1></td>
        <td class="tiny muted right nowrap" style="vertical-align: bottom; padding-bottom: 1mm;">Emitida: {{ $document['issuedFull'] }}</td>
    </tr>
</table>

<div class="mt-6" style="background: #1F1416; color: #FFFFFF; border-radius: 2mm 2mm 0 0; padding: 2.5mm 4mm;">
    <table>
        <tr class="tiny strong" style="letter-spacing: 0.06em; text-transform: uppercase;">
            <td>Concepto</td>
            <td class="right">Monto</td>
        </tr>
    </table>
</div>
<table>
    <tr class="rule-bottom">
        <td class="strong" style="padding: 3.5mm 4mm;">{{ $document['planName'] }}</td>
        <td class="right nowrap" style="padding: 3.5mm 4mm;">{{ $document['planPrice'] }}</td>
    </tr>
    @foreach ($document['lines'] as $line)
        <tr class="rule-bottom">
            <td style="padding: 3.5mm 4mm;">{{ $line['description'] }}</td>
            <td class="right nowrap" style="padding: 3.5mm 4mm;">{{ $line['amount'] }}</td>
        </tr>
    @endforeach
</table>

<table style="width: 88mm; margin-left: 90mm;">
    <tr class="muted">
        <td class="nowrap" style="padding: 4mm 0 0 4mm;">Subtotal</td>
        <td class="right nowrap" style="padding: 4mm 4mm 0 0;">{{ $document['subtotal'] }}</td>
    </tr>
    @if ($document['hasDiscount'])
        <tr class="muted">
            <td class="nowrap" style="padding: 1.5mm 0 0 4mm;">Descuento {{ $document['discountLabel'] }}%</td>
            <td class="right nowrap" style="padding: 1.5mm 4mm 0 0;">− {{ $document['discount'] }}</td>
        </tr>
    @endif
    <tr><td colspan="2" style="height: 1.5mm;"></td></tr>
    <tr>
        <td class="strong nowrap" style="padding: 2mm 0 0 4mm; border-top: 0.4mm solid #1F1416; vertical-align: bottom;">Total inversión</td>
        <td class="display right nowrap" style="padding: 2mm 4mm 0 0; border-top: 0.4mm solid #1F1416; font-size: 20pt; line-height: 1.2; color: #5E0D20;">{{ $document['total'] }}</td>
    </tr>
    @if ($settings['igvNote'] !== \App\ProposalIgvNote::SinNota)
        <tr>
            <td colspan="2" class="tiny muted right" style="padding: 1.5mm 4mm 0 0;">{{ $settings['igvNote']->label() }}</td>
        </tr>
    @endif
</table>

<div class="mt-6" style="background: #5E0D20; color: #FFFFFF; border-radius: 3mm; padding: 5mm 6mm;">
    <table>
        <tr>
            <td class="nowrap" style="vertical-align: middle;">
                <div class="tiny" style="letter-spacing: 0.08em; text-transform: uppercase; color: #E7CFD3;">Inversión única</div>
                <div class="display" style="font-size: 22pt; line-height: 1.2;">{{ $document['total'] }}</div>
            </td>
            <td class="right nowrap" style="vertical-align: middle;">
                <div class="tiny" style="letter-spacing: 0.08em; text-transform: uppercase; color: #E7CFD3;">Propuesta válida hasta</div>
                <div class="display" style="font-size: 16pt; line-height: 1.2;">{{ $document['validUntilFull'] }}</div>
            </td>
        </tr>
    </table>
</div>

<h2 class="h2 mt-6">Forma de pago</h2>
<table>
    <tr class="rule-top">
        <td style="padding: 3mm 0;">
            <div class="strong">Primer pago · 50%</div>
            <div class="small muted">Al aceptar la propuesta, para iniciar el proyecto</div>
        </td>
        <td class="strong right nowrap" style="padding: 3mm 0; vertical-align: middle;">{{ $document['firstPayment'] }}</td>
    </tr>
    <tr class="rule-top rule-bottom">
        <td style="padding: 3mm 0;">
            <div class="strong">Segundo pago · 50%</div>
            <div class="small muted">A la entrega y puesta en marcha</div>
        </td>
        <td class="strong right nowrap" style="padding: 3mm 0; vertical-align: middle;">{{ $document['secondPayment'] }}</td>
    </tr>
</table>

@if ($document['notes'] !== '')
    <p class="small muted pre mt-6">{{ $document['notes'] }}</p>
@endif
