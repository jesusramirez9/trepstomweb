{{-- 03 · Solución propuesta: plan, qué incluye, adicionales (sin monto) y alcance. --}}
<div class="eyebrow">Solución propuesta</div>
<h1 class="h1 mt-2">{{ $document['planName'] }}</h1>
@if ($document['planDescription'] !== '')
    <p class="muted mt-2">{{ $document['planDescription'] }}</p>
@endif

<h2 class="h2 mt-6">Qué incluye</h2>
<table>
    @foreach ($document['planItems'] as $item)
        <tr class="rule-top">
            <td style="width: 6.2mm; padding: 2.5mm 0;"><div class="dot"></div></td>
            <td style="padding: 2.5mm 0;">{{ $item }}</td>
        </tr>
    @endforeach
</table>

@if ($document['lines'] !== [])
    <h2 class="h2 mt-6">Adicionales</h2>
    <table>
        @foreach ($document['lines'] as $line)
            <tr class="rule-top">
                <td style="width: 6.2mm; padding: 2.5mm 0;"><div class="dot dot-dark"></div></td>
                <td style="padding: 2.5mm 0;">{{ $line['description'] }}</td>
            </tr>
        @endforeach
    </table>
@endif

<table class="grid mt-6">
    <tr>
        <td class="soft" style="width: 50%; padding: 5mm;">
            <div class="strong" style="color: #5E0D20;">Incluye</div>
            <ul class="small mt-2">
                <li>Configuración inicial y carga de datos</li>
                <li>Capacitación a su equipo</li>
                <li>Puesta en marcha y acompañamiento</li>
                <li>Soporte por 3 meses tras la entrega</li>
            </ul>
        </td>
        <td style="width: 5mm;"></td>
        <td class="card" style="width: 50%; padding: 5mm;">
            <div class="strong">No incluye</div>
            <ul class="small muted mt-2">
                <li>Funciones no descritas en esta propuesta</li>
                <li>Comisiones de pasarelas de pago</li>
                <li>Fotografía y redacción de contenidos</li>
            </ul>
        </td>
    </tr>
</table>

<p class="small muted mt-6">Si durante la implementación surgen nuevas necesidades, se evaluarán juntos. Las mejoras menores se realizan sin costo; los desarrollos adicionales se cotizan por separado.</p>
