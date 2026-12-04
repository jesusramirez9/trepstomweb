@props(['name'])

<span {{ $attributes->class('flex size-9 flex-none items-center justify-center rounded-full bg-brand-wine font-display font-semibold text-white') }} aria-hidden="true">{{ mb_strtoupper(mb_substr(trim($name), 0, 1)) }}</span>
