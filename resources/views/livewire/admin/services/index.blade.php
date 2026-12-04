@php use App\Services\Formato; @endphp

<section class="flex max-w-[1200px] flex-col gap-5">
    <x-admin.page-header title="Dominio y hosting" subtitle="Renovaciones anuales administradas por Trepstom. Se marcan como “Por vencer” 30 días antes." />

    <div class="flex flex-wrap gap-1.5" role="tablist" aria-label="Filtro de servicios">
        @foreach ($tabs as $key => $tabLabel)
            <button
                type="button"
                role="tab"
                wire:key="tab-{{ $key }}"
                wire:click="setTab('{{ $key }}')"
                aria-selected="{{ $tab === $key ? 'true' : 'false' }}"
                @class([
                    'cursor-pointer rounded-full border px-3.5 py-2 text-[13px] font-semibold',
                    'border-ink bg-ink text-white' => $tab === $key,
                    'border-line bg-white text-text-2 hover:border-line-strong' => $tab !== $key,
                ])
            >{{ $tabLabel }} · {{ $counts[$key] }}</button>
        @endforeach
    </div>

    <div class="overflow-hidden rounded-2xl border border-line bg-white">
        @forelse ($services as $service)
            @php
                $status = $service->status();
                $lastAlert = $service->alerts->first();
                $hasPending = $service->payments->contains(fn ($payment) => ! $payment->isVerified());
            @endphp
            <div wire:key="service-{{ $service->id }}" class="relative flex flex-wrap items-center gap-x-6 gap-y-2.5 border-b border-line-soft px-5 py-4 text-sm hover:bg-row-hover">
                <div class="flex min-w-0 flex-[1_1_200px] flex-col gap-0.5">
                    <a href="{{ route('admin.services.show', $service) }}" wire:navigate class="text-[15px] font-semibold text-ink after:absolute after:inset-0 hover:text-ink">{{ $service->domain }}</a>
                    <span class="text-muted">{{ $service->client->business_name }} · {{ $service->type->label() }}</span>
                </div>
                <div class="flex flex-[1_1_150px] flex-col gap-0.5">
                    <span>Vence {{ Formato::date($service->expires_on) }}</span>
                    <span class="text-[13px] font-semibold {{ $status->textClass() }}">{{ $service->daysLeftText() }}</span>
                </div>
                <div class="flex flex-[1_1_170px] flex-col gap-0.5 text-[13px]">
                    <span class="text-text-2">{{ Formato::money($service->annual_amount) }} / año · {{ $lastAlert ? 'Alertado el '.Formato::date($lastAlert->sent_at) : 'Sin alertas enviadas' }}</span>
                    <span @class(['text-warning' => $hasPending, 'text-muted' => ! $hasPending])>
                        {{ $hasPending ? 'Pago por verificar' : $service->payments->count().' '.($service->payments->count() === 1 ? 'pago verificado' : 'pagos verificados') }}
                    </span>
                </div>
                <div class="relative z-10 ml-auto flex flex-none items-center gap-2.5">
                    <x-admin.pill :tone="$status->tone()">{{ $status->label() }}</x-admin.pill>
                    <x-admin.button size="sm" class="px-4 py-2" wire:click="alert({{ $service->id }})">Alertar</x-admin.button>
                </div>
            </div>
        @empty
            <div class="px-5 py-10 text-center text-[15px] text-muted">No hay servicios en esta lista.</div>
        @endforelse
    </div>
</section>
