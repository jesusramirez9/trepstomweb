@php use App\Services\Formato; use App\StatusTone; @endphp

<section class="flex max-w-[1200px] flex-col gap-5">
    <x-admin.page-header title="Proyectos" subtitle="Se crean automáticamente cuando marcas una propuesta como aceptada." />

    <div class="overflow-hidden rounded-2xl border border-line bg-white">
        @forelse ($projects as $project)
            <a
                href="{{ route('admin.projects.show', $project) }}"
                wire:navigate
                wire:key="project-{{ $project->id }}"
                class="flex flex-wrap items-center gap-x-7 gap-y-3 border-b border-line-soft px-5 py-[18px] text-ink hover:bg-row-hover hover:text-ink"
            >
                <div class="flex min-w-0 flex-[1_1_200px] flex-col gap-0.5">
                    <span class="text-[15px] font-semibold">{{ $project->name }}</span>
                    <span class="text-sm text-muted">{{ $project->client->business_name }}</span>
                </div>
                <div class="flex flex-[1_1_220px] flex-col gap-1.5">
                    <x-admin.progress :percent="$project->paidPercent()" />
                    <span class="text-[13px] text-text-2">Cobrado {{ Formato::money($project->paidAmount()) }} de {{ Formato::money($project->total) }}</span>
                </div>
                <div class="flex flex-[0_0_110px] flex-col gap-0.5">
                    <span class="text-xs font-semibold tracking-[0.06em] text-muted uppercase">Saldo</span>
                    <span class="font-display text-lg font-semibold tabular-nums">{{ Formato::money($project->balance()) }}</span>
                </div>
                <x-admin.pill class="ml-auto" :tone="$project->isPaid() ? StatusTone::Success : $project->status->tone()">
                    {{ $project->isPaid() ? 'Pagado' : $project->status->label() }}
                </x-admin.pill>
            </a>
        @empty
            <div class="px-5 py-10 text-center text-[15px] text-muted">Aún no hay proyectos.</div>
        @endforelse
    </div>
</section>
