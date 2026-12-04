<div class="flex flex-col gap-4">
    @if ($sent)
        <div role="status" class="rounded-xl bg-success-bg px-4 py-3 text-sm font-medium text-success">Si el correo tiene acceso al portal, te llegará un enlace en unos minutos.</div>
    @endif

    <form wire:submit="send" class="flex flex-col gap-4">
        <x-admin.field label="Correo" name="email">
            <x-admin.input type="email" wire:model="email" required autofocus autocomplete="username" inputmode="email" />
        </x-admin.field>

        <x-admin.button type="submit" class="w-full">Enviar enlace</x-admin.button>
    </form>

    <a href="{{ route('portal.login') }}" wire:navigate class="self-center text-sm font-semibold">← Volver a ingresar</a>
</div>
