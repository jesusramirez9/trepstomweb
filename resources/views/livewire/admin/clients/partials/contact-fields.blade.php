{{-- Campos de contacto de un cliente. $prefix = nombre del Form Object en el componente. --}}
<x-admin.field label="Nombre" name="{{ $prefix }}.contact_name">
    <x-admin.input wire:model="{{ $prefix }}.contact_name" placeholder="Nombre y apellido" />
</x-admin.field>
<x-admin.field label="Negocio" name="{{ $prefix }}.business_name">
    <x-admin.input wire:model="{{ $prefix }}.business_name" placeholder="Nombre del negocio" />
</x-admin.field>
<x-admin.field label="Correo (opcional)" name="{{ $prefix }}.email">
    <x-admin.input type="email" wire:model="{{ $prefix }}.email" placeholder="correo@negocio.pe" inputmode="email" />
</x-admin.field>
<x-admin.field label="WhatsApp (opcional)" name="{{ $prefix }}.phone">
    <x-admin.input type="tel" wire:model="{{ $prefix }}.phone" placeholder="+51 9XX XXX XXX" inputmode="tel" />
</x-admin.field>
<x-admin.field label="Rubro" name="{{ $prefix }}.rubro">
    <x-admin.select wire:model="{{ $prefix }}.rubro">
        @foreach (\App\Rubro::cases() as $option)
            <option value="{{ $option->value }}">{{ $option->label() }}</option>
        @endforeach
    </x-admin.select>
</x-admin.field>
