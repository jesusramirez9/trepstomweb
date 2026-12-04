@php
    use App\Services\Formato;
    use App\StatusTone;
    $label = 'text-xs font-semibold tracking-[0.06em] text-muted uppercase';
    $pending = $project->pendingVerificationAmount();
@endphp

<section class="flex max-w-[1100px] flex-col gap-[22px]">
    <a href="{{ route('admin.projects.index') }}" wire:navigate class="self-start text-sm font-semibold">← Proyectos</a>

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="flex flex-col gap-1.5">
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="m-0 font-display text-[32px] font-semibold tracking-[-0.01em]">{{ $project->name }}</h1>
                <x-admin.pill :tone="$project->isPaid() ? StatusTone::Success : $project->status->tone()">
                    {{ $project->isPaid() ? 'Pagado' : $project->status->label() }}
                </x-admin.pill>
            </div>
            @can('view', $project->client)
                <a href="{{ route('admin.clients.show', $project->client) }}" wire:navigate class="self-start text-[15px] text-text-2 hover:text-brand-red">{{ $project->client->business_name }}</a>
            @else
                <span class="text-[15px] text-text-2">{{ $project->client->business_name }}</span>
            @endcan
        </div>
        <div class="flex flex-wrap gap-2.5">
            <x-admin.button variant="secondary" size="base" class="border!" wire:click="sendWelcome">Enviar bienvenida</x-admin.button>
            <x-admin.button variant="secondary" size="base" class="border!" wire:click="collectBalance">Cobrar saldo</x-admin.button>
            <x-admin.button size="base" wire:click="registerPayment">Registrar cobro</x-admin.button>
        </div>
    </div>

    <div class="grid grid-cols-[repeat(auto-fit,minmax(180px,1fr))] gap-3.5">
        <div class="flex flex-col gap-1 rounded-2xl border border-line bg-white p-[18px]">
            <span class="{{ $label }}">Total</span>
            <span class="font-display text-2xl font-semibold tabular-nums">{{ Formato::money($project->total) }}</span>
        </div>
        <div class="flex flex-col gap-1 rounded-2xl border border-line bg-white p-[18px]">
            <span class="{{ $label }}">Cobrado</span>
            <span class="font-display text-2xl font-semibold text-success tabular-nums">{{ Formato::money($project->paidAmount()) }}</span>
            <span class="text-[13px] text-muted">{{ $pending > 0 ? Formato::money($pending).' por verificar' : 'Sin cobros por verificar' }}</span>
        </div>
        <div class="flex flex-col gap-1 rounded-2xl border border-line bg-white p-[18px]">
            <span class="{{ $label }}">Saldo</span>
            <span class="font-display text-2xl font-semibold text-brand-wine tabular-nums">{{ Formato::money($project->balance()) }}</span>
        </div>
        <div class="flex flex-col gap-2 rounded-2xl border border-line bg-white p-[18px]">
            <span class="{{ $label }}">Estado</span>
            <x-admin.select wire:model.live="status" aria-label="Estado del proyecto">
                @foreach ($statuses as $projectStatus)
                    <option value="{{ $projectStatus->value }}">{{ $projectStatus->label() }}</option>
                @endforeach
            </x-admin.select>
        </div>
    </div>

    <div class="flex flex-col rounded-2xl border border-line bg-white p-[22px]">
        <h2 class="m-0 mb-2 font-display text-lg font-semibold">Cobros</h2>
        @forelse ($project->payments as $payment)
            <div wire:key="payment-{{ $payment->id }}" class="flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-line-soft py-3.5 text-sm">
                <div class="flex min-w-0 flex-[1_1_220px] flex-col gap-0.5">
                    <span class="font-semibold">{{ $payment->concept }}</span>
                    <span class="text-[13px] text-text-2">{{ Formato::money($payment->amount) }} · Pagado el {{ Formato::date($payment->paid_at) }} · {{ $payment->method->label() }}{{ $payment->uploaded_by_client ? ' · Subido por el cliente' : '' }}</span>
                </div>
                @if ($payment->voucher_path)
                    <x-admin.voucher-link :url="route('files.project-voucher', $payment)" :name="(string) $payment->voucher_name" :period="$project->name.' · '.$payment->concept" />
                @endif
                <div class="ml-auto flex flex-none items-center gap-2">
                    <x-admin.pill :tone="$payment->isVerified() ? StatusTone::Success : StatusTone::Warning">{{ $payment->isVerified() ? 'Verificado' : 'Por verificar' }}</x-admin.pill>
                    @if (! $payment->isVerified())
                        @can('verifyPayment', $project)
                            <button type="button" wire:click="verify({{ $payment->id }})" class="cursor-pointer rounded-full border border-success bg-white px-3 py-1.5 text-xs font-semibold whitespace-nowrap text-success hover:bg-success-bg data-loading:opacity-60">Verificar</button>
                        @endcan
                    @endif
                </div>
            </div>
        @empty
            <p class="m-0 border-t border-line-soft py-4 text-[15px] text-muted">Sin cobros registrados.</p>
        @endforelse
    </div>
</section>
