<form wire:submit="login" class="flex flex-col gap-4">
    <x-admin.field label="Correo" name="email">
        <x-admin.input type="email" wire:model="email" required autofocus autocomplete="username" inputmode="email" />
    </x-admin.field>

    <x-admin.field label="Contraseña" name="password">
        <x-admin.input type="password" wire:model="password" required autocomplete="current-password" />
    </x-admin.field>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <x-admin.checkbox wire:model="remember" label="Recordarme" />
        <a href="{{ route('portal.password.request') }}" wire:navigate class="text-sm font-semibold">¿Olvidaste tu contraseña?</a>
    </div>

    <x-admin.button type="submit" class="w-full">Ingresar</x-admin.button>
</form>
