@props([
    'title',
    'heading',
    'subtitle' => null,
    'eyebrow' => 'Panel de administración',
])

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#FBF8F7">
        <meta name="robots" content="noindex, nofollow">

        <title>{{ $title }} · Trepstom</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen">
        <main class="flex min-h-screen flex-col items-center justify-center gap-6 px-5 py-10">
            <div class="flex flex-col items-center gap-1.5">
                <img src="{{ asset('assets/trepstom-horizontal.svg') }}" alt="Trepstom" class="h-8 w-auto">
                <span class="text-xs font-semibold tracking-[0.08em] text-muted uppercase">{{ $eyebrow }}</span>
            </div>

            <div class="flex w-full max-w-[420px] flex-col gap-5 rounded-2xl border border-line bg-white p-7 sm:p-8">
                <div class="flex flex-col gap-1.5">
                    <h1 class="m-0 font-display text-[26px] font-semibold tracking-[-0.01em]">{{ $heading }}</h1>
                    @if ($subtitle)
                        <p class="m-0 text-[15px] leading-[1.55] text-text-2">{{ $subtitle }}</p>
                    @endif
                </div>

                @if (session('status'))
                    <div role="status" class="rounded-xl bg-success-bg px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
                @endif

                {{ $slot }}
            </div>

            @isset($footer)
                <div class="text-sm text-muted">{{ $footer }}</div>
            @endisset
        </main>

        {{-- Trae Alpine (incluido en Livewire) para el estado de carga de los formularios. --}}
        @livewireScripts
    </body>
</html>
