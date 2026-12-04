<x-mail::message>
# Renovaciones de dominio y hosting

Este es el resumen de hoy. Desde el panel puedes avisar a cada cliente con "Alertar".

@if ($upcoming->isNotEmpty())
## Por vencer

<x-mail::table>
| Dominio | Cliente | Vence | Falta |
|:--|:--|:--|:--|
@foreach ($upcoming as $service)
| {{ $service->domain }} | {{ $service->client->business_name }} | {{ \App\Services\Formato::date($service->expires_on) }} | {{ $service->daysLeft() }} {{ $service->daysLeft() === 1 ? 'día' : 'días' }} |
@endforeach
</x-mail::table>
@endif

@if ($expired->isNotEmpty())
## Vencidos

<x-mail::table>
| Dominio | Cliente | Venció |
|:--|:--|:--|
@foreach ($expired as $service)
| {{ $service->domain }} | {{ $service->client->business_name }} | {{ \App\Services\Formato::date($service->expires_on) }} |
@endforeach
</x-mail::table>
@endif

<x-mail::button :url="route('admin.services.index')">
Abrir Dominio y hosting
</x-mail::button>

Equipo Trepstom
</x-mail::message>
