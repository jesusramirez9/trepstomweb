@props(['url', 'name', 'period' => ''])

{{-- Enlace que abre el visor de vouchers (imagen en el modal, PDF en otra pestaña). --}}
@php
    $isImage = in_array(strtolower(pathinfo((string) $name, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp', 'gif', 'heic'], true);
@endphp

<button
    type="button"
    x-on:click="$dispatch('open-voucher', @js(['url' => $url, 'name' => $name, 'period' => $period, 'isImage' => $isImage]))"
    {{ $attributes->class('max-w-[220px] cursor-pointer truncate border-0 bg-transparent p-0 text-left text-sm font-semibold text-brand-red hover:text-brand-wine') }}
>{{ $name }}</button>
