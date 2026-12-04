<x-layouts::auth title="Recuperar contraseña" heading="¿Olvidaste tu contraseña?" subtitle="Escribe tu correo y te enviaremos un enlace para crear una nueva.">
    <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-4" x-data="{ sending: false }" x-on:submit="sending = true">
        @csrf

        <x-admin.field label="Correo" name="email">
            <x-admin.input type="email" name="email" :value="old('email')" required autofocus autocomplete="username" inputmode="email" placeholder="tu@trepstom.com" />
        </x-admin.field>

        <x-admin.button type="submit" class="mt-1 w-full" x-bind:disabled="sending" x-bind:data-loading="sending">
            Enviar enlace
        </x-admin.button>
    </form>

    <x-slot:footer>
        <a href="{{ route('login') }}" class="font-semibold">Volver a iniciar sesión</a>
    </x-slot:footer>
</x-layouts::auth>
