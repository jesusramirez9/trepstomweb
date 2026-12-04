<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#FBF8F7">
        <meta name="robots" content="noindex, nofollow">

        <title>{{ isset($title) ? $title.' · ' : '' }}Trepstom · Panel</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen">
        <div class="flex min-h-screen flex-col items-stretch lg:flex-row" x-data="{ navOpen: false }" x-on:keydown.escape.window="navOpen = false">
            {{-- Barra superior en pantallas angostas: el menú lateral se abre como panel deslizable. --}}
            <header class="sticky top-0 z-30 flex items-center justify-between gap-3 border-b border-line bg-white px-5 py-3 lg:hidden">
                <a href="{{ route('admin.dashboard') }}" wire:navigate>
                    <img src="{{ asset('assets/trepstom-horizontal.svg') }}" alt="Trepstom" class="h-6 w-auto">
                </a>
                <button
                    type="button"
                    x-on:click="navOpen = true"
                    x-bind:aria-expanded="navOpen"
                    aria-controls="admin-sidebar"
                    class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-line-strong bg-white px-3.5 py-[7px] text-[13px] font-semibold text-ink hover:border-brand-red hover:text-brand-red"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
                    Menú
                </button>
            </header>

            <div x-show="navOpen" x-transition.opacity x-on:click="navOpen = false" x-cloak class="fixed inset-0 z-40 bg-overlay lg:hidden"></div>

            <livewire:admin.sidebar />

            <main class="min-w-0 flex-auto px-[clamp(20px,3vw,40px)] pt-8 pb-[60px]">
                {{ $slot }}
            </main>
        </div>

        <livewire:admin.message-modal />
        <livewire:admin.payment-modal />
        <livewire:admin.send-access-modal />
        <x-admin.voucher-viewer />

        <x-admin.toast />
    </body>
</html>
