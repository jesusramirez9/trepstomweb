<div>
    @if ($enviado)
        <div class="flex flex-col gap-4 rounded-3xl bg-brand-wine px-[22px] py-8 text-white md:px-8 md:py-10 lg:px-9 lg:py-12">
            <span class="flex size-12 items-center justify-center rounded-full bg-white text-2xl font-bold text-brand-red" aria-hidden="true">✓</span>
            <h3 class="m-0 font-display text-[30px] font-semibold">¡Gracias! Recibimos tu solicitud.</h3>
            <p class="m-0 text-base leading-[1.6] text-on-dark">Te escribiremos en menos de 24 horas hábiles para agendar tu diagnóstico gratuito.</p>
            <button type="button" wire:click="nuevaSolicitud" class="min-h-11 cursor-pointer self-start border-b-[1.5px] border-white font-semibold">
                Enviar otra solicitud
            </button>
        </div>
    @else
        <form wire:submit="enviar" class="flex flex-col gap-[18px] rounded-3xl border border-line bg-bg p-[22px] md:p-8 lg:p-9">
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="landing-label">
                    Nombre
                    <input type="text" required autocomplete="name" placeholder="Tu nombre" wire:model="nombre" class="landing-input">
                    @error('nombre') <span class="landing-error">{{ $message }}</span> @enderror
                </label>
                <label class="landing-label">
                    Empresa
                    <input type="text" autocomplete="organization" placeholder="Nombre del negocio" wire:model="empresa" class="landing-input">
                    @error('empresa') <span class="landing-error">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <label class="landing-label">
                    Correo
                    <input type="email" required autocomplete="email" inputmode="email" placeholder="tu@correo.com" wire:model="email" class="landing-input">
                    @error('email') <span class="landing-error">{{ $message }}</span> @enderror
                </label>
                <label class="landing-label">
                    Teléfono / WhatsApp
                    <input type="tel" autocomplete="tel" inputmode="tel" placeholder="Opcional" wire:model="telefono" class="landing-input">
                    @error('telefono') <span class="landing-error">{{ $message }}</span> @enderror
                </label>
            </div>

            <fieldset class="m-0 flex flex-col gap-2.5 border-0 p-0">
                <legend class="mb-2.5 p-0 text-sm font-semibold">¿A qué se dedica tu negocio?</legend>
                <div class="flex flex-wrap gap-2">
                    @foreach ($rubros as $opcionRubro)
                        <label wire:key="rubro-{{ $loop->index }}" class="flex min-h-11 cursor-pointer items-center rounded-full border-[1.5px] border-line-strong bg-white px-4 py-[9px] text-sm font-medium text-ink transition-colors has-checked:border-brand-red has-checked:bg-brand-red has-checked:text-white has-focus-visible:ring-2 has-focus-visible:ring-brand-red has-focus-visible:ring-offset-2">
                            <input type="radio" name="rubro" value="{{ $opcionRubro }}" wire:model="rubro" class="sr-only">
                            {{ $opcionRubro }}
                        </label>
                    @endforeach
                </div>
                @if ($plan)
                    <span class="text-[13px] text-muted">Plan de interés: <strong class="font-semibold text-ink">{{ $plan }}</strong></span>
                @endif
            </fieldset>

            <label class="landing-label">
                ¿Qué proceso te gustaría automatizar?
                <textarea rows="4" placeholder="Ej.: llevo las membresías del gimnasio en Excel y los cobros los reviso a mano" wire:model="mensaje" class="landing-input resize-y leading-normal"></textarea>
                @error('mensaje') <span class="landing-error">{{ $message }}</span> @enderror
            </label>

            <div class="flex flex-col gap-2">
                <div
                    wire:ignore
                    x-data="{ widgetId: null }"
                    x-init="
                        const renderizar = (intentos = 0) => {
                            if (window.grecaptcha && window.grecaptcha.render) {
                                widgetId = window.grecaptcha.render($refs.widget, {
                                    sitekey: @js($recaptchaSiteKey),
                                    callback: (token) => $wire.set('captcha', token),
                                    'expired-callback': () => $wire.set('captcha', '', false),
                                });
                            } else if (intentos < 50) {
                                setTimeout(() => renderizar(intentos + 1), 200);
                            }
                        };
                        renderizar();
                    "
                    x-on:recaptcha-reset.window="if (widgetId !== null) window.grecaptcha.reset(widgetId)"
                    class="min-h-[78px] origin-top-left max-[389px]:scale-[0.9]"
                >
                    <div x-ref="widget"></div>
                </div>
                @error('captcha')
                    <span class="landing-error" role="alert">{{ $message }}</span>
                @enderror
            </div>

            <button
                type="submit"
                class="mt-1 min-h-12 cursor-pointer rounded-full bg-brand-red px-7 py-[17px] text-base font-semibold text-white transition-colors hover:bg-brand-wine disabled:opacity-70"
                wire:loading.attr="disabled"
                wire:target="enviar"
            >
                Enviar solicitud
            </button>
            <span class="text-center text-[13px] text-muted">Sin compromiso. No compartimos tus datos.</span>
        </form>
    @endif
</div>
