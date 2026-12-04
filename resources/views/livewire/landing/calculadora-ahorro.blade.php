<section
    id="calculadora"
    class="border-b border-line bg-white px-[18px] py-14 md:px-6 md:py-20 lg:py-24"
    x-data="{
        get horasMes() {
            return Math.round(this.$wire.personas * this.$wire.horas * {{ $semanasPorMes }} * {{ $porcentajeAutomatizable }});
        },
        get ahorroAnual() {
            return this.horasMes * 12 * this.$wire.costoHora;
        },
        formato(numero) {
            return Number(numero).toLocaleString('es-PE');
        },
    }"
>
    <div class="mx-auto flex max-w-[1200px] flex-col gap-10">
        <div class="flex max-w-[720px] flex-col gap-3.5">
            <span class="landing-eyebrow">Calculadora de ahorro</span>
            <h2 class="landing-h2">¿Cuánto tiempo y dinero estás perdiendo en tareas manuales?</h2>
            <p class="landing-lead">Mueve los controles según tu negocio. Calculamos con un supuesto conservador: que el 60 % de ese trabajo se puede automatizar.</p>
        </div>

        <div class="grid items-stretch gap-6 lg:grid-cols-2">
            {{-- Controles --}}
            <div class="flex flex-col gap-8 rounded-3xl border border-line bg-bg p-[22px] md:p-8 lg:p-9">
                <label class="flex flex-col gap-3">
                    <span class="flex items-baseline justify-between gap-3 text-[15px] font-semibold">
                        Personas que hacen tareas repetitivas
                        <span class="font-display text-2xl text-brand-red" x-text="$wire.personas">{{ $personas }}</span>
                    </span>
                    <input type="range" min="1" max="20" step="1" wire:model="personas" class="h-11 w-full cursor-pointer accent-brand-red">
                </label>

                <label class="flex flex-col gap-3">
                    <span class="flex items-baseline justify-between gap-3 text-[15px] font-semibold">
                        Horas por persona a la semana
                        <span class="shrink-0 font-display text-2xl text-brand-red"><span x-text="$wire.horas">{{ $horas }}</span> h</span>
                    </span>
                    <input type="range" min="1" max="40" step="1" wire:model="horas" class="h-11 w-full cursor-pointer accent-brand-red">
                    <span class="text-[13px] text-muted">Pedidos, cobros, inventario, citas, reportes, copiar datos a Excel…</span>
                </label>

                <label class="flex flex-col gap-3">
                    <span class="flex items-baseline justify-between gap-3 text-[15px] font-semibold">
                        Costo por hora de trabajo
                        <span class="shrink-0 font-display text-2xl text-brand-red">S/ <span x-text="$wire.costoHora">{{ $costoHora }}</span></span>
                    </span>
                    <input type="range" min="5" max="80" step="1" wire:model="costoHora" class="h-11 w-full cursor-pointer accent-brand-red">
                </label>
            </div>

            {{-- Resultado --}}
            <div class="flex flex-col gap-6 rounded-3xl bg-brand-wine p-[22px] text-white md:p-8 lg:p-9" aria-live="polite">
                <div class="flex flex-col gap-1.5">
                    <span class="text-sm text-on-dark">Horas que podrías recuperar al mes</span>
                    <span class="font-display text-[clamp(48px,6vw,72px)] leading-none font-semibold">
                        <span x-text="formato(horasMes)">{{ $horasAlMes }}</span> h
                    </span>
                </div>

                <div class="flex flex-col gap-1.5 border-t border-white/16 pt-5">
                    <span class="text-sm text-on-dark">Ahorro estimado al año</span>

                    @if ($desbloqueado)
                        <span class="font-display text-[44px] leading-[1.1] font-semibold">
                            S/ <span x-text="formato(ahorroAnual)">{{ $ahorroAnual }}</span>
                        </span>
                        <span class="text-[15px] leading-[1.6] text-pretty text-on-dark">Te enviamos a {{ $email }} un informe con las tareas que conviene automatizar primero.</span>
                    @else
                        <span class="font-display text-[44px] leading-[1.1] font-semibold blur-[10px] select-none" aria-hidden="true">
                            S/ <span x-text="formato(ahorroAnual)">{{ $ahorroAnual }}</span>
                        </span>

                        <form wire:submit="desbloquear" class="flex flex-col gap-3 pt-2">
                            <label for="calculadora-email" class="text-[15px] leading-normal text-on-dark">Déjanos tu correo para ver tu ahorro en soles y recibir el informe detallado.</label>
                            <div class="flex flex-col gap-2 sm:flex-row">
                                <input
                                    id="calculadora-email"
                                    type="email"
                                    required
                                    autocomplete="email"
                                    inputmode="email"
                                    placeholder="tu@correo.com"
                                    wire:model="email"
                                    class="min-h-12 min-w-0 flex-1 rounded-full border-0 bg-white px-4 py-3.5 text-base text-ink outline-none focus:shadow-[0_0_0_3px_rgba(255,255,255,0.35)]"
                                >
                                <button
                                    type="submit"
                                    class="min-h-12 cursor-pointer rounded-full bg-white px-[22px] py-3.5 text-[15px] font-semibold text-brand-wine transition-colors hover:bg-tint disabled:opacity-70"
                                    wire:loading.attr="disabled"
                                    wire:target="desbloquear"
                                >
                                    Ver mi ahorro
                                </button>
                            </div>
                            @error('email')
                                <span class="text-sm font-medium text-on-red">{{ $message }}</span>
                            @enderror
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
