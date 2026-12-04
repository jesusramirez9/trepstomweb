<x-mail::message>
# {{ $esReprogramacion ? 'Diagnóstico reprogramado' : 'Nuevo diagnóstico agendado' }}

<x-mail::table>
| Campo | Valor |
|:--|:--|
| Nombre | {{ $cita->nombre }} |
| Contacto | {{ $cita->contacto }} |
| Fecha | {{ $fechaLarga }} |
| Hora (Lima) | {{ $cita->hora }} |
</x-mail::table>

Recuerda enviar el enlace de la videollamada y un recordatorio.

{{ config('app.name') }}
</x-mail::message>
