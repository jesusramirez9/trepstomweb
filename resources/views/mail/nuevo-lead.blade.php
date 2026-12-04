<x-mail::message>
# Nueva consulta ({{ $inquiry->source->label() }})

<x-mail::table>
| Campo | Valor |
|:--|:--|
| Nombre | {{ $inquiry->name }} |
@if ($inquiry->business_name)
| Empresa | {{ $inquiry->business_name }} |
@endif
@if ($inquiry->email)
| Correo | {{ $inquiry->email }} |
@endif
@if ($inquiry->phone)
| Teléfono | {{ $inquiry->phone }} |
@endif
@if ($inquiry->meta['rubro_indicado'] ?? null)
| Rubro | {{ $inquiry->meta['rubro_indicado'] }} |
@endif
@if ($inquiry->meta['plan'] ?? null)
| Plan | {{ $inquiry->meta['plan'] }} |
@endif
</x-mail::table>

@if ($inquiry->message)
**Mensaje:**

{{ $inquiry->message }}
@endif

<x-mail::button :url="route('admin.inquiries.index', ['consulta' => $inquiry->id])">
Abrir en Consultas
</x-mail::button>

{{ config('app.name') }}
</x-mail::message>
