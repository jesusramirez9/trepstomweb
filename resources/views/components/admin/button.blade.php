@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

{{--
    Botón píldora del panel.
    variant: primary (rojo), secondary (borde), outline (borde que se pone rojo al pasar), danger (texto rojo), ghost.
    size: md (12px 20px, 15px), base (11px 18px, 14px; pies de modal) o sm (7px 14px, 13px).
    Mientras Livewire procesa la acción, el botón queda deshabilitado y atenuado (data-loading).
--}}

@php
    $classes = \Illuminate\Support\Arr::toCssClasses([
        'group inline-flex cursor-pointer items-center justify-center gap-2 rounded-full font-semibold whitespace-nowrap transition-colors disabled:cursor-not-allowed disabled:opacity-60 data-loading:pointer-events-none data-loading:opacity-60',
        'px-5 py-3 text-[15px]' => $size === 'md',
        'px-[18px] py-[11px] text-sm' => $size === 'base',
        'px-3.5 py-[7px] text-[13px]' => $size === 'sm',
        'border-0 bg-brand-red text-white hover:bg-brand-wine' => $variant === 'primary',
        'border-[1.5px] border-line-strong bg-white text-ink hover:border-ink' => $variant === 'secondary',
        'border border-line-strong bg-white text-ink hover:border-brand-red hover:text-brand-red' => $variant === 'outline',
        'border border-line-strong bg-white text-brand-red hover:border-brand-red' => $variant === 'danger',
        'border-0 bg-transparent text-text-2 hover:text-brand-red' => $variant === 'ghost',
    ]);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>
        <svg class="hidden size-4 animate-spin group-data-loading:inline-block" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity="0.25" stroke-width="3" />
            <path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
        </svg>
        {{ $slot }}
    </button>
@endif
