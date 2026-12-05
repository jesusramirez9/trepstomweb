{{--
    Documento formal de la propuesta (A4). Se maqueta con tablas porque dompdf no soporta flex ni grid.
    PDF: cabecera y pie fijos (se repiten en cada hoja) y el cuerpo fluye dentro de los márgenes de @page.
    Pantalla ($forScreen): cada página es una hoja A4 con su propia cabecera y pie, útil para ajustar el diseño.
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Propuesta {{ $document['number'] }} · {{ $document['clientBusiness'] }}</title>
    @if ($forScreen)
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600&family=DM+Sans:wght@400;600&display=swap" rel="stylesheet">
    @endif
    <style>
        @unless ($forScreen)
            @font-face { font-family: 'DM Sans'; font-weight: 400; src: url('{{ storage_path('fonts/DMSans-Regular.ttf') }}') format('truetype'); }
            @font-face { font-family: 'DM Sans'; font-weight: 600; src: url('{{ storage_path('fonts/DMSans-SemiBold.ttf') }}') format('truetype'); }
            @font-face { font-family: 'Outfit'; font-weight: 600; src: url('{{ storage_path('fonts/Outfit-SemiBold.ttf') }}') format('truetype'); }

            /* Cabecera: 11 + 8 + 5 + 0.6 mm; cuerpo 12 mm más abajo. Pie: 5 mm × 2 + una línea de 10 pt, con aire. */
            @page { size: A4; margin: 36.6mm 0 26mm 0; }
        @endunless

        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'DM Sans', sans-serif; font-size: 12pt; line-height: 1.55; color: #1F1416; }
        p { margin: 0; }
        ul { margin: 0; padding-left: 5mm; }
        li { margin: 0 0 1mm; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 0; vertical-align: top; }

        .display { font-family: 'Outfit', sans-serif; font-weight: 600; }
        .h1 { margin: 0; font-family: 'Outfit', sans-serif; font-size: 24pt; font-weight: 600; line-height: 1.15; color: #5E0D20; }
        .h2 { margin: 0 0 3mm; font-family: 'Outfit', sans-serif; font-size: 15pt; font-weight: 600; line-height: 1.25; }
        .h2-lg { font-size: 16pt; }
        .eyebrow { font-size: 10pt; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: #B61C32; }
        .strong { font-weight: 600; }
        .muted { color: #5B4A4D; }
        .small { font-size: 11pt; }
        .tiny { font-size: 10pt; }
        .nowrap { white-space: nowrap; }
        .right { text-align: right; }
        .pre { white-space: pre-line; }

        .mt-1 { margin-top: 1mm; }
        .mt-2 { margin-top: 2mm; }
        .mt-3 { margin-top: 3mm; }
        .mt-5 { margin-top: 5mm; }
        .mt-6 { margin-top: 6mm; }

        .card { border: 0.3mm solid #EADFDF; border-radius: 3mm; padding: 4mm 5mm; }
        .grid { border-collapse: separate; border-spacing: 0; }
        .soft { background: #F6E9EA; border-radius: 3mm; }
        .rule-top td { border-top: 0.3mm solid #EADFDF; }
        .rule-bottom td { border-bottom: 0.3mm solid #EADFDF; }
        .dot { width: 2.2mm; height: 2.2mm; border-radius: 1.1mm; margin-top: 2.3mm; background: #B61C32; }
        .dot-dark { background: #5E0D20; }
        .signature-line { height: 14mm; border-bottom: 0.3mm solid #1F1416; }

        /* Cabecera y pie */
        .doc-header { padding: 11mm 0 5mm; border-bottom: 0.6mm solid #B61C32; }
        .doc-header td { vertical-align: middle; }
        .doc-header img { height: 8mm; width: auto; display: block; }
        .doc-header .meta { font-size: 10pt; line-height: 1.35; color: #5B4A4D; white-space: nowrap; text-align: right; }
        .doc-footer { background: #5E0D20; color: #FFFFFF; padding: 5mm 16mm; font-size: 10pt; white-space: nowrap; }
        .doc-footer td { vertical-align: middle; white-space: nowrap; }
        .doc-footer .item { width: 1%; }
        .page-number:after { content: counter(page, decimal-leading-zero) " / {{ sprintf('%02d', $totalPages) }}"; }

        @if ($forScreen)
            html { background: #E9E4E4; }
            body { padding: 10mm 0; }
            .page { position: relative; width: 210mm; height: 297mm; margin: 0 auto 10mm; overflow: hidden; background: #FFFFFF; box-shadow: 0 2mm 8mm rgba(94, 13, 32, 0.12); }
            .page .doc-header { margin: 0 16mm; }
            .page-body { padding: 12mm 16mm 0; }
            .page .doc-footer { position: absolute; left: 0; right: 0; bottom: 0; }
            .signatures { position: absolute; left: 16mm; right: 16mm; bottom: 26mm; }
        @else
            .doc-header { position: fixed; top: -36.6mm; left: 16mm; right: 16mm; }
            .doc-footer { position: fixed; bottom: -26mm; left: 0; right: 0; }
            .page-body { padding: 0 16mm; }
            .page-break { page-break-before: always; }
            .signatures { position: absolute; left: 16mm; right: 16mm; bottom: 8mm; }
        @endif
    </style>
</head>
<body>
    @unless ($forScreen)
        @include('pdf.proposal.header')
        @include('pdf.proposal.footer')
    @endunless

    @foreach ($pages as $page)
        <section @class(['page', 'page-break' => ! $loop->first])>
            @if ($forScreen)
                @include('pdf.proposal.header')
            @endif

            <div class="page-body">
                @include('pdf.proposal.pages.'.$page)
            </div>

            @if ($forScreen)
                @include('pdf.proposal.footer', ['pageLabel' => sprintf('%02d / %02d', $loop->iteration, $totalPages)])
            @endif
        </section>
    @endforeach
</body>
</html>
