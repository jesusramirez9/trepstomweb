@props(['invalid' => false])

@php
    $model = $attributes->wire('model')->value() ?: $attributes->get('name');
    $hasError = $invalid || ($model && $errors->has($model));
@endphp

<input {{ $attributes->merge(['type' => 'text'])->class([
    'w-full min-w-0 rounded-[10px] border bg-white px-3 py-[11px] text-sm font-normal text-ink outline-none placeholder:text-muted/70 focus:border-brand-red disabled:bg-bg disabled:text-muted',
    'border-brand-red' => $hasError,
    'border-line-strong' => ! $hasError,
]) }}>
