@php
    use App\MessageChannel;
    use App\Services\Formato;
    use App\StatusTone;
    $label = 'text-xs font-semibold tracking-[0.06em] text-muted uppercase';
    $status = $service->status();
    $passwordType = $showPasswords ? 'text' : 'password';
@endphp

<section class="flex max-w-[1100px] flex-col gap-[22px]">
    <a href="{{ route('admin.services.index') }}" wire:navigate class="self-start text-sm font-semibold">← Dominio y hosting</a>

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="flex flex-col gap-1.5">
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="m-0 font-display text-[32px] font-semibold tracking-[-0.01em] break-all">{{ $service->domain }}</h1>
                <x-admin.pill :tone="$status->tone()">{{ $status->label() }}</x-admin.pill>
            </div>
            <a href="{{ route('admin.clients.show', $service->client) }}" wire:navigate class="self-start text-[15px] text-text-2 hover:text-brand-red">
                {{ $service->type->label() }} · {{ $service->client->business_name }} · {{ $service->client->contact_name }}
            </a>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <x-admin.button variant="secondary" wire:click="registerPayment">Registrar pago</x-admin.button>
            <x-admin.button wire:click="alertClient">Alertar al cliente</x-admin.button>
        </div>
    </div>

    <div class="grid grid-cols-[repeat(auto-fit,minmax(180px,1fr))] gap-3.5">
        <div class="flex flex-col gap-1 rounded-[14px] border border-line bg-white p-[18px]">
            <span class="{{ $label }}">Vence</span>
            <span class="font-display text-[22px] font-semibold">{{ Formato::date($service->expires_on) }}</span>
            <span class="text-[13px] font-semibold {{ $status->textClass() }}">{{ $service->daysLeftText() }}</span>
        </div>
        <div class="flex flex-col gap-1 rounded-[14px] border border-line bg-white p-[18px]">
            <span class="{{ $label }}">Renovación</span>
            <span class="font-display text-[22px] font-semibold">{{ Formato::money($service->annual_amount) }} / año</span>
        </div>
        <div class="flex flex-col gap-1.5 rounded-[14px] border border-line bg-white p-[18px]">
            <span class="{{ $label }}">Alertas enviadas</span>
            @forelse ($service->alerts as $alert)
                <span wire:key="alert-{{ $alert->id }}" class="text-sm">{{ Formato::date($alert->sent_at) }} · {{ MessageChannel::describe($alert->channels) }}</span>
            @empty
                <span class="text-sm text-muted">Ninguna todavía</span>
            @endforelse
        </div>
    </div>

    <div class="flex flex-col gap-4 rounded-2xl border border-line bg-white p-[22px]">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-col gap-1">
                <h2 class="m-0 font-display text-lg font-semibold">Accesos y manuales</h2>
                @if ($lastDelivery)
                    <span class="text-[13px] font-semibold text-success">Accesos enviados el {{ Formato::date($lastDelivery->sent_at) }} {{ \App\Services\ActivityRecorder::viaChannels($lastDelivery->channels) }}</span>
                @else
                    <span class="text-[13px] font-semibold text-warning">Accesos pendientes de enviar</span>
                @endif
            </div>
            @if ($canPasswords)
                <div class="flex flex-wrap gap-2.5">
                    <x-admin.button variant="secondary" size="base" class="border!" wire:click="togglePasswords">{{ $showPasswords ? 'Ocultar contraseñas' : 'Mostrar contraseñas' }}</x-admin.button>
                    <x-admin.button size="base" wire:click="sendAccess">Enviar accesos</x-admin.button>
                </div>
            @endif
        </div>

        @if ($canPasswords)
            <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,260px),1fr))] gap-5">
                <div class="flex flex-col gap-2.5">
                    <span class="text-xs font-semibold tracking-[0.08em] text-brand-red uppercase">cPanel</span>
                    <x-admin.field label="URL de acceso" name="access.cpanel_url">
                        <x-admin.input wire:model.blur="access.cpanel_url" class="py-2.5" placeholder="https://" />
                    </x-admin.field>
                    <x-admin.field label="Usuario" name="access.cpanel_user">
                        <x-admin.input wire:model.blur="access.cpanel_user" class="py-2.5" autocomplete="off" />
                    </x-admin.field>
                    <x-admin.field label="Contraseña" name="access.cpanel_password">
                        <x-admin.input :type="$passwordType" wire:model.blur="access.cpanel_password" class="py-2.5" autocomplete="new-password" :placeholder="$showPasswords ? '' : ($service->cpanel_password ? '•••••••• (escribe para cambiarla)' : 'Sin contraseña')" />
                    </x-admin.field>
                </div>
                <div class="flex flex-col gap-2.5">
                    <span class="text-xs font-semibold tracking-[0.08em] text-brand-red uppercase">Webmail</span>
                    <x-admin.field label="URL de acceso" name="access.webmail_url">
                        <x-admin.input wire:model.blur="access.webmail_url" class="py-2.5" placeholder="https://" />
                    </x-admin.field>
                    <x-admin.field label="Cuenta de correo" name="access.mail_user">
                        <x-admin.input wire:model.blur="access.mail_user" class="py-2.5" autocomplete="off" />
                    </x-admin.field>
                    <x-admin.field label="Contraseña" name="access.mail_password">
                        <x-admin.input :type="$passwordType" wire:model.blur="access.mail_password" class="py-2.5" autocomplete="new-password" :placeholder="$showPasswords ? '' : ($service->mail_password ? '•••••••• (escribe para cambiarla)' : 'Sin contraseña')" />
                    </x-admin.field>
                </div>
            </div>
        @else
            <p class="m-0 rounded-[10px] bg-neutral-bg px-4 py-3.5 text-sm text-neutral">Tu rol no tiene permiso para ver ni enviar contraseñas.</p>
        @endif
    </div>

    <div class="flex flex-col gap-1 rounded-2xl border border-line bg-white p-[22px]">
        <h2 class="m-0 mb-2 font-display text-lg font-semibold">Pagos por año</h2>
        @forelse ($service->payments as $payment)
            @php $period = Formato::date($payment->period_start).' – '.Formato::date($payment->period_end); @endphp
            <div wire:key="payment-{{ $payment->id }}" class="flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-line-soft py-3.5 text-sm">
                <div class="flex min-w-0 flex-[1_1_220px] flex-col gap-0.5">
                    <span class="font-semibold">{{ $period }}</span>
                    <span class="text-[13px] text-text-2">{{ Formato::money($payment->amount) }} · Pagado el {{ Formato::date($payment->paid_at) }} · {{ $payment->method->label() }}{{ $payment->uploaded_by_client ? ' · Subido por el cliente' : '' }}</span>
                </div>
                @if ($payment->voucher_path)
                    <x-admin.voucher-link :url="route('files.service-voucher', $payment)" :name="(string) $payment->voucher_name" :period="$period" />
                @endif
                <div class="ml-auto flex flex-none items-center gap-2">
                    <x-admin.pill :tone="$payment->isVerified() ? StatusTone::Success : StatusTone::Warning">{{ $payment->isVerified() ? 'Verificado' : 'Por verificar' }}</x-admin.pill>
                    @if (! $payment->isVerified() && $canVerify)
                        <button type="button" wire:click="verify({{ $payment->id }})" class="cursor-pointer rounded-full border border-success bg-white px-3 py-1.5 text-xs font-semibold whitespace-nowrap text-success hover:bg-success-bg data-loading:opacity-60">Verificar</button>
                    @endif
                </div>
            </div>
        @empty
            <p class="m-0 py-[18px] text-[15px] text-muted">Sin pagos registrados.</p>
        @endforelse
    </div>
</section>
