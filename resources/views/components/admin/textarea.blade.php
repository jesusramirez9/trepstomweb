@props(['invalid' => false, 'rows' => 4])

@php
    $model = $attributes->wire('model')->value();
    $hasError = $invalid || ($model && $errors->has($model));
@endphp

<textarea rows="{{ $rows }}" {{ $attributes->class([
    'w-full min-w-0 resize-y rounded-[10px] border bg-white px-3 py-[11px] text-sm leading-[1.55] font-normal text-ink outline-none placeholder:text-muted/70 focus:border-brand-red',
    'border-brand-red' => $hasError,
    'border-line-strong' => ! $hasError,
]) }}>{{ $slot }}</textarea>
