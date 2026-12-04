@php
    use App\InquiryStatus;
    use App\Services\Formato;
    $label = 'text-xs font-semibold tracking-[0.06em] text-muted uppercase';
    $selected = $this->selected;
    $whatsApp = $selected?->phone ? app(\App\Contracts\WhatsAppChannel::class)->normalizePhone($selected->phone) : null;
@endphp

<section class="flex max-w-[1280px] flex-col gap-5">
    <x-admin.page-header title="Consultas" subtitle="Mensajes recibidos desde el formulario, la calculadora y la agenda de la web." />

    <div class="flex flex-wrap gap-1.5" role="tablist" aria-label="Bandejas">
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
            >{{ $tabLabel }} · {{ $this->counts[$key] }}</button>
        @endforeach
    </div>

    <div class="flex flex-wrap items-start gap-[18px]">
        {{-- Bandeja --}}
        <div class="flex max-w-[380px] flex-[1_1_300px] flex-col overflow-hidden rounded-2xl border border-line bg-white max-md:max-w-none">
            @forelse ($this->inquiries as $inquiry)
                @php $isSelected = $selected?->is($inquiry); @endphp
                <button
                    type="button"
                    wire:key="inquiry-{{ $inquiry->id }}"
                    wire:click="select({{ $inquiry->id }})"
                    @if ($isSelected) aria-current="true" @endif
                    @class([
                        'flex cursor-pointer flex-col gap-1 border-b border-l-[3px] border-b-line-soft px-4 py-3.5 text-left text-ink hover:bg-row-hover',
                        'border-l-brand-red bg-row-hover' => $isSelected,
                        'border-l-transparent bg-white' => ! $isSelected,
                    ])
                >
                    <span class="flex items-baseline justify-between gap-2">
                        <span @class(['text-[15px]', 'font-bold' => $inquiry->status === InquiryStatus::Nueva, 'font-medium' => $inquiry->status !== InquiryStatus::Nueva])>{{ $inquiry->name }}</span>
                        <span class="text-xs whitespace-nowrap text-muted">{{ Formato::date($inquiry->received_at) }}</span>
                    </span>
                    <span class="text-xs font-semibold text-brand-red">{{ $inquiry->source->label() }} · {{ $inquiry->rubro?->label() ?? 'Sin rubro' }}</span>
                    <span class="truncate text-[13px] text-text-2">{{ $inquiry->message }}</span>
                </button>
            @empty
                <div class="px-4 py-8 text-center text-sm text-muted">Sin consultas en esta bandeja.</div>
            @endforelse
        </div>

        {{-- Detalle --}}
        @if ($selected)
            <div wire:key="detail-{{ $selected->id }}" class="flex min-w-0 flex-[999_1_420px] flex-col gap-5 rounded-2xl border border-line bg-white p-[clamp(20px,3vw,32px)]">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex flex-col gap-1">
                        <h2 class="m-0 font-display text-2xl font-semibold">{{ $selected->name }}</h2>
                        @if ($selected->business_name)
                            <span class="text-[15px] text-text-2">{{ $selected->business_name }}</span>
                        @endif
                    </div>
                    <x-admin.pill :tone="$selected->status->tone()">{{ $selected->status->label() }}</x-admin.pill>
                </div>

                <div class="grid grid-cols-[repeat(auto-fit,minmax(170px,1fr))] gap-3.5 border-y border-line-soft py-4">
                    <div class="flex min-w-0 flex-col gap-0.5">
                        <span class="{{ $label }}">Correo</span>
                        @if ($selected->email)
                            <a href="mailto:{{ $selected->email }}" class="truncate text-sm">{{ $selected->email }}</a>
                        @else
                            <span class="text-sm text-muted">Sin correo</span>
                        @endif
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <span class="{{ $label }}">Teléfono</span>
                        <span class="text-sm">{{ $selected->phone ?? 'Sin teléfono' }}</span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <span class="{{ $label }}">Origen</span>
                        <span class="text-sm">{{ $selected->source->label() }}</span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <span class="{{ $label }}">Recibido</span>
                        <span class="text-sm">{{ Formato::dateTime($selected->received_at) }}</span>
                    </div>
                </div>

                <p class="m-0 text-base leading-[1.65] text-pretty whitespace-pre-wrap">{{ $selected->message }}</p>

                @foreach ($selected->replies as $reply)
                    <div wire:key="reply-{{ $reply->id }}" class="flex flex-col gap-1.5 rounded-xl border border-line bg-bg px-4 py-3.5">
                        <span class="text-xs font-semibold text-muted">Tu respuesta · {{ Formato::dateTime($reply->sent_at) }}</span>
                        <span class="text-sm leading-[1.6] whitespace-pre-wrap">{{ $reply->body }}</span>
                    </div>
                @endforeach

                @if ($replyOpen)
                    <form wire:submit="sendReply" class="flex flex-col gap-2.5">
                        <x-admin.textarea wire:model="replyText" rows="5" placeholder="Escribe tu respuesta…" aria-label="Respuesta" class="rounded-xl px-3.5 py-3 leading-[1.6]" x-init="$el.focus()" />
                        @error('replyText') <span class="text-[13px] font-medium text-brand-red">{{ $message }}</span> @enderror
                        <div class="flex justify-end gap-2.5">
                            <x-admin.button variant="outline" size="base" wire:click="closeReply">Cancelar</x-admin.button>
                            <x-admin.button type="submit" size="base">Enviar respuesta</x-admin.button>
                        </div>
                    </form>
                @endif

                <div class="flex flex-wrap gap-2.5">
                    @if (! $replyOpen && $selected->email)
                        <x-admin.button size="base" wire:click="openReply">Responder por correo</x-admin.button>
                    @endif
                    @if ($whatsApp)
                        <x-admin.button variant="secondary" size="base" href="https://wa.me/{{ $whatsApp }}" target="_blank" rel="noopener">WhatsApp</x-admin.button>
                    @endif
                    @if ($selected->client_id)
                        <x-admin.button variant="secondary" size="base" :href="route('admin.clients.show', $selected->client_id)" wire:navigate>Ver cliente</x-admin.button>
                    @elseif ($canCreateClients)
                        <x-admin.button variant="secondary" size="base" wire:click="convert">Convertir en cliente</x-admin.button>
                    @endif
                    <x-admin.button variant="ghost" size="base" class="ml-auto" wire:click="toggleArchive">
                        {{ $selected->status === InquiryStatus::Archivada ? 'Restaurar' : 'Archivar' }}
                    </x-admin.button>
                </div>
            </div>
        @endif
    </div>
</section>
