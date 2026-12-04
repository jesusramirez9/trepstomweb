@props(['beneficios', 'imagen' => null])

<section id="beneficios" class="bg-brand-wine px-[18px] py-14 text-white md:px-6 md:py-20 lg:py-24">
    <div class="mx-auto grid max-w-[1200px] items-start gap-14 lg:grid-cols-2">
        <div class="flex flex-col gap-5 lg:sticky lg:top-[110px]">
            <span class="text-sm font-semibold tracking-[0.08em] text-on-dark uppercase">Beneficios</span>
            <h2 class="landing-h2">Menos trabajo repetitivo, más tiempo para crecer</h2>
            <p class="m-0 text-[17px] leading-[1.6] text-pretty text-on-dark">Automatizar no es reemplazar a tu equipo: es quitarle las tareas que nadie quiere hacer para que se dedique a lo que sí importa.</p>
            <div class="mt-2 aspect-[16/10] w-full overflow-hidden rounded-[20px]">
                @if ($imagen)
                    <img src="{{ $imagen }}" alt="Equipo de Trepstom trabajando con un cliente" loading="lazy" class="size-full object-cover">
                @else
                    <div class="flex size-full items-center justify-center rounded-[20px] border border-dashed border-white/25 bg-white/5 p-6 text-center text-sm text-on-dark">
                        Foto del equipo con un cliente
                    </div>
                @endif
            </div>
        </div>
        <div class="flex flex-col">
            @foreach ($beneficios as $beneficio)
                <div class="grid grid-cols-[44px_1fr] gap-[18px] border-b border-white/16 py-[26px]">
                    <span class="flex size-11 items-center justify-center rounded-full border-2 border-white font-display text-[15px] font-semibold">{{ $beneficio['n'] }}</span>
                    <div class="flex flex-col gap-1.5">
                        <h3 class="m-0 font-display text-[21px] font-semibold">{{ $beneficio['titulo'] }}</h3>
                        <p class="m-0 text-[15.5px] leading-[1.6] text-pretty text-on-dark">{{ $beneficio['descripcion'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
