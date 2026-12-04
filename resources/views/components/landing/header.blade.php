@props(['enlaces'])

<header
    x-data="{ open: false }"
    x-on:keydown.escape.window="open = false"
    x-on:resize.window="if (window.innerWidth >= 1024) open = false"
    class="sticky top-0 z-20 border-b border-line bg-[rgba(251,248,247,0.92)] backdrop-blur-[10px]"
>
    <div class="mx-auto flex max-w-[1200px] flex-wrap items-center justify-between gap-x-6 px-[18px] py-3.5 md:px-6">
        <a href="#inicio" class="flex">
            <img src="{{ asset('images/trepstom-horizontal.svg') }}" alt="Trepstom" width="139" height="30" class="block h-[30px] w-auto">
        </a>

        {{-- Móvil y tablet --}}
        <div class="flex items-center gap-2 lg:hidden">
            <a href="#contacto" class="flex min-h-11 items-center rounded-full bg-brand-red px-4 text-sm font-semibold text-white transition-colors hover:bg-brand-wine">
                Cotizar
            </a>
            <button
                type="button"
                x-on:click="open = ! open"
                x-bind:aria-expanded="open.toString()"
                aria-controls="menu-movil"
                aria-label="Menú"
                class="flex size-11 cursor-pointer flex-col items-center justify-center gap-1 rounded-full border-[1.5px] border-line-strong bg-white"
            >
                <span class="block h-0.5 w-[18px] rounded-sm bg-ink transition duration-200" x-bind:class="open && 'translate-y-1.5 rotate-45'"></span>
                <span class="block h-0.5 w-[18px] rounded-sm bg-ink transition duration-200" x-bind:class="open && 'opacity-0'"></span>
                <span class="block h-0.5 w-[18px] rounded-sm bg-ink transition duration-200" x-bind:class="open && '-translate-y-1.5 -rotate-45'"></span>
            </button>
        </div>

        <nav id="menu-movil" x-show="open" x-cloak class="flex basis-full flex-col pt-2 pb-3 lg:hidden" aria-label="Menú principal">
            @foreach ([...$enlaces, '#contacto' => 'Contacto'] as $href => $etiqueta)
                <a href="{{ $href }}" x-on:click="open = false" class="border-b border-line py-3.5 font-display text-[22px] font-medium text-ink">
                    {{ $etiqueta }}
                </a>
            @endforeach
        </nav>

        {{-- Escritorio --}}
        <nav class="hidden flex-wrap items-center gap-7 text-[15px] font-medium lg:flex" aria-label="Menú principal">
            @foreach ($enlaces as $href => $etiqueta)
                <a href="{{ $href }}" class="text-ink transition-colors hover:text-brand-red">{{ $etiqueta }}</a>
            @endforeach
            <a href="#contacto" class="rounded-full bg-brand-red px-[18px] py-2.5 font-semibold text-white transition-colors hover:bg-brand-wine">
                Cotizar proyecto
            </a>
        </nav>
    </div>
</header>
