@props(['percent' => 0])

{{-- Barra de avance de lo cobrado. --}}
<div {{ $attributes->class('h-2 w-full overflow-hidden rounded-full bg-line-soft') }} role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $percent }}">
    <div class="h-full rounded-full bg-success" style="width: {{ max(0, min(100, (int) $percent)) }}%"></div>
</div>
