{{-- 01 · Carta de presentación (opcional, según el ajuste "Mostrar carta"). --}}
<p class="muted nowrap">Lima, {{ $document['issuedFull'] }}</p>

<div class="mt-5">
    <div class="eyebrow">Señores</div>
    <div class="display mt-1" style="font-size: 18pt; line-height: 1.2;">{{ $document['clientBusiness'] }}</div>
    <div class="muted mt-1">Atención: {{ $document['clientName'] }}</div>
</div>

<p class="mt-5">En Trepstom agradecemos la oportunidad de presentarle esta propuesta y el interés en automatizar los procesos de su negocio con nosotros.</p>

<p class="mt-5">Nuestro objetivo es entregarle una herramienta sencilla de usar y hecha a la medida de su operación diaria, que reemplace las tareas repetitivas, los cuadernos y las hojas de cálculo por un sistema que trabaje por usted. Con ella podrá:</p>

<ul class="mt-5" style="padding-left: 6mm;">
    <li style="margin-bottom: 1.5mm;">Tener su información ordenada y disponible en todo momento.</li>
    <li style="margin-bottom: 1.5mm;">Automatizar cobros, recordatorios y tareas que hoy hace a mano.</li>
    <li>Dedicar más tiempo a atender a sus clientes y hacer crecer su negocio.</li>
</ul>

<p class="mt-5">En las páginas siguientes encontrará el detalle de la solución, la inversión y las condiciones del servicio. Quedamos atentos a sus comentarios para ajustar lo que sea necesario.</p>

<div style="margin-top: 11mm;">
    <div>Atentamente,</div>
    <div class="signature-line mt-1" style="width: 55mm;"></div>
    <div class="display mt-1" style="font-size: 13pt;">{{ $settings['signerName'] }}</div>
    <div class="muted">{{ $settings['signerRole'] }}</div>
    <div class="muted nowrap">{{ config('trepstom.remitente.address') }} · {{ config('trepstom.whatsapp_visible') }}</div>
</div>
