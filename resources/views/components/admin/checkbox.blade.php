@props(['label'])

<label class="inline-flex cursor-pointer items-center gap-2 text-sm font-semibold text-ink">
    <input type="checkbox" {{ $attributes->class('size-[18px] cursor-pointer accent-brand-red') }}>
    <span>{{ $label }}</span>
</label>
