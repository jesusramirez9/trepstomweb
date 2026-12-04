@props(['faqs'])

<section id="faq" class="px-[18px] py-14 md:px-6 md:py-20 lg:py-24">
    <div class="mx-auto flex max-w-[880px] flex-col gap-10">
        <div class="flex flex-col items-center gap-3.5 text-center">
            <span class="landing-eyebrow">Preguntas frecuentes</span>
            <h2 class="landing-h2">Lo que suelen preguntarnos</h2>
        </div>

        <div x-data="{ abierta: 0 }" class="flex flex-col border-t border-line">
            @foreach ($faqs as $indice => $faq)
                <div class="border-b border-line">
                    <h3 class="m-0">
                        <button
                            type="button"
                            id="faq-boton-{{ $indice }}"
                            x-on:click="abierta = abierta === {{ $indice }} ? -1 : {{ $indice }}"
                            x-bind:aria-expanded="(abierta === {{ $indice }}).toString()"
                            aria-controls="faq-respuesta-{{ $indice }}"
                            class="flex w-full cursor-pointer items-center justify-between gap-6 py-6 text-left font-display text-[17px] font-medium text-ink transition-colors hover:text-brand-red md:text-xl"
                        >
                            <span>{{ $faq['pregunta'] }}</span>
                            <span
                                class="flex size-8 flex-none items-center justify-center rounded-full border-[1.5px] border-line-strong text-xl leading-none text-brand-red"
                                x-text="abierta === {{ $indice }} ? '−' : '+'"
                                aria-hidden="true"
                            >{{ $indice === 0 ? '−' : '+' }}</span>
                        </button>
                    </h3>
                    <div
                        id="faq-respuesta-{{ $indice }}"
                        role="region"
                        aria-labelledby="faq-boton-{{ $indice }}"
                        x-show="abierta === {{ $indice }}"
                        x-collapse
                        @if ($indice !== 0) x-cloak @endif
                    >
                        <p class="m-0 pb-[26px] text-base leading-[1.65] text-pretty text-text-2 md:pr-14">{{ $faq['respuesta'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
