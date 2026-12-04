<x-layouts::auth title="Iniciar sesión" heading="Iniciar sesión" subtitle="Ingresa con tu correo del equipo Trepstom.">
    <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4" x-data="{ sending: false }" x-on:submit="sending = true">
        @csrf

        <x-admin.field label="Correo" name="email">
            <x-admin.input type="email" name="email" :value="old('email')" required autofocus autocomplete="username" inputmode="email" placeholder="tu@trepstom.com" />
        </x-admin.field>

        <x-admin.field label="Contraseña" name="password">
            <x-admin.input type="password" name="password" required autocomplete="current-password" />
        </x-admin.field>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <x-admin.checkbox name="remember" value="1" label="Recordarme" :checked="old('remember')" />
            <a href="{{ route('password.request') }}" class="text-sm font-semibold">¿Olvidaste tu contraseña?</a>
        </div>

        <x-admin.button type="submit" class="mt-1 w-full" x-bind:disabled="sending" x-bind:data-loading="sending">
            Ingresar
        </x-admin.button>
    </form>
</x-layouts::auth>
