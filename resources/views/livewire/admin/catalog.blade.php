<section class="flex max-w-[1200px] flex-col gap-5">
    <div class="flex flex-col gap-1">
        <h1 class="m-0 font-display text-[32px] font-semibold tracking-[-0.01em]">Catálogo de servicios</h1>
        <span class="max-w-[720px] text-[15px] text-pretty text-text-2">Precios base para las propuestas nuevas. Las propuestas ya guardadas conservan el precio con el que se crearon.</span>
    </div>

    <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,280px),1fr))] gap-4">
        @foreach ($plans as $id => $plan)
            <div wire:key="plan-{{ $id }}" class="flex flex-col gap-3 rounded-2xl border border-line bg-white p-[22px]">
                <h2 class="m-0 font-display text-lg font-semibold">{{ $plan['name'] }}</h2>
                <x-admin.field label="Precio (S/)" name="plans.{{ $id }}.price">
                    <x-admin.input wire:model.blur="plans.{{ $id }}.price" inputmode="numeric" class="py-2.5 font-display text-xl font-semibold text-brand-red" />
                </x-admin.field>
                <x-admin.field label="Incluye (uno por línea)" name="plans.{{ $id }}.items">
                    <x-admin.textarea wire:model.blur="plans.{{ $id }}.items" rows="5" class="py-2.5 leading-[1.6]" />
                </x-admin.field>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,380px),1fr))] items-start gap-4">
        <div class="flex flex-col gap-2.5 rounded-2xl border border-line bg-white p-[22px]">
            <div class="flex items-center justify-between">
                <h2 class="m-0 font-display text-lg font-semibold">Adicionales</h2>
                <button type="button" wire:click="addExtra" class="cursor-pointer text-sm font-semibold text-brand-red hover:text-brand-wine">+ Agregar adicional</button>
            </div>
            @foreach ($extras as $id => $extra)
                <div wire:key="extra-{{ $id }}" class="grid grid-cols-[minmax(0,1fr)_110px_36px] items-start gap-2">
                    <x-admin.field name="extras.{{ $id }}.name">
                        <x-admin.input wire:model.blur="extras.{{ $id }}.name" placeholder="Nombre del adicional" aria-label="Nombre del adicional" class="py-2.5" />
                    </x-admin.field>
                    <x-admin.field name="extras.{{ $id }}.price">
                        <x-admin.input wire:model.blur="extras.{{ $id }}.price" inputmode="numeric" aria-label="Precio" class="py-2.5 text-right tabular-nums" />
                    </x-admin.field>
                    <button type="button" wire:click="removeExtra({{ $id }})" wire:confirm="¿Quitar este adicional del catálogo?" aria-label="Quitar" class="size-9 cursor-pointer rounded-full border border-line bg-white text-lg text-muted hover:border-brand-red hover:text-brand-red">×</button>
                </div>
            @endforeach
            <span class="text-[13px] text-muted">Aparecen como botones al armar una propuesta.</span>
        </div>

        <div class="flex flex-col gap-2.5 rounded-2xl border border-line bg-white p-[22px]">
            <h2 class="m-0 font-display text-lg font-semibold">Dominio y hosting</h2>
            <x-admin.field label="Renovación anual por defecto (S/)" name="hostingPrice">
                <x-admin.input wire:model.blur="hostingPrice" inputmode="numeric" class="py-2.5" />
            </x-admin.field>
            <span class="text-[13px] text-muted">Se usa al asignar un dominio nuevo y en el bloque de hosting de las propuestas.</span>
        </div>
    </div>
</section>
