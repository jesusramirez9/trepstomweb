@props(['label', 'value', 'sub' => null])

<div {{ $attributes->class('flex flex-col gap-1.5 rounded-2xl border border-line bg-white p-[18px]') }}>
    <span class="text-xs font-semibold tracking-[0.06em] text-muted uppercase">{{ $label }}</span>
    <span class="font-display text-[30px] font-semibold tracking-[-0.01em] tabular-nums">{{ $value }}</span>
    @if ($sub)
        <span class="text-[13px] text-muted">{{ $sub }}</span>
    @endif
</div>
