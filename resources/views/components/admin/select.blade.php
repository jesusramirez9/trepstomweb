@props(['invalid' => false])

@php
    $model = $attributes->wire('model')->value();
    $hasError = $invalid || ($model && $errors->has($model));
@endphp

<select {{ $attributes->class([
    'w-full min-w-0 cursor-pointer rounded-[10px] border bg-white px-3 py-[11px] text-sm font-normal text-ink outline-none focus:border-brand-red',
    'border-brand-red' => $hasError,
    'border-line-strong' => ! $hasError,
]) }}>
    {{ $slot }}
</select>
