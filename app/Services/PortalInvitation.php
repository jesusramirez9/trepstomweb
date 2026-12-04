<?php

namespace App\Services;

use App\Models\Client;
use App\Models\ClientUser;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

/**
 * Crea o actualiza el acceso al portal de un cliente y genera su enlace para definir contraseña.
 */
class PortalInvitation
{
    /**
     * @throws ValidationException
     */
    public function prepare(Client $client): string
    {
        if (blank($client->email)) {
            throw ValidationException::withMessages(['channels' => 'Registra el correo del cliente antes de invitarlo al portal.']);
        }

        $clientUser = ClientUser::query()->updateOrCreate(
            ['client_id' => $client->id],
            ['email' => mb_strtolower((string) $client->email)],
        );

        $token = Password::broker('client_users')->createToken($clientUser);

        $client->forceFill(['portal_invited_at' => now()])->save();

        return route('portal.password.reset', ['token' => $token, 'email' => $clientUser->email]);
    }
}
