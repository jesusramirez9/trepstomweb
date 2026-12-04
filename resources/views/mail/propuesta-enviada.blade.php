<x-mail::message>
Hola {{ $firstName }},

Te compartimos la propuesta **{{ $proposal->number }}** que preparamos para **{{ $proposal->client->business_name }}**: {{ $proposal->plan_name }} por **{{ $total }}** (pago único).

Encontrarás el detalle completo en el PDF adjunto. La propuesta es válida hasta el {{ $validUntil }}.

Si tienes dudas o quieres ajustar algo, responde este correo o escríbenos al {{ config('trepstom.whatsapp_visible') }}.

Saludos,<br>
Equipo Trepstom
</x-mail::message>
