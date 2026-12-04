<?php

namespace App\Livewire\Portal;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Component;

class ForgotPassword extends Component
{
    public string $email = '';

    public bool $sent = false;

    public function send(): void
    {
        $this->validate(['email' => ['required', 'email']], [], ['email' => 'correo']);

        $throttleKey = 'portal-forgot:'.request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $this->addError('email', 'Demasiados intentos. Inténtalo de nuevo en unos minutos.');

            return;
        }

        RateLimiter::hit($throttleKey, 600);
        Password::broker('client_users')->sendResetLink(['email' => Str::lower($this->email)]);

        // Mismo mensaje exista o no la cuenta, para no revelar qué correos son clientes.
        $this->sent = true;
    }

    public function render(): View
    {
        return view('livewire.portal.forgot-password')->layout('layouts::auth', [
            'title' => 'Recuperar contraseña',
            'heading' => '¿Olvidaste tu contraseña?',
            'subtitle' => 'Escribe el correo con el que ingresas al portal y te enviaremos un enlace para crear una nueva.',
            'eyebrow' => 'Portal de clientes',
        ]);
    }
}
