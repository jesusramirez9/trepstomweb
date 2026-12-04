@props(['pasos'])

<section id="como-funciona" class="px-[18px] py-14 md:px-6 md:py-20 lg:py-24">
    <div class="mx-auto flex max-w-[1200px] flex-col gap-12">
        <div class="flex max-w-[680px] flex-col gap-3.5">
            <span class="landing-eyebrow">Cómo funciona</span>
            <h2 class="landing-h2">De la idea a tu sistema funcionando, en cuatro pasos</h2>
        </div>
        <ol class="m-0 grid list-none border-t-2 border-ink p-0 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($pasos as $paso)
                <li class="flex flex-col gap-3.5 border-b border-line py-7 sm:pr-7">
                    <span class="font-display text-[56px] leading-none font-medium text-brand-red">{{ $paso['n'] }}</span>
                    <h3 class="m-0 font-display text-[21px] font-semibold">{{ $paso['titulo'] }}</h3>
                    <p class="m-0 text-[15px] leading-[1.6] text-pretty text-text-2">{{ $paso['descripcion'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
