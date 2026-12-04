{{-- También es la pantalla de invitación: el usuario invitado define aquí su primera contraseña. --}}
<x-layouts::auth
    :title="$isInvitation ? 'Define tu contraseña' : 'Nueva contraseña'"
    :heading="$isInvitation ? 'Define tu contraseña' : 'Crea una nueva contraseña'"
    :subtitle="$isInvitation ? 'Te damos la bienvenida al equipo. Crea la contraseña con la que ingresarás al panel.' : 'Escribe tu nueva contraseña dos veces para confirmarla.'"
>
    <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-4" x-data="{ sending: false }" x-on:submit="sending = true">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <x-admin.field label="Correo" name="email">
            <x-admin.input type="email" name="email" :value="old('email', $request->query('email'))" required readonly autocomplete="username" class="bg-bg text-text-2" />
        </x-admin.field>

        <x-admin.field label="Contraseña" name="password">
            <x-admin.input type="password" name="password" required autofocus autocomplete="new-password" />
        </x-admin.field>

        <x-admin.field label="Repite la contraseña" name="password_confirmation">
            <x-admin.input type="password" name="password_confirmation" required autocomplete="new-password" />
        </x-admin.field>

        <x-admin.button type="submit" class="mt-1 w-full" x-bind:disabled="sending" x-bind:data-loading="sending">
            {{ $isInvitation ? 'Crear contraseña' : 'Guardar contraseña' }}
        </x-admin.button>
    </form>

    <x-slot:footer>
        <a href="{{ route('login') }}" class="font-semibold">Volver a iniciar sesión</a>
    </x-slot:footer>
</x-layouts::auth>
