<x-mail::message>
# Nuevo lead ({{ $lead->origen->value }})

<x-mail::table>
| Campo | Valor |
|:--|:--|
@if ($lead->nombre)
| Nombre | {{ $lead->nombre }} |
@endif
@if ($lead->empresa)
| Empresa | {{ $lead->empresa }} |
@endif
| Correo | {{ $lead->email }} |
@if ($lead->telefono)
| Teléfono | {{ $lead->telefono }} |
@endif
@if ($lead->rubro)
| Rubro | {{ $lead->rubro }} |
@endif
@if ($lead->plan)
| Plan | {{ $lead->plan }} |
@endif
@foreach ($lead->meta ?? [] as $clave => $valor)
| {{ str_replace('_', ' ', ucfirst($clave)) }} | {{ $valor }} |
@endforeach
</x-mail::table>

@if ($lead->mensaje)
**Mensaje:**

{{ $lead->mensaje }}
@endif

{{ config('app.name') }}
</x-mail::message>
