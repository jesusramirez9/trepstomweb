@php
    use App\Services\Formato;
    $label = 'text-xs font-semibold tracking-[0.06em] text-muted uppercase';
    $whatsApp = $client->phone ? app(\App\Contracts\WhatsAppChannel::class)->normalizePhone($client->phone) : null;
@endphp

<section class="flex max-w-[1100px] flex-col gap-[22px]">
    <a href="{{ route('admin.clients.index') }}" wire:navigate class="self-start text-sm font-semibold">← Clientes</a>

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="flex flex-col gap-1.5">
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="m-0 font-display text-[32px] font-semibold tracking-[-0.01em]">{{ $client->business_name }}</h1>
                <x-admin.pill :tone="$client->status->tone()">{{ $client->status->label() }}</x-admin.pill>
            </div>
            <span class="text-[15px] text-text-2">{{ $client->contact_name }} · {{ $client->rubro->label() }}</span>
        </div>
        @if ($canManageProposals)
            <x-admin.button :href="route('admin.proposals.editor', $client)" wire:navigate>Generar propuesta</x-admin.button>
        @endif
    </div>

    <div class="grid grid-cols-1 items-start gap-[18px] md:grid-cols-3">
        {{-- Datos de contacto --}}
        <div class="flex flex-col gap-3.5 rounded-2xl border border-line bg-white p-[22px]">
            <h2 class="m-0 font-display text-lg font-semibold">Datos de contacto</h2>
            <div class="flex flex-col gap-0.5">
                <span class="{{ $label }}">Correo</span>
                @if ($client->email)
                    <a href="mailto:{{ $client->email }}" class="text-[15px] break-all">{{ $client->email }}</a>
                @else
                    <span class="text-[15px] text-muted">Sin correo</span>
                @endif
            </div>
            <div class="flex flex-col gap-0.5">
                <span class="{{ $label }}">Teléfono</span>
                @if ($whatsApp)
                    <a href="https://wa.me/{{ $whatsApp }}" target="_blank" rel="noopener" class="text-[15px] tabular-nums">{{ $client->phone }}</a>
                @else
                    <span class="text-[15px] text-muted">Sin WhatsApp</span>
                @endif
            </div>
            <div class="flex flex-col gap-0.5">
                <span class="{{ $label }}">Cliente desde</span>
                <span class="text-[15px]">{{ Formato::date($client->created_at) }}</span>
            </div>
            <label class="flex flex-col gap-1.5">
                <span class="{{ $label }}">Notas</span>
                <x-admin.textarea wire:model.blur="notes" rows="4" placeholder="Necesidades, procesos actuales, presupuesto…" class="py-2.5 leading-normal" />
                @error('notes') <span class="text-[13px] font-medium text-brand-red">{{ $message }}</span> @enderror
            </label>
        </div>

        {{-- Propuestas --}}
        <div class="flex min-w-0 flex-col gap-3 rounded-2xl border border-line bg-white p-[22px] md:col-span-2">
            <h2 class="m-0 font-display text-lg font-semibold">Propuestas</h2>
            @forelse ($client->proposals as $proposal)
                <div wire:key="proposal-{{ $proposal->id }}" class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-3.5 border-t border-line-soft py-3.5 sm:grid-cols-[minmax(0,1fr)_auto_auto_auto]">
                    <div class="flex min-w-0 flex-col gap-0.5">
                        <span class="text-[15px] font-semibold">{{ $proposal->plan_name }}</span>
                        <span class="text-[13px] text-muted">{{ $proposal->number }} · {{ Formato::date($proposal->created_at) }}</span>
                        @if ($proposal->needsFollowup())
                            <span class="flex items-center gap-2.5 text-[13px] font-semibold text-warning">
                                Sin respuesta hace {{ $proposal->daysWithoutResponse() }} días
                                @if ($canManageProposals)
                                    <button type="button" wire:click="remind({{ $proposal->id }})" class="cursor-pointer text-[13px] font-semibold text-brand-red hover:text-brand-wine">Recordar</button>
                                @endif
                            </span>
                        @endif
                    </div>
                    <span class="font-display text-[17px] font-semibold tabular-nums">{{ Formato::money($proposal->total()) }}</span>
                    <select
                        wire:change="updateProposalStatus({{ $proposal->id }}, $event.target.value)"
                        @disabled(! $canManageProposals)
                        aria-label="Estado de {{ $proposal->number }}"
                        class="{{ $proposal->status->tone()->classes() }} cursor-pointer rounded-full border-0 py-1.5 pr-7 pl-2.5 text-xs font-semibold outline-none disabled:cursor-default"
                    >
                        @foreach ($proposalStatuses as $status)
                            <option value="{{ $status->value }}" @selected($proposal->status === $status)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                    @if ($canManageProposals)
                        <x-admin.button variant="outline" size="sm" :href="route('admin.proposals.editor', [$client, $proposal])" wire:navigate>Abrir</x-admin.button>
                    @endif
                </div>
            @empty
                <p class="m-0 border-t border-line-soft py-[18px] text-[15px] text-muted">Este cliente aún no tiene propuestas.</p>
            @endforelse
        </div>

        {{-- Dominio y hosting --}}
        <div class="flex flex-col gap-1 rounded-2xl border border-line bg-white p-[22px] md:col-span-3">
            <div class="mb-2 flex items-center justify-between gap-3">
                <h2 class="m-0 font-display text-lg font-semibold">Dominio y hosting</h2>
                <button type="button" wire:click="openServiceModal" class="cursor-pointer text-sm font-semibold text-brand-red hover:text-brand-wine">+ Asignar dominio</button>
            </div>
            @forelse ($client->services as $service)
                <a href="{{ route('admin.services.show', $service) }}" wire:navigate wire:key="service-{{ $service->id }}" class="flex flex-wrap items-center justify-between gap-3.5 border-t border-line-soft py-3 text-ink hover:text-brand-red">
                    <div class="flex flex-col gap-0.5">
                        <span class="text-[15px] font-semibold">{{ $service->domain }}</span>
                        <span class="text-[13px] text-muted">{{ $service->type->label() }} · {{ Formato::money($service->annual_amount) }}</span>
                    </div>
                    <div class="flex items-center gap-3 text-sm">
                        <span class="font-semibold {{ $service->status()->textClass() }}">Vence {{ Formato::date($service->expires_on) }}</span>
                        <x-admin.pill :tone="$service->status()->tone()">{{ $service->status()->label() }}</x-admin.pill>
                    </div>
                </a>
            @empty
                <p class="m-0 rounded-[10px] bg-warning-bg px-4 py-3.5 text-sm text-warning">Este cliente aún no tiene dominio ni hosting asignado.</p>
            @endforelse
        </div>

        {{-- Portal del cliente --}}
        <div class="flex flex-wrap items-center justify-between gap-3.5 rounded-2xl border border-line bg-white p-[22px] md:col-span-3">
            <div class="flex flex-[1_1_300px] flex-col gap-1">
                <h2 class="m-0 font-display text-lg font-semibold">Portal del cliente</h2>
                <span class="text-sm text-text-2">Ve sus propuestas, pagos, accesos y fechas de renovación, y sube sus vouchers.</span>
                @if ($client->portal_invited_at)
                    <span class="text-[13px] font-semibold text-success">Invitación enviada · {{ Formato::date($client->portal_invited_at) }}</span>
                @else
                    <span class="text-[13px] font-semibold text-warning">Aún no invitado</span>
                @endif
            </div>
            <div class="flex flex-wrap gap-2.5">
                <x-admin.button variant="secondary" size="base" :href="route('admin.clients.portal-preview', $client)" target="_blank">Ver como cliente</x-admin.button>
                <x-admin.button size="base" wire:click="invitePortal">Invitar al portal</x-admin.button>
            </div>
        </div>

        {{-- Historial --}}
        <div class="flex flex-col rounded-2xl border border-line bg-white p-[22px] md:col-span-3">
            <h2 class="m-0 mb-4 font-display text-lg font-semibold">Historial</h2>
            @forelse ($client->activities as $event)
                <div wire:key="event-{{ $event->id }}" class="grid grid-cols-[96px_12px_minmax(0,1fr)] gap-3">
                    <span class="text-[13px] text-muted tabular-nums">{{ Formato::date($event->occurred_at) }}</span>
                    <div class="flex flex-col items-center">
                        <span class="mt-1 size-2.5 flex-none rounded-full bg-brand-red"></span>
                        <span class="min-h-4 w-0.5 flex-1 bg-line"></span>
                    </div>
                    <span class="pb-4 text-sm">{{ $event->description }}</span>
                </div>
            @empty
                <p class="m-0 text-[15px] text-muted">Sin movimientos todavía.</p>
            @endforelse
        </div>
    </div>

    <x-admin.modal wire:model="showServiceModal" :title="'Asignar dominio · '.$client->business_name">
        <form wire:submit="saveService" class="flex flex-col gap-3.5">
            @include('livewire.admin.clients.partials.service-fields', ['prefix' => 'serviceForm'])

            <div class="flex flex-wrap justify-end gap-2.5 pt-1.5">
                <x-admin.button variant="outline" size="base" x-on:click="$wire.showServiceModal = false">Cancelar</x-admin.button>
                <x-admin.button type="submit" size="base">Guardar</x-admin.button>
            </div>
        </form>
    </x-admin.modal>
</section>
