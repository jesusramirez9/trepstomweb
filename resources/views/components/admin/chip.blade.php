@props(['active' => false])

{{-- Filtro o pestaña tipo píldora (rubros, pestañas de Consultas y Dominio y hosting). --}}
<button type="button" @if ($active) aria-pressed="true" @endif {{ $attributes->class([
    'cursor-pointer rounded-full border px-3.5 py-2 text-[13px] font-semibold whitespace-nowrap transition-colors',
    'border-ink bg-ink text-white' => $active,
    'border-line bg-white text-text-2 hover:border-line-strong' => ! $active,
]) }}>{{ $slot }}</button>
