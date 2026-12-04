@props(['whatsappUrl'])

{{-- Móvil: barra inferior fija --}}
<div class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-2 gap-2 border-t border-line bg-[rgba(251,248,247,0.96)] px-3 pt-2.5 pb-[calc(10px+env(safe-area-inset-bottom))] backdrop-blur-[10px] md:hidden">
    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="flex min-h-12 items-center justify-center gap-2 rounded-full bg-whatsapp text-[15px] font-semibold text-white active:bg-whatsapp-hover">
        WhatsApp
    </a>
    <a href="#contacto" x-data x-on:click="$dispatch('abrir-agenda')" class="flex min-h-12 items-center justify-center rounded-full bg-brand-red text-[15px] font-semibold text-white active:bg-brand-wine">
        Agendar gratis
    </a>
</div>

{{-- Tablet y escritorio: botón flotante --}}
<a
    href="{{ $whatsappUrl }}"
    target="_blank"
    rel="noopener"
    aria-label="Escríbenos por WhatsApp"
    class="fixed right-6 bottom-6 z-30 hidden items-center gap-2.5 rounded-full bg-whatsapp py-3.5 pr-5 pl-3.5 text-[15px] font-semibold text-white shadow-[0_10px_30px_rgba(31,20,22,0.25)] transition-colors hover:bg-whatsapp-hover md:flex"
>
    <span class="flex size-[30px] items-center justify-center rounded-full bg-white font-display text-[13px] font-bold text-whatsapp">WA</span>
    ¿Hablamos?
</a>
