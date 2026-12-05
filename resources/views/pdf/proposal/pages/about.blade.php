{{-- 02 · ¿Quiénes somos?: presentación, rubros y forma de trabajo. --}}
@php
    $sectors = [
        ['Gimnasios', 'Membresías, cobros recurrentes y control de asistencia.'],
        ['Reposterías', 'Catálogo, pedidos con fecha de entrega e inventario de insumos.'],
        ['Veterinarias', 'Historias clínicas, citas y recordatorios de vacunas.'],
        ['E-commerce', 'Tienda en línea, pagos y stock sincronizado.'],
    ];

    $steps = [
        ['01', 'Diagnóstico', 'Conocemos su proceso actual y definimos qué automatizar primero.'],
        ['02', 'Diseño y desarrollo', 'Construimos la solución y la revisamos con usted en cada avance.'],
        ['03', 'Puesta en marcha', 'Publicamos el sistema, cargamos sus datos y capacitamos a su equipo.'],
        ['04', 'Acompañamiento', 'Soporte, administración de dominio y hosting, y mejoras continuas.'],
    ];
@endphp

<h1 class="h1">¿Quiénes somos?</h1>
<p class="mt-3">Trepstom es una empresa peruana que automatiza procesos de negocios. Diseñamos páginas web, sistemas de gestión y tiendas en línea para que los emprendedores dejen de perder horas en tareas manuales y tengan el control de su negocio desde el celular o la computadora.</p>

<h2 class="h2 h2-lg mt-6">Rubros con los que trabajamos</h2>
<table class="grid">
    @foreach (array_chunk($sectors, 2) as $row)
        @unless ($loop->first)
            <tr><td colspan="3" style="height: 3mm;"></td></tr>
        @endunless
        <tr>
            @foreach ($row as [$name, $description])
                @unless ($loop->first)
                    <td style="width: 3mm;"></td>
                @endunless
                <td class="card" style="width: 50%;">
                    <div class="strong">{{ $name }}</div>
                    <div class="small muted mt-1">{{ $description }}</div>
                </td>
            @endforeach
        </tr>
    @endforeach
</table>

<h2 class="h2 h2-lg mt-6">Cómo trabajamos</h2>
<table>
    @foreach ($steps as [$number, $title, $description])
        <tr @class(['rule-top', 'rule-bottom' => $loop->last])>
            <td class="display" style="width: 16mm; padding: 3mm 0; font-size: 16pt; line-height: 1.3; color: #B61C32;">{{ $number }}</td>
            <td style="padding: 3mm 0;">
                <div class="strong">{{ $title }}</div>
                <div class="small muted">{{ $description }}</div>
            </td>
        </tr>
    @endforeach
</table>
