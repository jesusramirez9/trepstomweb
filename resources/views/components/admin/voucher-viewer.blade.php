{{--
    Visor de vouchers. Se abre con el evento de ventana open-voucher:
    $dispatch('open-voucher', { url, name, period, isImage })
--}}
<div
    x-data="{ open: false, url: '', name: '', period: '', isImage: false }"
    x-on:open-voucher.window="url = $event.detail.url; name = $event.detail.name; period = $event.detail.period ?? ''; isImage = $event.detail.isImage; open = true"
    x-on:keydown.escape.window="open = false"
    x-show="open"
    x-transition.opacity.duration.150ms
    x-cloak
    x-on:click.self="open = false"
    class="fixed inset-0 z-50 flex items-center justify-center bg-overlay p-5"
>
    <div role="dialog" aria-modal="true" aria-label="Voucher" x-trap.noscroll="open" class="flex max-h-[calc(100vh-40px)] w-full max-w-[640px] flex-col gap-3.5 overflow-y-auto rounded-[20px] bg-white p-6 shadow-[0_24px_64px_rgb(31_20_22/0.22)]">
        <div class="flex items-start justify-between gap-3">
            <div class="flex min-w-0 flex-col gap-0.5">
                <span class="truncate text-[15px] font-semibold" x-text="name"></span>
                <span class="text-[13px] text-muted" x-text="period"></span>
            </div>
            <button type="button" x-on:click="open = false" aria-label="Cerrar" class="size-9 flex-none cursor-pointer rounded-full border border-line bg-white text-lg text-muted hover:border-brand-red hover:text-brand-red">×</button>
        </div>
        <template x-if="isImage">
            <img x-bind:src="url" alt="Voucher" class="max-h-[65vh] w-full rounded-[10px] bg-bg object-contain">
        </template>
        <template x-if="! isImage">
            <a x-bind:href="url" target="_blank" rel="noopener" class="flex items-center justify-center rounded-[10px] border border-line bg-bg px-4 py-10 text-[15px] font-semibold">Abrir PDF en otra pestaña</a>
        </template>
    </div>
</div>
