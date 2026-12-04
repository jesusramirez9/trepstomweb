@props(['slides', 'servicios'])

<section id="inicio" class="px-[18px] pt-10 pb-14 md:px-6 md:pt-16 lg:pt-[88px] lg:pb-24">
    <div class="mx-auto grid max-w-[1200px] items-center gap-9 lg:grid-cols-2 lg:gap-16">
        <div class="flex flex-col gap-7">
            <div class="inline-flex items-center gap-2.5 self-start rounded-full bg-tint px-3.5 py-[7px] text-sm font-semibold text-brand-wine">
                <span class="size-2 rounded-full bg-brand-red"></span>
                Consultora de software y automatización
            </div>

            <h1 class="m-0 font-display text-[clamp(40px,5.6vw,68px)] leading-[1.04] font-semibold tracking-[-0.02em] text-balance text-ink">
                Automatizamos lo que hoy te quita <span class="text-brand-red">horas</span> en tu negocio.
            </h1>

            <p class="m-0 max-w-[540px] text-[19px] leading-[1.6] text-pretty text-text-2">
                Creamos software a la medida para gimnasios, reposterías, veterinarias, tiendas en línea y cualquier empresa con tareas repetitivas. Tú te enfocas en tus clientes; nosotros en que todo funcione solo.
            </p>

            <div class="flex flex-wrap gap-3.5">
                <a href="#contacto" class="w-full rounded-full bg-brand-red px-7 py-4 text-center text-base font-semibold text-white transition-colors hover:bg-brand-wine sm:w-auto">
                    Solicitar cotización gratis
                </a>
                <a href="#como-funciona" class="w-full rounded-full border-[1.5px] border-line-strong px-6 py-4 text-center text-base font-semibold text-ink transition-colors hover:border-brand-red hover:text-brand-red sm:w-auto">
                    Ver cómo trabajamos
                </a>
            </div>

            <div class="flex flex-wrap gap-2 pt-2">
                @foreach ($servicios as $servicio)
                    <span class="rounded-full border border-line bg-white px-3 py-1.5 text-[13px] font-medium text-muted">{{ $servicio['nombre'] }}</span>
                @endforeach
            </div>
        </div>

        {{-- Slider de flujos automáticos --}}
        <div
            x-data="{
                slide: 0,
                total: {{ count($slides) }},
                timer: null,
                inicioToque: null,
                iniciar() {
                    clearInterval(this.timer);
                    this.timer = setInterval(() => this.slide = (this.slide + 1) % this.total, 5000);
                },
                ir(indice) {
                    this.slide = (indice + this.total) % this.total;
                    this.iniciar();
                },
                soltar(x) {
                    if (this.inicioToque === null) return;
                    const delta = x - this.inicioToque;
                    if (Math.abs(delta) > 40) this.ir(this.slide + (delta < 0 ? 1 : -1));
                    this.inicioToque = null;
                },
            }"
            x-init="iniciar()"
            x-on:touchstart.passive="inicioToque = $event.touches[0].clientX"
            x-on:touchend="soltar($event.changedTouches[0].clientX)"
            role="region"
            aria-roledescription="carrusel"
            aria-label="Ejemplos de flujos automáticos"
            class="relative flex flex-col gap-3.5 overflow-hidden rounded-[28px] bg-brand-wine p-[22px] md:p-8 lg:p-9"
        >
            <div class="pointer-events-none absolute -top-[90px] -right-[90px] size-[280px] rounded-full border-2 border-white/12"></div>

            @foreach ($slides as $indice => $slide)
                <div
                   
                    x-show="slide === {{ $indice }}"
                    @if ($indice > 0) x-cloak @endif
                    class="relative flex flex-col gap-3.5"
                    aria-roledescription="diapositiva"
                    aria-label="{{ $slide['rubro'] }}"
                >
                    <div class="flex items-center justify-between gap-3 text-[13px] font-medium tracking-[0.06em] text-on-dark uppercase">
                        <span>Flujo automático · {{ $slide['rubro'] }}</span>
                        <span class="flex shrink-0 items-center gap-1.5">
                            <span class="size-[7px] rounded-full bg-status-ok"></span>Activo
                        </span>
                    </div>

                    @foreach ($slide['flujo'] as $paso)
                        <div class="grid grid-cols-[36px_1fr_auto] items-center gap-3.5 rounded-2xl bg-white px-[18px] py-4">
                            <span class="flex size-9 items-center justify-center rounded-[10px] bg-tint font-display text-[15px] font-semibold text-brand-red">{{ $paso['n'] }}</span>
                            <div class="flex min-w-0 flex-col gap-0.5">
                                <span class="text-[15px] font-semibold text-ink">{{ $paso['titulo'] }}</span>
                                <span class="text-[13px] text-muted">{{ $paso['detalle'] }}</span>
                            </div>
                            <span class="text-xs text-muted tabular-nums">{{ $paso['hora'] }}</span>
                        </div>
                    @endforeach

                    <div class="mt-1.5 flex items-baseline justify-between gap-3 border-t border-white/15 pt-2.5 text-white">
                        <span class="text-sm text-on-dark">Tiempo manual ahorrado esta semana</span>
                        <span class="shrink-0 font-display text-[30px] font-semibold">{{ $slide['ahorro'] }}</span>
                    </div>
                </div>
            @endforeach

            <div class="relative flex items-center justify-between gap-3">
                <div class="flex items-center">
                    @foreach ($slides as $indice => $slide)
                        <button
                            type="button"
                           
                            x-on:click="ir({{ $indice }})"
                            aria-label="{{ $slide['rubro'] }}"
                            title="{{ $slide['rubro'] }}"
                            x-bind:aria-current="(slide === {{ $indice }}).toString()"
                            aria-current="{{ $indice === 0 ? 'true' : 'false' }}"
                            class="group flex h-11 cursor-pointer items-center px-1 lg:h-8"
                        >
                            <span
                                class="block h-2 w-2 rounded-full bg-white/35 transition-all duration-250 group-aria-[current=true]:w-6 group-aria-[current=true]:bg-white"
                            ></span>
                        </button>
                    @endforeach
                </div>
                <div class="flex gap-2">
                    <button type="button" x-on:click="ir(slide - 1)" aria-label="Anterior" class="size-11 cursor-pointer rounded-full border-[1.5px] border-white/35 text-lg leading-none text-white transition-colors hover:bg-white/12 lg:size-[38px]">‹</button>
                    <button type="button" x-on:click="ir(slide + 1)" aria-label="Siguiente" class="size-11 cursor-pointer rounded-full border-[1.5px] border-white/35 text-lg leading-none text-white transition-colors hover:bg-white/12 lg:size-[38px]">›</button>
                </div>
            </div>
        </div>
    </div>
</section>
