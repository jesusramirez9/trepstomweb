@props(['title' => null])

{{-- Tarjeta blanca con borde de 1px y rounded-2xl, sin sombra. --}}
<section {{ $attributes->class('flex flex-col rounded-2xl border border-line bg-white p-[22px]') }}>
    @if ($title || isset($actions))
        <div class="mb-2 flex flex-wrap items-center justify-between gap-2.5">
            @if ($title)
                <h2 class="m-0 font-display text-lg font-semibold">{{ $title }}</h2>
            @endif

            @isset($actions)
                <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
            @endisset
        </div>
    @endif

    {{ $slot }}
</section>
