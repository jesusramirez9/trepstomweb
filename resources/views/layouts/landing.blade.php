@props([
    'title' => 'Trepstom · Software y automatización para tu negocio',
    'description' => 'Creamos software a la medida para gimnasios, reposterías, veterinarias, tiendas en línea y cualquier empresa con tareas repetitivas.',
])

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="description" content="{{ $description }}">
        <meta name="theme-color" content="#FBF8F7">

        <title>{{ $title }}</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script src="https://www.google.com/recaptcha/api.js?render=explicit&hl=es" async defer></script>
    </head>
    <body class="min-h-screen">
        {{ $slot }}
    </body>
</html>
