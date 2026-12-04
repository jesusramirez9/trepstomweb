@php use App\Services\Formato; @endphp

<section class="flex max-w-[1200px] flex-col gap-5">
    <x-admin.page-header title="Ingresos" subtitle="Solo cuenta cobros con voucher verificado.">
        <x-slot:actions>
            <div class="flex flex-wrap items-center gap-2.5">
                <div class="flex gap-1.5" role="tablist" aria-label="Año">
                    @foreach ($years as $option)
                        <button
                            type="button"
                            role="tab"
                            wire:key="year-{{ $option }}"
                            wire:click="setYear({{ $option }})"
                            aria-selected="{{ $year === $option ? 'true' : 'false' }}"
                            @class([
                                'cursor-pointer rounded-full border px-3.5 py-2 text-[13px] font-semibold',
                                'border-ink bg-ink text-white' => $year === $option,
                                'border-line bg-white text-text-2 hover:border-line-strong' => $year !== $option,
                            ])
                        >{{ $option }}</button>
                    @endforeach
                </div>
                <x-admin.button variant="secondary" size="base" class="border!" :href="route('admin.revenue.export', ['anio' => $year])">Exportar a Excel</x-admin.button>
            </div>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="grid grid-cols-[repeat(auto-fit,minmax(190px,1fr))] gap-3.5">
        @foreach ($kpis as $kpi)
            <div class="flex flex-col gap-1.5 rounded-2xl border border-line bg-white p-[18px]">
                <span class="text-xs font-semibold tracking-[0.06em] text-muted uppercase">{{ $kpi['label'] }}</span>
                <span class="font-display text-[28px] font-semibold tabular-nums">{{ Formato::money($kpi['value']) }}</span>
                <span class="text-[13px] text-muted">{{ $kpi['sub'] }}</span>
            </div>
        @endforeach
    </div>

    <div class="flex flex-col gap-4 rounded-2xl border border-line bg-white p-[22px]">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="m-0 font-display text-lg font-semibold">Por mes</h2>
            <div class="flex gap-4 text-[13px] text-text-2">
                <span class="flex items-center gap-1.5"><span class="size-3 rounded-[3px] bg-brand-red"></span>Proyectos</span>
                <span class="flex items-center gap-1.5"><span class="size-3 rounded-[3px] bg-[#E8B4BB]"></span>Renovaciones</span>
            </div>
        </div>

        {{-- Barras apiladas en HTML; el detalle exacto está en la tabla mensual de abajo. --}}
        <div class="grid grid-cols-12 items-end gap-1 sm:gap-2" role="img" aria-label="Ingresos verificados por mes de {{ $year }}: proyectos y renovaciones. El detalle está en la tabla.">
            @foreach ($months as $month)
                @php
                    $projectsHeight = $month['projects'] / $max * 100;
                    $renewalsHeight = $month['renewals'] / $max * 100;
                @endphp
                <div wire:key="bar-{{ $month['month'] }}" class="group relative flex flex-col items-stretch gap-1.5" x-data="{ tip: false }" x-on:mouseenter="tip = true" x-on:mouseleave="tip = false">
                    <div class="flex h-[200px] flex-col justify-end gap-0.5 overflow-hidden rounded-md bg-bg">
                        @if ($month['renewals'] > 0)
                            <div class="rounded-t-[4px] bg-[#E8B4BB]" style="height: {{ $renewalsHeight }}%"></div>
                        @endif
                        @if ($month['projects'] > 0)
                            <div @class(['bg-brand-red', 'rounded-t-[4px]' => $month['renewals'] <= 0]) style="height: {{ $projectsHeight }}%"></div>
                        @endif
                    </div>
                    <span class="text-center text-xs text-muted">{{ $month['label'] }}</span>
                    @if ($month['total'] > 0)
                        <div x-show="tip" x-cloak class="pointer-events-none absolute bottom-[calc(100%+6px)] left-1/2 z-10 flex -translate-x-1/2 flex-col gap-0.5 rounded-[10px] border border-line bg-white px-3 py-2 text-xs whitespace-nowrap text-ink shadow-[0_8px_24px_rgb(31_20_22/0.12)]">
                            <span class="font-semibold">{{ ucfirst($month['label']) }} {{ $year }} · {{ Formato::money($month['total']) }}</span>
                            <span class="text-text-2">Proyectos {{ Formato::money($month['projects']) }}</span>
                            <span class="text-text-2">Renovaciones {{ Formato::money($month['renewals']) }}</span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
        <span class="text-[13px] text-muted">Promedio en meses con ingresos: {{ Formato::money($average) }}</span>
    </div>

    <div class="flex flex-col overflow-x-auto rounded-2xl border border-line bg-white p-[22px]">
        <div class="flex min-w-[480px] flex-col">
            <div class="grid grid-cols-[minmax(0,1.4fr)_repeat(3,minmax(0,1fr))] gap-3 border-b border-line pb-2.5 text-xs font-semibold tracking-[0.06em] text-muted uppercase">
                <span>Mes</span><span class="text-right">Proyectos</span><span class="text-right">Renovaciones</span><span class="text-right">Total</span>
            </div>
            @forelse ($activeMonths as $month)
                <div wire:key="row-{{ $month['month'] }}" class="grid grid-cols-[minmax(0,1.4fr)_repeat(3,minmax(0,1fr))] gap-3 border-b border-line-soft py-3 text-sm tabular-nums">
                    <span class="font-semibold">{{ ucfirst($month['label']) }} {{ $year }}</span>
                    <span class="text-right">{{ Formato::money($month['projects']) }}</span>
                    <span class="text-right">{{ Formato::money($month['renewals']) }}</span>
                    <span class="text-right font-semibold">{{ Formato::money($month['total']) }}</span>
                </div>
            @empty
                <p class="m-0 py-[18px] text-[15px] text-muted">Sin ingresos verificados en este año.</p>
            @endforelse
        </div>
    </div>
</section>
