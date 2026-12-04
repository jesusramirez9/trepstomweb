@props(['planes'])

<section id="planes" class="px-[18px] py-14 md:px-6 md:py-20 lg:py-24">
    <div class="mx-auto flex max-w-[1200px] flex-col gap-12">
        <div class="grid items-end gap-6 lg:grid-cols-2 lg:gap-x-16">
            <div class="flex flex-col gap-3.5">
                <span class="landing-eyebrow">Planes</span>
                <h2 class="landing-h2">Precios claros desde el inicio</h2>
            </div>
            <p class="landing-lead">Cada proyecto se cotiza según su alcance. Estos son los puntos de partida para que tengas una referencia.</p>
        </div>

        <div class="grid items-stretch gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($planes as $plan)
                <div @class([
                    'flex flex-col gap-5 rounded-3xl border p-[22px] md:p-8',
                    'border-brand-red bg-brand-red text-white' => $plan['destacado'],
                    'border-line bg-white text-ink' => ! $plan['destacado'],
                ])>
                    <div class="flex min-h-7 items-center justify-between gap-3">
                        <span class="font-display text-[22px] font-semibold">{{ $plan['nombre'] }}</span>
                        @if ($plan['destacado'])
                            <span class="rounded-full bg-white px-2.5 py-[5px] text-xs font-semibold tracking-[0.04em] text-brand-red uppercase">Más pedido</span>
                        @endif
                    </div>
                    <p @class(['m-0 text-[15px] leading-[1.6] md:min-h-12', 'text-on-red' => $plan['destacado'], 'text-text-2' => ! $plan['destacado']])>{{ $plan['descripcion'] }}</p>
                    <div class="flex flex-col gap-0.5">
                        <span @class(['text-sm', 'text-on-red' => $plan['destacado'], 'text-muted' => ! $plan['destacado']])>desde</span>
                        <span class="font-display text-[44px] leading-[1.05] font-semibold">{{ $plan['precio'] }}</span>
                        <span @class(['text-sm', 'text-on-red' => $plan['destacado'], 'text-muted' => ! $plan['destacado']])>{{ $plan['nota'] }}</span>
                    </div>
                    <ul class="m-0 flex list-none flex-col gap-2.5 border-t border-[rgba(140,110,115,0.3)] p-0 pt-5">
                        @foreach ($plan['items'] as $item)
                            <li class="flex items-baseline gap-2.5 text-[15px] leading-[1.45]">
                                <span @class(['size-[7px] flex-none -translate-y-0.5 rounded-full', 'bg-white' => $plan['destacado'], 'bg-brand-red' => ! $plan['destacado']])></span>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                    <a
                        href="#contacto"
                        x-data
                        x-on:click="$dispatch('plan-elegido', { rubro: @js($plan['rubro']), plan: @js($plan['nombre']) })"
                        @class([
                            'mt-auto flex min-h-12 items-center justify-center rounded-full px-6 py-[15px] text-center text-[15px] font-semibold transition-colors',
                            'bg-white text-brand-red hover:bg-tint' => $plan['destacado'],
                            'border-[1.5px] border-line-strong text-ink hover:border-brand-red hover:text-brand-red' => ! $plan['destacado'],
                        ])
                    >
                        Cotizar este plan
                    </a>
                </div>
            @endforeach
        </div>

        <p class="m-0 text-center text-sm text-muted">Precios en soles, incluyen IGV. Dominio y hosting se renuevan con un pago anual.</p>
    </div>
</section>
