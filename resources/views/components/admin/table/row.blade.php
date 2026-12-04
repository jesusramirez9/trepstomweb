@props(['columns', 'href' => null])

@php
    $classes = ['grid items-center gap-4 border-b border-line-soft px-5 py-3.5 text-sm last:border-b-0', $columns, 'cursor-pointer transition-colors hover:bg-row-hover' => $href !== null];
@endphp

@if ($href)
    <a href="{{ $href }}" wire:navigate {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <div {{ $attributes->class($classes) }}>{{ $slot }}</div>
@endif
