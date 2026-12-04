<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#FBF8F7">
        <meta name="robots" content="noindex, nofollow">

        <title>{{ $title ?? 'Tu portal' }} · Trepstom</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-bg">
        {{ $slot }}

        <x-admin.voucher-viewer />
        <x-admin.toast />
    </body>
</html>
