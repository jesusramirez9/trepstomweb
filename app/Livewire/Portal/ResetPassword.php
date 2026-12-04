<?php

namespace App\Livewire\Portal;

use App\Models\ClientUser;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Define la contraseña del portal (invitación) o crea una nueva (recuperación).
 */
class ResetPassword extends Component
{
    #[Locked]
    public string $token = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    #[Locked]
    public bool $isInvitation = false;

    public function mount(string $token): void
    {
        $this->token = $token;
        $this->email = (string) request()->query('email', '');
        $this->isInvitation = ClientUser::query()->where('email', Str::lower($this->email))->whereNull('password')->exists();
    }

    public function save(): void
    {
        $this->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ], [], ['email' => 'correo', 'password' => 'contraseña']);

        $status = Password::broker('client_users')->reset(
            [
                'email' => Str::lower($this->email),
                'password' => $this->password,
                'password_confirmation' => $this->password_confirmation,
                'token' => $this->token,
            ],
            function (ClientUser $clientUser, string $password): void {
                $clientUser->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
                event(new PasswordReset($clientUser));
                Auth::guard('client')->login($clientUser);
            },
        );

        if ($status !== Password::PASSWORD_RESET) {
            $this->addError('email', 'El enlace no es válido o ya venció. Pide uno nuevo.');

            return;
        }

        session()->regenerate();
        $this->redirectRoute('portal.dashboard');
    }

    public function render(): View
    {
        return view('livewire.portal.reset-password')->layout('layouts::auth', [
            'title' => $this->isInvitation ? 'Define tu contraseña' : 'Nueva contraseña',
            'heading' => $this->isInvitation ? 'Define tu contraseña' : 'Crea una nueva contraseña',
            'subtitle' => $this->isInvitation
                ? 'Elige una contraseña para entrar a tu portal de cliente de Trepstom.'
                : 'Escribe tu nueva contraseña para el portal.',
            'eyebrow' => 'Portal de clientes',
        ]);
    }
}
