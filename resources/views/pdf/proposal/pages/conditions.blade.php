{{-- 05 · Renovación anual (si incluye hosting), medios de pago, condiciones y firmas. --}}
@if ($document['includeHosting'])
    <h1 class="h1" style="font-size: 20pt;">Renovación anual</h1>
    <p class="mt-3">Trepstom administra el dominio y el hosting de su sitio. Se renueva una vez al año desde la fecha de publicación; le avisaremos por correo y WhatsApp antes del vencimiento.</p>

    <div class="soft mt-3" style="padding: 4mm 5mm; color: #5E0D20;">
        <table>
            <tr>
                <td class="strong" style="vertical-align: middle;">Administración de dominio y hosting</td>
                <td class="display right nowrap" style="vertical-align: middle; font-size: 15pt; line-height: 1.2;">{{ $document['hosting'] }}</td>
            </tr>
        </table>
    </div>

    <ul class="small muted mt-3">
        <li>Dominio propio y certificado de seguridad (https)</li>
        <li>Cuentas de correo con su dominio y acceso a webmail</li>
        <li>Accesos de administración y manuales de uso</li>
    </ul>

    <h2 class="h2 mt-6">Medios de pago</h2>
@else
    <h2 class="h2">Medios de pago</h2>
@endif

<table class="grid">
    <tr>
        <td class="card" style="width: 50%;">
            <div class="strong">Yape / Plin</div>
            <div class="small muted mt-1">{{ $settings['yapeText'] }}</div>
        </td>
        <td style="width: 3mm;"></td>
        <td class="card" style="width: 50%;">
            <div class="strong">Transferencia bancaria</div>
            <div class="small muted pre mt-1">{{ $settings['bankText'] }}</div>
        </td>
    </tr>
</table>
<p class="small muted mt-3">Envíe su voucher por WhatsApp, a {{ config('trepstom.remitente.address') }} o súbalo en su portal de cliente.</p>

<h2 class="h2 mt-6" style="margin-bottom: 2mm;">Condiciones</h2>
<ul class="small">
    <li style="margin-bottom: 1.5mm;">El proyecto inicia al confirmarse el primer pago.</li>
    <li style="margin-bottom: 1.5mm;">Los plazos dependen de la entrega oportuna de información, fotos y accesos por parte del cliente.</li>
    <li>El sistema y la información registrada en él son propiedad del cliente.</li>
</ul>

<div class="signatures">
    <table>
        <tr>
            <td style="width: 83mm;">
                <div class="signature-line" style="height: 16mm;"></div>
                <div class="strong mt-1">{{ $document['clientName'] }}</div>
                <div class="tiny muted">{{ $document['clientBusiness'] }} · Aceptación</div>
            </td>
            <td style="width: 12mm;"></td>
            <td style="width: 83mm;">
                <div class="signature-line" style="height: 16mm;"></div>
                <div class="strong mt-1">{{ $settings['signerName'] }}</div>
                <div class="tiny muted">Trepstom</div>
            </td>
        </tr>
    </table>
</div>
