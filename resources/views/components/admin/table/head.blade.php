@props(['columns'])

<div {{ $attributes->class(['grid gap-4 border-b border-line px-5 py-3 text-xs font-semibold tracking-[0.06em] text-muted uppercase', $columns]) }}>
    {{ $slot }}
</div>
