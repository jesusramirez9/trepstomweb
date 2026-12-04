{{-- Dominio, tipo de servicio, vencimiento y monto anual. $prefix = Form Object. --}}
<x-admin.field label="Dominio" name="{{ $prefix }}.domain">
    <x-admin.input wire:model="{{ $prefix }}.domain" placeholder="minegocio.pe" autocapitalize="off" />
</x-admin.field>
<div class="grid grid-cols-[repeat(auto-fit,minmax(140px,1fr))] gap-3">
    <x-admin.field label="Servicio" name="{{ $prefix }}.type">
        <x-admin.select wire:model="{{ $prefix }}.type">
            @foreach (\App\ServiceType::cases() as $option)
                <option value="{{ $option->value }}">{{ $option->label() }}</option>
            @endforeach
        </x-admin.select>
    </x-admin.field>
    <x-admin.field label="Vence" name="{{ $prefix }}.expires_on">
        <x-admin.input type="date" wire:model="{{ $prefix }}.expires_on" class="py-2.5" />
    </x-admin.field>
    <x-admin.field label="Monto anual (S/)" name="{{ $prefix }}.annual_amount">
        <x-admin.input wire:model="{{ $prefix }}.annual_amount" inputmode="numeric" placeholder="0" />
    </x-admin.field>
</div>
