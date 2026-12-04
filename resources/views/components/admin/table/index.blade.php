@props(['minWidth' => 'min-w-[860px]'])

{{--
    Tabla del panel: tarjeta con scroll horizontal propio y filas en CSS grid.
    Cada pantalla pasa su plantilla de columnas a <x-admin.table.head> y <x-admin.table.row>.
--}}
<div {{ $attributes->class('overflow-x-auto rounded-2xl border border-line bg-white') }}>
    <div class="{{ $minWidth }}">
        {{ $slot }}
    </div>
</div>
