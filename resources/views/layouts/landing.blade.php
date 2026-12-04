@props([
    'title' => 'Trepstom · Software y automatización para tu negocio',
    'description' => 'Creamos software a la medida para gimnasios, reposterías, veterinarias, tiendas en línea y cualquier empresa con tareas repetitivas.',
    'image' => null,
    'schema' => [],
])

@php
    $canonical = route('home');
    $image ??= asset(config('landing.seo.imagen'));
@endphp

<!DOCTYPE html>
<html lang="es-PE" prefix="og: https://ogp.me/ns#">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

        <title>{{ $title }}</title>
        <meta name="description" content="{{ $description }}">
        <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
        <link rel="canonical" href="{{ $canonical }}">
        <meta name="author" content="Trepstom">
        <meta name="application-name" content="Trepstom">
        <meta name="apple-mobile-web-app-title" content="Trepstom">
        <meta name="format-detection" content="telephone=no">
        <meta name="theme-color" content="#FBF8F7">

        @if (filled(config('landing.seo.google_verificacion')))
            <meta name="google-site-verification" content="{{ config('landing.seo.google_verificacion') }}">
        @endif
        @if (filled(config('landing.seo.bing_verificacion')))
            <meta name="msvalidate.01" content="{{ config('landing.seo.bing_verificacion') }}">
        @endif

        {{-- Vista previa al compartir el enlace (WhatsApp, Facebook, LinkedIn, X) --}}
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Trepstom">
        <meta property="og:locale" content="es_PE">
        <meta property="og:url" content="{{ $canonical }}">
        <meta property="og:title" content="{{ $title }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:image" content="{{ $image }}">
        <meta property="og:image:type" content="image/png">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="Trepstom: automatizamos lo que hoy te quita horas en tu negocio">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $title }}">
        <meta name="twitter:description" content="{{ $description }}">
        <meta name="twitter:image" content="{{ $image }}">

        <link rel="icon" href="/favicon.ico" sizes="48x48">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="manifest" href="/site.webmanifest">

        @if ($schema !== [])
            <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR) !!}</script>
        @endif

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script src="https://www.google.com/recaptcha/api.js?render=explicit&hl=es" async defer></script>
    </head>
    <body class="min-h-screen">
        {{ $slot }}
    </body>
</html>
