@props([
    'label' => null,
    'name' => null,
    'hint' => null,
])

{{-- Etiqueta + control + mensaje de error de validación del campo "name". --}}
<label {{ $attributes->class('flex min-w-0 flex-col gap-1.5 text-[13px] font-semibold text-text-2') }}>
    @if ($label)
        <span>{{ $label }}</span>
    @endif

    {{ $slot }}

    @if ($hint)
        <span class="text-xs font-normal text-muted">{{ $hint }}</span>
    @endif

    @if ($name)
        @error($name)
            <span class="text-[13px] font-medium text-brand-red">{{ $message }}</span>
        @enderror
    @endif
</label>
