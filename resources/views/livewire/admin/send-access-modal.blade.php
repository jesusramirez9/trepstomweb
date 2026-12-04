<div>
    <x-admin.modal wire:model="open" :title="'Enviar accesos · '.($service?->domain ?? '')" :subtitle="$recipient" max-width="max-w-[600px]">
        <x-admin.field name="body">
            <x-admin.textarea wire:model="body" rows="12" class="rounded-xl px-3.5 py-3 leading-[1.6]" aria-label="Mensaje" />
        </x-admin.field>

        <div class="flex flex-col gap-2">
            <span class="text-[13px] font-semibold text-text-2">Manuales adjuntos</span>
            @forelse ($manuals as $manual)
                <x-admin.checkbox wire:key="manual-{{ $manual->id }}" wire:model="manualIds" :value="$manual->id" :label="$manual->name" />
            @empty
                <span class="text-sm text-muted">Aún no hay manuales en la biblioteca.</span>
            @endforelse
            <label class="cursor-pointer self-start text-sm font-semibold text-brand-red hover:text-brand-wine">
                <span wire:loading.remove wire:target="newManual">+ Adjuntar otro manual</span>
                <span wire:loading wire:target="newManual">Subiendo…</span>
                <input type="file" wire:model="newManual" accept="application/pdf,image/*,.doc,.docx" class="sr-only">
            </label>
            @error('newManual') <span class="text-[13px] font-medium text-brand-red">{{ $message }}</span> @enderror
        </div>

        <div class="flex flex-col gap-1.5">
            <div class="flex flex-wrap gap-5 text-sm">
                <x-admin.checkbox wire:model="channels" value="correo" label="Correo (con manuales adjuntos)" :disabled="blank($service?->client->email)" />
                <x-admin.checkbox wire:model="channels" value="whatsapp" label="WhatsApp" :disabled="blank($service?->client->phone)" />
            </div>
            <span class="text-[13px] text-muted">Por WhatsApp se envía el mensaje; los manuales se adjuntan después en el chat.</span>
            @error('channels') <span class="text-[13px] font-medium text-brand-red">{{ $message }}</span> @enderror
        </div>

        <x-slot:footer>
            <x-admin.button variant="outline" size="base" x-on:click="$wire.open = false">Cancelar</x-admin.button>
            <x-admin.button
                size="base"
                x-data="{ sending: false }"
                x-bind:disabled="sending"
                x-bind:data-loading="sending"
                x-on:click="
                    sending = true;
                    const tab = $wire.channels.includes('whatsapp') ? window.open('', '_blank') : null;
                    $wire.send().then((url) => {
                        if (tab) { url ? tab.location.href = url : tab.close(); }
                    }).finally(() => sending = false);
                "
            >Enviar accesos</x-admin.button>
        </x-slot:footer>
    </x-admin.modal>
</div>
