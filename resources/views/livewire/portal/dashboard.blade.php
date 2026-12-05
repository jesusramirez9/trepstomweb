@php
    use App\ProposalStatus;
    use App\Services\Formato;
    $mask = fn (?string $value): string => filled($value) ? ($showPasswords ? $value : '••••••••') : '—';
    $label = 'text-xs font-semibold tracking-[0.06em] text-muted uppercase';
@endphp

<div class="flex min-h-screen flex-col">
    @if ($preview)
        <div class="flex flex-wrap items-center justify-between gap-3 bg-ink px-5 py-2.5 text-[13px] text-white">
            <span>Vista previa del portal de {{ $client->business_name }} · solo lectura</span>
            <a href="{{ route('admin.clients.show', $client) }}" class="rounded-full border border-white/40 px-3.5 py-1.5 text-[13px] font-semibold text-white hover:border-white hover:text-white">Volver al panel</a>
        </div>
    @endif

    <header class="border-b border-line bg-white">
        <div class="mx-auto flex max-w-[960px] items-center justify-between gap-3 px-5 py-4">
            <img src="{{ asset('assets/trepstom-horizontal.svg') }}" alt="Trepstom" class="h-[26px] w-auto">
            <span class="text-sm text-text-2">
                {{ $client->contact_name }} ·
                @if ($preview)
                    <span class="font-semibold text-brand-red">Salir</span>
                @else
                    <button type="button" wire:click="logout" class="cursor-pointer font-semibold text-brand-red hover:text-brand-wine">Salir</button>
                @endif
            </span>
        </div>
    </header>

    <main class="mx-auto flex w-full max-w-[960px] flex-col gap-[22px] px-5 pt-8 pb-16">
        <div class="flex flex-col gap-1">
            <h1 class="m-0 font-display text-[32px] font-semibold tracking-[-0.01em]">Hola, {{ $client->firstName() }}</h1>
            <span class="text-base text-text-2">Aquí tienes todo lo de {{ $client->business_name }} con Trepstom.</span>
        </div>

        {{-- Dominio y hosting --}}
        @foreach ($client->services as $service)
            @php
                $status = $service->status();
                $days = $service->daysLeft();
                $inReview = $service->payments->contains(fn ($payment) => ! $payment->isVerified());
            @endphp
            <div wire:key="service-{{ $service->id }}" class="flex flex-col gap-[18px] rounded-2xl border border-line bg-white p-[22px]">
                <div class="flex flex-wrap items-start justify-between gap-3.5">
                    <div class="flex flex-col gap-1">
                        <span class="{{ $label }}">Tu {{ mb_strtolower($service->type->label()) }}</span>
                        <span class="font-display text-2xl font-semibold break-all">{{ $service->domain }}</span>
                        <span class="text-sm text-text-2">
                            Vence el {{ Formato::date($service->expires_on) }} ·
                            <span class="font-semibold {{ $status->textClass() }}">{{ $days < 0 ? 'Venció hace '.abs($days).' días' : 'Faltan '.$days.' días' }}</span>
                            · {{ Formato::money($service->annual_amount) }} al año
                        </span>
                    </div>
                    <x-admin.pill :tone="$status->tone()">{{ $status->label() }}</x-admin.pill>
                </div>

                @if ($inReview)
                    <span class="self-start rounded-[10px] bg-warning-bg px-3.5 py-2.5 text-sm font-semibold text-warning">Recibimos tu voucher. Lo estamos verificando.</span>
                @else
                    <x-admin.button size="base" class="self-start" wire:click="uploadServiceVoucher({{ $service->id }})" :disabled="$preview">Subir voucher de renovación</x-admin.button>
                @endif

                @if ($service->hasAccessData())
                    <div class="flex flex-col gap-2.5 border-t border-line pt-3.5">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-[15px] font-semibold">Tus accesos</span>
                            <button type="button" wire:click="togglePasswords" class="cursor-pointer text-[13px] font-semibold text-brand-red hover:text-brand-wine">{{ $showPasswords ? 'Ocultar contraseñas' : 'Mostrar contraseñas' }}</button>
                        </div>
                        <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,260px),1fr))] gap-5">
                            @foreach ([
                                'cPanel' => [['Enlace', $service->cpanel_url ?: '—'], ['Usuario', $service->cpanel_user ?: '—'], ['Contraseña', $mask($service->cpanel_password)]],
                                'Webmail' => [['Enlace', $service->webmail_url ?: '—'], ['Correo', $service->mail_user ?: '—'], ['Contraseña', $mask($service->mail_password)]],
                            ] as $group => $rows)
                                <div class="flex flex-col">
                                    <span class="pb-1 text-xs font-semibold tracking-[0.08em] text-brand-red uppercase">{{ $group }}</span>
                                    @foreach ($rows as [$rowLabel, $value])
                                        <div class="flex justify-between gap-3 border-b border-line-soft py-1.5 text-sm">
                                            <span class="text-muted">{{ $rowLabel }}</span>
                                            <span class="text-right font-semibold [overflow-wrap:anywhere]">{{ $value }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endforeach

        {{-- Proyecto --}}
        @if ($client->projects->isNotEmpty())
            <div class="flex flex-col gap-1 rounded-2xl border border-line bg-white p-[22px]">
                <h2 class="m-0 mb-2 font-display text-lg font-semibold">Tu proyecto</h2>
                @foreach ($client->projects as $project)
                    @php $inReview = $project->payments->contains(fn ($payment) => ! $payment->isVerified()); @endphp
                    <div wire:key="project-{{ $project->id }}" class="flex flex-wrap items-center gap-x-6 gap-y-3 border-t border-line-soft py-3.5">
                        <div class="flex flex-[1_1_240px] flex-col gap-2">
                            <span class="text-[15px] font-semibold">{{ $project->name }}</span>
                            <x-admin.progress :percent="$project->paidPercent()" />
                            <span class="text-[13px] text-text-2">Pagado {{ Formato::money($project->paidAmount()) }} de {{ Formato::money($project->total) }} · Saldo {{ Formato::money($project->balance()) }}</span>
                        </div>
                        @if ($inReview)
                            <span class="rounded-[10px] bg-warning-bg px-3 py-2 text-[13px] font-semibold text-warning">Voucher en revisión</span>
                        @elseif ($project->balance() > 0)
                            <x-admin.button size="base" wire:click="uploadProjectVoucher({{ $project->id }})" :disabled="$preview">Subir voucher</x-admin.button>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Propuestas --}}
        @if ($client->proposals->isNotEmpty())
            <div class="flex flex-col gap-1 rounded-2xl border border-line bg-white p-[22px]">
                <h2 class="m-0 mb-2 font-display text-lg font-semibold">Propuestas</h2>
                @foreach ($client->proposals as $proposal)
                    <div wire:key="proposal-{{ $proposal->id }}" class="flex flex-wrap items-center gap-x-[18px] gap-y-2.5 border-t border-line-soft py-3.5">
                        <div class="flex flex-[1_1_200px] flex-col gap-0.5">
                            <span class="text-[15px] font-semibold">{{ $proposal->plan_name }}</span>
                            <span class="text-[13px] text-muted">{{ $proposal->number }}</span>
                        </div>
                        <span class="font-display text-lg font-semibold tabular-nums">{{ Formato::money($proposal->total()) }}</span>
                        <x-admin.pill :tone="$proposal->status->tone()">{{ $proposal->status->label() }}</x-admin.pill>
                        @if (in_array($proposal->status, [ProposalStatus::Enviada, ProposalStatus::Aceptada], true))
                            <a href="{{ $preview ? route('admin.proposals.pdf', $proposal) : route('portal.proposals.pdf', $proposal) }}" class="font-semibold">Descargar PDF</a>
                        @endif
                        @if ($proposal->status === ProposalStatus::Enviada)
                            <x-admin.button size="base" wire:click="acceptProposal({{ $proposal->id }})" wire:confirm="¿Aceptas la propuesta {{ $proposal->number }}?" :disabled="$preview">Aceptar propuesta</x-admin.button>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Manuales --}}
        <div class="flex flex-col gap-1 rounded-2xl border border-line bg-white p-[22px]">
            <h2 class="m-0 mb-2 font-display text-lg font-semibold">Manuales</h2>
            @forelse ($manuals as $manual)
                <div wire:key="manual-{{ $manual->id }}" class="flex items-center justify-between gap-3 border-t border-line-soft py-3 text-sm">
                    <span class="min-w-0 truncate">{{ $manual->name }}</span>
                    <a href="{{ route('files.manual', $manual) }}" target="_blank" rel="noopener" class="flex-none font-semibold">Descargar</a>
                </div>
            @empty
                <p class="m-0 border-t border-line-soft py-3 text-sm text-muted">Te enviaremos los manuales de uso junto con tus accesos.</p>
            @endforelse
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-brand-wine px-[22px] py-[18px] text-white">
            <span class="text-[15px]">¿Tienes dudas? Escríbenos.</span>
            <a href="https://wa.me/{{ $whatsApp }}" target="_blank" rel="noopener" class="rounded-full bg-white px-[18px] py-2.5 text-sm font-semibold text-brand-wine hover:bg-tint hover:text-brand-wine">WhatsApp {{ $whatsAppVisible }}</a>
        </div>
    </main>

    @unless ($preview)
        <livewire:admin.payment-modal :from-portal="true" />
    @endunless
</div>
