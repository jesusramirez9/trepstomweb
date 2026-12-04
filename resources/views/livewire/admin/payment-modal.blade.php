<div>
    <x-admin.modal wire:model="open" :title="$title" :subtitle="$subtitle" max-width="max-w-[480px]">
        <form wire:submit="save" id="payment-form" class="flex flex-col gap-3.5">
            @if ($isProject)
                <x-admin.field label="Concepto" name="concept">
                    <x-admin.input wire:model="concept" placeholder="Adelanto 50%, Saldo final…" />
                </x-admin.field>
            @endif

            <div class="grid grid-cols-2 gap-3">
                <x-admin.field label="Monto (S/)" name="amount">
                    <x-admin.input wire:model="amount" inputmode="numeric" />
                </x-admin.field>
                <x-admin.field label="Fecha de pago" name="paidAt">
                    <x-admin.input type="date" wire:model="paidAt" max="{{ today()->toDateString() }}" />
                </x-admin.field>
            </div>

            <x-admin.field label="Método" name="method">
                <x-admin.select wire:model="method">
                    @foreach ($methods as $paymentMethod)
                        <option value="{{ $paymentMethod->value }}">{{ $paymentMethod->label() }}</option>
                    @endforeach
                </x-admin.select>
            </x-admin.field>

            <div class="flex flex-col gap-1.5 text-[13px] font-semibold text-text-2">
                Voucher
                <label @class([
                    'flex cursor-pointer items-center gap-3 rounded-[10px] border border-dashed bg-bg px-3.5 py-3 hover:border-brand-red',
                    'border-brand-red' => $errors->has('voucher'),
                    'border-line-strong' => ! $errors->has('voucher'),
                ])>
                    <span class="flex-none rounded-full border border-line-strong bg-white px-3 py-1.5 text-[13px] font-semibold text-ink">Adjuntar archivo</span>
                    <span class="min-w-0 truncate text-[13px] font-normal text-muted" wire:loading.remove wire:target="voucher">
                        {{ $voucher ? $voucher->getClientOriginalName() : 'Ningún archivo seleccionado' }}
                    </span>
                    <span class="text-[13px] font-normal text-muted" wire:loading wire:target="voucher">Subiendo…</span>
                    <input type="file" wire:model="voucher" accept="image/*,application/pdf" class="sr-only">
                </label>
                <span class="text-xs font-normal text-muted">Imagen o PDF del comprobante{{ $this->fromPortal ? ' de tu pago' : ' que te envió el cliente' }}.</span>
                @error('voucher') <span class="text-[13px] font-medium text-brand-red">{{ $message }}</span> @enderror
            </div>
        </form>

        <x-slot:footer>
            <x-admin.button variant="outline" size="base" x-on:click="$wire.open = false">Cancelar</x-admin.button>
            <x-admin.button type="submit" form="payment-form" size="base" wire:loading.attr="disabled" wire:target="voucher">{{ $this->fromPortal ? 'Enviar voucher' : 'Guardar pago' }}</x-admin.button>
        </x-slot:footer>
    </x-admin.modal>
</div>
