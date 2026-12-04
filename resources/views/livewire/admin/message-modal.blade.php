<div>
    <x-admin.modal wire:model="open" :title="$title" :subtitle="$recipient" max-width="max-w-[560px]">
        <x-admin.field name="body">
            <x-admin.textarea wire:model="body" rows="8" class="rounded-xl px-3.5 py-3 leading-[1.6]" aria-label="Mensaje" />
        </x-admin.field>

        @if ($kind === 'portal')
            <p class="m-0 -mt-1.5 text-[13px] text-muted">{enlace} se reemplaza al enviar por el enlace personal para que cree su contraseña.</p>
        @endif

        <div class="flex flex-wrap gap-5 text-sm">
            <x-admin.checkbox wire:model="channels" value="correo" label="Correo" :disabled="! $hasEmail" />
            <x-admin.checkbox wire:model="channels" value="whatsapp" label="WhatsApp" :disabled="! $hasPhone" />
        </div>
        @error('channels') <span class="-mt-1.5 text-[13px] font-medium text-brand-red">{{ $message }}</span> @enderror

        <x-slot:footer>
            <x-admin.button variant="outline" size="base" x-on:click="$wire.open = false">Cancelar</x-admin.button>
            {{-- La pestaña de WhatsApp se abre en el clic (los navegadores bloquean las ventanas abiertas después). --}}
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
            >Enviar</x-admin.button>
        </x-slot:footer>
    </x-admin.modal>
</div>
