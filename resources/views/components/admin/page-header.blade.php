@props(['title', 'subtitle' => null])

<div {{ $attributes->class('flex flex-wrap items-end justify-between gap-4') }}>
    <div class="flex min-w-0 flex-col gap-1">
        @isset($before)
            {{ $before }}
        @endisset
        <h1 class="m-0 font-display text-[32px] font-semibold tracking-[-0.01em]">{{ $title }}</h1>
        @if ($subtitle)
            <span class="text-[15px] text-text-2">{{ $subtitle }}</span>
        @endif
    </div>

    @isset($actions)
        <div class="flex flex-wrap gap-2.5">{{ $actions }}</div>
    @endisset
</div>
