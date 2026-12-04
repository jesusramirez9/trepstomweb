<form wire:submit="save" class="flex flex-col gap-4">
    <x-admin.field label="Correo" name="email">
        <x-admin.input type="email" wire:model="email" required autocomplete="username" readonly class="bg-bg" />
    </x-admin.field>

    <x-admin.field label="Contraseña" name="password" hint="Mínimo 8 caracteres.">
        <x-admin.input type="password" wire:model="password" required autofocus autocomplete="new-password" />
    </x-admin.field>

    <x-admin.field label="Repite la contraseña" name="password_confirmation">
        <x-admin.input type="password" wire:model="password_confirmation" required autocomplete="new-password" />
    </x-admin.field>

    <x-admin.button type="submit" class="w-full">{{ $isInvitation ? 'Crear contraseña' : 'Guardar contraseña' }}</x-admin.button>
</form>
