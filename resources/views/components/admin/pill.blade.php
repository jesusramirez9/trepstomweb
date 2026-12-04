@props(['tone' => \App\StatusTone::Neutral])

{{-- Etiqueta de estado tipo píldora. tone: un App\StatusTone o su valor ("success", "warning"...). --}}
@php
    $tone = $tone instanceof \App\StatusTone ? $tone : (\App\StatusTone::tryFrom((string) $tone) ?? \App\StatusTone::Neutral);
@endphp

<span {{ $attributes->class(['inline-flex items-center justify-self-start rounded-full px-2.5 py-1 text-xs font-semibold whitespace-nowrap', $tone->classes()]) }}>{{ $slot }}</span>
