<div>
    @if ($reservado)
        <div class="flex flex-col gap-4 rounded-3xl bg-brand-wine px-[22px] py-8 text-white md:px-8 md:py-10 lg:px-9 lg:py-12">
            <span class="flex size-12 items-center justify-center rounded-full bg-white text-2xl font-bold text-brand-red" aria-hidden="true">✓</span>
            <h3 class="m-0 font-display text-[30px] font-semibold">Reunión reservada</h3>
            <p class="m-0 text-base leading-[1.6] text-on-dark">
                Te esperamos el {{ $fechaLarga }} a las {{ $hora }}. Te enviaremos el enlace y un recordatorio.
            </p>
            <button type="button" wire:click="cambiarFecha" class="min-h-11 cursor-pointer self-start border-b-[1.5px] border-white font-semibold">
                Cambiar fecha
            </button>
        </div>
    @else
        <form wire:submit="reservar" class="flex flex-col gap-[22px] rounded-3xl border border-line bg-bg p-[22px] md:p-8 lg:p-9">
            <div class="flex flex-col gap-1">
                <span class="font-display text-[22px] font-semibold">Diagnóstico gratuito · 30 min</span>
                <span class="text-sm text-muted">Videollamada o llamada por WhatsApp. Hora de Lima (GMT-5).</span>
            </div>

            <fieldset class="m-0 flex flex-col gap-2.5 border-0 p-0">
                <legend class="mb-2.5 p-0 text-sm font-semibold">Elige un día</legend>
                <div class="grid grid-cols-[repeat(auto-fill,minmax(64px,1fr))] gap-2">
                    @foreach ($dias as $dia)
                        <label wire:key="dia-{{ $dia['fecha'] }}" class="flex cursor-pointer flex-col items-center gap-0.5 rounded-xl border-[1.5px] border-line-strong bg-white px-1 py-2.5 text-ink transition-colors has-checked:border-brand-red has-checked:bg-brand-red has-checked:text-white has-focus-visible:ring-2 has-focus-visible:ring-brand-red has-focus-visible:ring-offset-2">
                            <input type="radio" name="fecha" value="{{ $dia['fecha'] }}" wire:model.live="fecha" class="sr-only">
                            <span class="text-xs tracking-[0.04em] uppercase opacity-80">{{ $dia['dia_semana'] }}</span>
                            <span class="font-display text-[22px] leading-[1.1] font-semibold">{{ $dia['numero'] }}</span>
                            <span class="text-xs opacity-80">{{ $dia['mes'] }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <fieldset class="m-0 flex flex-col gap-2.5 border-0 p-0">
                <legend class="mb-2.5 p-0 text-sm font-semibold">Elige una hora</legend>
                <div class="grid grid-cols-[repeat(auto-fill,minmax(84px,1fr))] gap-2">
                    @foreach ($opcionesDeHora as $opcion)
                        <label
                            wire:key="hora-{{ $opcion['hora'] }}"
                            @class([
                                'flex min-h-11 items-center justify-center rounded-xl border-[1.5px] px-2 py-[11px] text-[15px] font-semibold transition-colors has-focus-visible:ring-2 has-focus-visible:ring-brand-red has-focus-visible:ring-offset-2',
                                'cursor-pointer border-line-strong bg-white text-ink has-checked:border-brand-red has-checked:bg-brand-red has-checked:text-white' => ! $opcion['ocupada'],
                                'cursor-not-allowed border-line bg-bg text-muted/60 line-through' => $opcion['ocupada'],
                            ])
                            @if ($opcion['ocupada']) title="Horario no disponible" @endif
                        >
                            <input type="radio" name="hora" value="{{ $opcion['hora'] }}" wire:model.live="hora" class="sr-only" @disabled($opcion['ocupada'])>
                            {{ $opcion['hora'] }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <div class="grid gap-4 sm:grid-cols-2">
                <label class="landing-label">
                    Nombre
                    <input type="text" required autocomplete="name" placeholder="Tu nombre" wire:model="nombre" class="landing-input">
                    @error('nombre') <span class="landing-error">{{ $message }}</span> @enderror
                </label>
                <label class="landing-label">
                    WhatsApp o correo
                    <input type="text" required placeholder="Para enviarte el enlace" wire:model="contacto" class="landing-input">
                    @error('contacto') <span class="landing-error">{{ $message }}</span> @enderror
                </label>
            </div>

            @if ($errorDeHorario)
                <span class="landing-error" role="alert">{{ $errorDeHorario }}</span>
            @endif

            <button
                type="submit"
                class="min-h-12 cursor-pointer rounded-full bg-brand-red px-7 py-[17px] text-base font-semibold text-white transition-colors hover:bg-brand-wine disabled:opacity-70"
                wire:loading.attr="disabled"
                wire:target="reservar"
            >
                {{ $etiquetaBoton }}
            </button>
        </form>
    @endif
</div>
