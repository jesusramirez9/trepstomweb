<section class="flex max-w-[1280px] flex-col gap-[22px]">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="flex flex-col gap-1.5">
            <a href="{{ route('admin.clients.show', $client) }}" wire:navigate class="self-start text-sm font-semibold">← {{ $client->business_name }}</a>
            <h1 class="m-0 font-display text-[30px] font-semibold tracking-[-0.01em]">Propuesta {{ $number }}</h1>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <x-admin.button variant="secondary" wire:click="saveDraft">Guardar borrador</x-admin.button>
            <x-admin.button variant="secondary" wire:click="downloadPdf">Descargar PDF</x-admin.button>
            @if ($opensWhatsApp)
                {{-- Solo WhatsApp: la pestaña se abre en el clic para que el navegador no la bloquee. --}}
                <x-admin.button
                    x-data="{ sending: false }"
                    x-bind:disabled="sending"
                    x-bind:data-loading="sending"
                    x-on:click="sending = true; const tab = window.open('', '_blank'); $wire.send().then((url) => { url ? tab.location.href = url : tab.close(); }).finally(() => sending = false);"
                >Enviar al cliente</x-admin.button>
            @else
                <x-admin.button wire:click="send">Enviar al cliente</x-admin.button>
            @endif
        </div>
    </div>

    @if ($errors->any())
        <div role="alert" class="rounded-xl bg-tint px-4 py-3 text-sm font-medium text-brand-red">Revisa los campos marcados antes de guardar.</div>
    @endif

    <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,440px),1fr))] items-start gap-6">
        <div class="flex flex-col gap-[18px]">
            {{-- Plan base --}}
            <div class="flex flex-col gap-3.5 rounded-2xl border border-line bg-white p-[22px]">
                <h2 class="m-0 font-display text-lg font-semibold">Plan base</h2>
                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                    @foreach ($plans as $plan)
                        <button
                            type="button"
                            wire:key="plan-{{ $plan->key }}"
                            wire:click="selectPlan('{{ $plan->key }}')"
                            @class([
                                'flex cursor-pointer flex-col gap-1 rounded-xl border-[1.5px] p-3.5 text-left text-ink',
                                'border-brand-red bg-[#FBF1F2]' => $form->plan_key === $plan->key,
                                'border-line bg-white hover:border-line-strong' => $form->plan_key !== $plan->key,
                            ])
                            @if ($form->plan_key === $plan->key) aria-pressed="true" @endif
                        >
                            <span class="text-sm font-semibold">{{ $plan->name }}</span>
                            <span class="font-display text-lg font-semibold text-brand-red">{{ \App\Services\Formato::money($form->plan_key === $plan->key ? $form->plan_price : $plan->price) }}</span>
                        </button>
                    @endforeach
                </div>
                <ul class="m-0 flex list-disc flex-col gap-1 pl-[18px] text-sm text-text-2">
                    @foreach ($form->plan_items as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>

            {{-- Adicionales --}}
            <div class="flex flex-col gap-3 rounded-2xl border border-line bg-white p-[22px]">
                <div class="flex items-center justify-between">
                    <h2 class="m-0 font-display text-lg font-semibold">Adicionales</h2>
                    <button type="button" wire:click="addItem" class="cursor-pointer text-sm font-semibold text-brand-red hover:text-brand-wine">+ Agregar ítem</button>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($extras as $extra)
                        <button type="button" wire:key="extra-{{ $extra->id }}" wire:click="addExtra({{ $extra->id }})" class="cursor-pointer rounded-full border border-dashed border-line-strong bg-white px-3 py-1.5 text-[13px] font-semibold text-text-2 hover:border-brand-red hover:text-brand-red">+ {{ $extra->name }} · {{ \App\Services\Formato::money($extra->price) }}</button>
                    @endforeach
                </div>
                @forelse ($form->items as $index => $item)
                    <div wire:key="item-{{ $index }}" class="grid grid-cols-[minmax(0,1fr)_120px_36px] items-start gap-2">
                        <x-admin.field name="form.items.{{ $index }}.description">
                            <x-admin.input wire:model.live.debounce.400ms="form.items.{{ $index }}.description" placeholder="Descripción" class="py-2.5" aria-label="Descripción" />
                        </x-admin.field>
                        <x-admin.field name="form.items.{{ $index }}.amount">
                            <x-admin.input wire:model.live.debounce.400ms="form.items.{{ $index }}.amount" placeholder="S/ 0" inputmode="numeric" class="py-2.5 text-right tabular-nums" aria-label="Monto" />
                        </x-admin.field>
                        <button type="button" wire:click="removeItem({{ $index }})" aria-label="Quitar" class="size-9 cursor-pointer rounded-full border border-line bg-white text-lg leading-none text-muted hover:border-brand-red hover:text-brand-red">×</button>
                    </div>
                @empty
                    <span class="text-sm text-muted">Integraciones, módulos extra, migración de datos, etc.</span>
                @endforelse
            </div>

            {{-- Condiciones --}}
            <div class="flex flex-col gap-3.5 rounded-2xl border border-line bg-white p-[22px]">
                <h2 class="m-0 font-display text-lg font-semibold">Condiciones</h2>
                <label class="flex cursor-pointer items-center gap-2.5 text-sm">
                    <input type="checkbox" wire:model.live="form.include_hosting" class="size-[18px] cursor-pointer accent-brand-red">
                    Incluir administración anual de dominio y hosting
                </label>
                @if ($form->include_hosting)
                    <div class="flex flex-col gap-1">
                        <div class="flex items-center gap-2.5 text-sm text-text-2">
                            Monto anual (S/)
                            <x-admin.input wire:model.live.debounce.400ms="form.hosting_amount" placeholder="Por definir" inputmode="numeric" class="w-[130px] py-[9px] text-right" aria-label="Monto anual" />
                        </div>
                        @error('form.hosting_amount') <span class="text-[13px] font-medium text-brand-red">{{ $message }}</span> @enderror
                    </div>
                @endif
                <div class="grid grid-cols-2 gap-3">
                    <x-admin.field label="Descuento (%)" name="form.discount_percent">
                        <x-admin.input wire:model.live.debounce.400ms="form.discount_percent" inputmode="numeric" class="py-2.5" />
                    </x-admin.field>
                    <x-admin.field label="Validez (días)" name="form.validity_days">
                        <x-admin.input wire:model.live.debounce.400ms="form.validity_days" inputmode="numeric" class="py-2.5" />
                    </x-admin.field>
                </div>
                <x-admin.field label="Notas para el cliente" name="form.notes">
                    <x-admin.textarea wire:model.live.debounce.500ms="form.notes" rows="3" class="py-2.5 leading-normal" />
                </x-admin.field>
            </div>
        </div>

        <div class="sticky top-6 flex flex-col gap-2.5">
            <span class="text-xs font-semibold tracking-[0.08em] text-muted uppercase">Vista previa</span>
            @include('proposals.preview', ['document' => $document])
        </div>
    </div>
</section>
