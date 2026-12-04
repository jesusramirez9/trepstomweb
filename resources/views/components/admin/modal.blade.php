@props([
    'title' => null,
    'subtitle' => null,
    'maxWidth' => 'max-w-[520px]',
])

{{--
    Modal enlazado a una propiedad booleana del componente Livewire:
    <x-admin.modal wire:model="showCreateModal" title="Nuevo cliente"> ... </x-admin.modal>
    Se cierra con Escape o al hacer clic fuera.
--}}
<div
    x-data="{ open: $wire.entangle('{{ $attributes->wire('model')->value() }}') }"
    x-show="open"
    x-on:keydown.escape.window="open = false"
    x-transition.opacity.duration.150ms
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-overlay p-5"
    x-on:click.self="open = false"
>
    <div
        role="dialog"
        aria-modal="true"
        @if ($title) aria-label="{{ $title }}" @endif
        x-trap.noscroll="open"
        {{ $attributes->whereDoesntStartWith('wire:model')->class(['flex max-h-[calc(100vh-40px)] w-full flex-col gap-3.5 overflow-y-auto rounded-[20px] bg-white p-7 shadow-[0_24px_64px_rgb(31_20_22/0.22)]', $maxWidth]) }}
    >
        @if ($title)
            <div class="flex flex-col gap-1">
                <h2 class="m-0 font-display text-[22px] font-semibold">{{ $title }}</h2>
                @if ($subtitle)
                    <span class="text-sm text-muted">{{ $subtitle }}</span>
                @endif
            </div>
        @endif

        {{ $slot }}

        @isset($footer)
            <div class="mt-1 flex flex-wrap justify-end gap-2.5">{{ $footer }}</div>
        @endisset
    </div>
</div>
