@props(['email', 'whatsappUrl', 'whatsappVisible'])

<section id="contacto" class="border-t border-line bg-white px-[18px] py-14 md:px-6 md:py-20 lg:py-24">
    <div class="mx-auto grid max-w-[1200px] items-start gap-10 lg:grid-cols-2 lg:gap-14">
        <div class="flex flex-col gap-5">
            <span class="landing-eyebrow">Cotiza tu proyecto</span>
            <h2 class="landing-h2">Cuéntanos qué te quita tiempo y te decimos cómo automatizarlo</h2>
            <p class="landing-lead">La primera reunión de diagnóstico es gratis. Te respondemos en menos de 24 horas hábiles con los siguientes pasos.</p>
            <div class="flex flex-col gap-3 pt-3 text-base">
                <a href="mailto:{{ $email }}" class="self-start font-semibold text-brand-red hover:text-brand-wine">{{ $email }}</a>
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="self-start font-semibold text-brand-red hover:text-brand-wine">WhatsApp: {{ $whatsappVisible }}</a>
            </div>
        </div>

        <div
            x-data="{ tab: 'agendar' }"
            x-on:plan-elegido.window="tab = 'mensaje'"
            x-on:abrir-agenda.window="tab = 'agendar'"
            class="flex min-w-0 flex-col gap-4"
        >
            <div role="tablist" aria-label="Tipo de contacto" class="grid grid-cols-2 gap-1.5 rounded-full bg-tint p-1.5">
                @foreach (['agendar' => 'Agendar diagnóstico', 'mensaje' => 'Enviar mensaje'] as $clave => $etiqueta)
                    <button
                        type="button"
                        role="tab"
                        id="tab-{{ $clave }}"
                        aria-controls="panel-{{ $clave }}"
                        x-on:click="tab = '{{ $clave }}'"
                        x-bind:aria-selected="(tab === '{{ $clave }}').toString()"
                        aria-selected="{{ $clave === 'agendar' ? 'true' : 'false' }}"
                        class="min-h-11 cursor-pointer rounded-full px-3 py-3 text-sm leading-tight font-semibold text-brand-wine transition aria-selected:bg-white aria-selected:text-brand-red aria-selected:shadow-[0_2px_8px_rgba(94,13,32,0.12)] sm:px-4 sm:text-[15px]"
                    >{{ $etiqueta }}</button>
                @endforeach
            </div>

            <div id="panel-agendar" role="tabpanel" aria-labelledby="tab-agendar" x-show="tab === 'agendar'">
                <livewire:landing.agendar-diagnostico />
            </div>
            <div id="panel-mensaje" role="tabpanel" aria-labelledby="tab-mensaje" x-show="tab === 'mensaje'" x-cloak>
                <livewire:landing.formulario-cotizacion />
            </div>
        </div>
    </div>
</section>
