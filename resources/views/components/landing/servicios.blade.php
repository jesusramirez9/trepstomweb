@props(['servicios', 'consultoria', 'hosting'])

<section id="servicios" class="border-t border-line bg-white px-[18px] py-14 md:px-6 md:py-20 lg:py-24">
    <div class="mx-auto flex max-w-[1200px] flex-col gap-12">
        <div class="grid items-end gap-6 lg:grid-cols-2 lg:gap-x-16">
            <div class="flex flex-col gap-3.5">
                <span class="landing-eyebrow">Servicios</span>
                <h2 class="landing-h2">Soluciones pensadas para tu rubro</h2>
            </div>
            <p class="landing-lead">Cada negocio tiene su forma de trabajar. Partimos de tus procesos reales y construimos la herramienta que los resuelve, sin plantillas genéricas.</p>
        </div>

        {{-- Carrusel horizontal en móvil, grilla desde md --}}
        <div class="no-scrollbar -mx-[18px] flex snap-x snap-mandatory scroll-px-[18px] gap-3 overflow-x-auto px-[18px] pb-2 md:mx-0 md:grid md:grid-cols-2 md:gap-5 md:overflow-visible md:px-0 md:pb-0 xl:grid-cols-3">
            @foreach ($servicios as $servicio)
                <article class="flex shrink-0 basis-[84%] snap-start flex-col gap-4 rounded-[20px] border border-line bg-bg p-7 transition-colors hover:border-brand-red hover:bg-white md:basis-auto">
                    <div class="flex items-center justify-between">
                        <span class="font-display text-[13px] font-semibold tracking-[0.06em] text-brand-red">{{ $servicio['codigo'] }}</span>
                        <span class="size-2.5 rounded-full border-2 border-brand-red"></span>
                    </div>
                    <h3 class="m-0 font-display text-[23px] font-semibold text-ink">{{ $servicio['nombre'] }}</h3>
                    <p class="m-0 text-[15px] leading-[1.6] text-pretty text-text-2">{{ $servicio['descripcion'] }}</p>
                    <div class="mt-auto flex flex-wrap gap-1.5 pt-1">
                        @foreach ($servicio['etiquetas'] as $etiqueta)
                            <span class="rounded-full bg-tint px-2.5 py-[5px] text-[12.5px] font-medium text-brand-wine">{{ $etiqueta }}</span>
                        @endforeach
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Consultoría y mejora continua --}}
        <div class="flex flex-col gap-8 rounded-3xl border border-line bg-bg p-[22px] md:p-8 lg:p-10">
            <div class="grid items-end gap-4 lg:grid-cols-2 lg:gap-x-14">
                <div class="flex flex-col gap-3.5">
                    <span class="font-display text-[13px] font-semibold tracking-[0.06em] text-brand-red">CONSULTORÍA Y MEJORA CONTINUA</span>
                    <h3 class="landing-h3">¿Ya tienes un sistema? Lo revisamos y lo hacemos mejor</h3>
                </div>
                <p class="m-0 text-base leading-[1.6] text-pretty text-text-2">No siempre hace falta empezar de cero. Analizamos cómo trabajas hoy y te decimos qué conviene mejorar, conectar o reemplazar.</p>
            </div>
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($consultoria as $item)
                    <div class="flex flex-col gap-2.5 rounded-2xl border border-line bg-white p-[22px]">
                        <span class="font-display text-[13px] font-semibold text-brand-red">{{ $item['n'] }}</span>
                        <span class="font-display text-lg font-semibold text-ink">{{ $item['titulo'] }}</span>
                        <span class="text-[14.5px] leading-[1.55] text-pretty text-text-2">{{ $item['descripcion'] }}</span>
                    </div>
                @endforeach
            </div>
            <a href="#contacto" class="self-start border-b-[1.5px] border-brand-red pb-0.5 text-[15px] font-semibold text-brand-red transition-colors hover:border-brand-wine hover:text-brand-wine">
                Solicitar una revisión de mis procesos
            </a>
        </div>

        {{-- Dominio y hosting --}}
        <div class="grid items-center gap-8 rounded-3xl bg-tint p-[22px] md:p-8 lg:grid-cols-2 lg:gap-x-14 lg:p-10">
            <div class="flex flex-col gap-3.5">
                <span class="font-display text-[13px] font-semibold tracking-[0.06em] text-brand-red">INCLUIDO EN TU PROYECTO</span>
                <h3 class="landing-h3">Nosotros administramos tu dominio y hosting</h3>
                <p class="m-0 text-base leading-[1.6] text-pretty text-text-2">Olvídate de renovaciones, servidores y configuraciones técnicas. Registramos tu dominio, alojamos tu sistema y nos encargamos de que esté siempre en línea.</p>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                @foreach ($hosting as $item)
                    <div class="flex flex-col gap-1.5 rounded-2xl bg-white px-5 py-[18px]">
                        <span class="text-base font-semibold text-ink">{{ $item['titulo'] }}</span>
                        <span class="text-sm leading-normal text-text-2">{{ $item['descripcion'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
