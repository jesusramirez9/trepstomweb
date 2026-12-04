<section class="flex max-w-[1200px] flex-col gap-5">
    <div class="flex flex-col gap-1">
        <h1 class="m-0 font-display text-[32px] font-semibold tracking-[-0.01em]">Plantillas de mensajes</h1>
        <span class="max-w-[720px] text-[15px] text-pretty text-text-2">Se usan al enviar alertas, accesos, recordatorios y cobros. Las palabras entre llaves se reemplazan con los datos de cada cliente.</span>
    </div>

    <div class="flex flex-wrap items-start gap-[18px]">
        <nav class="flex max-w-[320px] flex-[1_1_240px] flex-col gap-0.5 rounded-2xl border border-line bg-white p-2 max-md:max-w-none" aria-label="Plantillas">
            @foreach ($templates as $template)
                <button
                    type="button"
                    wire:key="template-{{ $template->key }}"
                    wire:click="select('{{ $template->key }}')"
                    @if ($template->key === $key) aria-current="true" @endif
                    @class([
                        'flex cursor-pointer flex-col gap-0.5 rounded-[10px] px-3.5 py-3 text-left hover:bg-tint',
                        'bg-tint text-brand-wine' => $template->key === $key,
                        'bg-transparent text-ink' => $template->key !== $key,
                    ])
                >
                    <span class="text-sm font-semibold">{{ $template->name }}</span>
                    <span class="text-xs text-muted">{{ $template->used_in }}</span>
                </button>
            @endforeach
        </nav>

        @if ($current)
            <div
                wire:key="editor-{{ $current->key }}"
                class="flex min-w-0 flex-[999_1_420px] flex-col gap-3.5 rounded-2xl border border-line bg-white p-[22px]"
                x-data="{
                    insert(variable) {
                        const area = this.$refs.body;
                        const start = area.selectionStart ?? area.value.length;
                        const end = area.selectionEnd ?? area.value.length;
                        area.setRangeText(variable, start, end, 'end');
                        area.dispatchEvent(new Event('input'));
                        area.focus();
                    },
                }"
            >
                <div class="flex flex-col gap-0.5">
                    <h2 class="m-0 font-display text-xl font-semibold">{{ $current->name }}</h2>
                    <span class="text-[13px] text-muted">Se usa en: {{ $current->used_in }}</span>
                </div>

                <x-admin.field name="body">
                    <x-admin.textarea x-ref="body" wire:model.live.debounce.800ms="body" rows="12" aria-label="Texto de la plantilla" class="rounded-xl px-4 py-3.5 leading-[1.6]" />
                </x-admin.field>

                <div class="flex flex-col gap-2">
                    <span class="text-[13px] font-semibold text-text-2">Variables disponibles (clic para insertar)</span>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($current->variables as $variable)
                            <button type="button" x-on:click="insert(@js('{'.$variable.'}'))" class="cursor-pointer rounded-full border border-line bg-bg px-3 py-1.5 font-mono text-[13px] font-semibold text-brand-wine hover:border-brand-red">{{ '{'.$variable.'}' }}</button>
                        @endforeach
                    </div>
                </div>

                <span class="text-[13px] text-muted">
                    <span wire:loading.remove wire:target="body">Los cambios se guardan automáticamente.</span>
                    <span wire:loading wire:target="body">Guardando…</span>
                </span>
            </div>
        @endif
    </div>
</section>
