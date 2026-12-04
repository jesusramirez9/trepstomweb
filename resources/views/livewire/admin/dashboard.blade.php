@php use App\Services\Formato; @endphp

<section class="flex max-w-[1200px] flex-col gap-6">
    <x-admin.page-header :title="'Hola, '.$firstName" :subtitle="$today" />

    <div class="grid grid-cols-[repeat(auto-fit,minmax(190px,1fr))] gap-3.5">
        @foreach ($kpis as $kpi)
            <x-admin.stat-card :label="$kpi['label']" :value="$kpi['value']" :sub="$kpi['sub']" />
        @endforeach
    </div>

    <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,400px),1fr))] items-start gap-[18px]">
        <div class="flex flex-col rounded-2xl border border-line bg-white p-[22px]">
            <h2 class="m-0 mb-2 font-display text-lg font-semibold">Requiere atención · {{ count($attention) }}</h2>
            @forelse ($attention as $index => $item)
                <div wire:key="attention-{{ $index }}" class="flex items-center gap-3 border-t border-line-soft py-3">
                    <span class="w-[88px] flex-none rounded-full py-1 text-center text-[11px] font-semibold {{ $tagClasses[$item['tag']] }}">{{ $item['tag'] }}</span>
                    <div class="flex min-w-0 flex-1 flex-col gap-0.5">
                        <span class="text-sm font-semibold">{{ $item['title'] }}</span>
                        <span class="truncate text-[13px] text-muted">{{ $item['sub'] }}</span>
                    </div>
                    @if (isset($item['href']))
                        <x-admin.button variant="secondary" size="sm" class="border!" :href="$item['href']" wire:navigate>{{ $item['action'] }}</x-admin.button>
                    @elseif (isset($item['event']))
                        <x-admin.button variant="secondary" size="sm" class="border!" wire:click="{{ $item['event']['kind'] }}({{ $item['event']['id'] }})">{{ $item['action'] }}</x-admin.button>
                    @endif
                </div>
            @empty
                <p class="m-0 border-t border-line-soft py-4 text-[15px] text-muted">Todo al día.</p>
            @endforelse
        </div>

        <div class="flex flex-col rounded-2xl border border-line bg-white p-[22px]">
            <h2 class="m-0 mb-2 font-display text-lg font-semibold">Actividad reciente</h2>
            @forelse ($activity as $event)
                <div wire:key="activity-{{ $event->id }}" class="flex flex-col gap-0.5 border-t border-line-soft py-2.5">
                    <span class="text-sm">{{ $event->description }}</span>
                    <span class="text-xs text-muted">{{ $event->client->business_name }} · {{ Formato::date($event->occurred_at) }}</span>
                </div>
            @empty
                <p class="m-0 border-t border-line-soft py-4 text-[15px] text-muted">Sin movimientos todavía.</p>
            @endforelse
        </div>
    </div>
</section>
