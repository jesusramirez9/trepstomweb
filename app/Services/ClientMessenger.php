<?php

namespace App\Services;

use App\Contracts\WhatsAppChannel;
use App\Mail\MensajeCliente;
use App\MessageChannel;
use App\Models\Client;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

/**
 * Envía un mensaje a un cliente por correo (en cola) y/o WhatsApp.
 */
class ClientMessenger
{
    public function __construct(private WhatsAppChannel $whatsApp) {}

    /**
     * Valida que el cliente tenga el dato de cada canal elegido.
     *
     * @param  array<int, string>  $channels
     *
     * @throws ValidationException
     */
    public function ensureReachable(Client $client, array $channels, string $field = 'channels'): void
    {
        if ($channels === []) {
            throw ValidationException::withMessages([$field => 'Elige al menos un canal.']);
        }

        if (in_array(MessageChannel::Correo->value, $channels, true) && blank($client->email)) {
            throw ValidationException::withMessages([$field => 'El cliente no tiene correo registrado.']);
        }

        if (in_array(MessageChannel::Whatsapp->value, $channels, true) && blank($client->phone)) {
            throw ValidationException::withMessages([$field => 'El cliente no tiene WhatsApp registrado.']);
        }
    }

    /**
     * Devuelve la URL de WhatsApp que el navegador debe abrir, o null.
     *
     * @param  array<int, string>  $channels
     * @param  list<array{path: string, name: string}>  $files
     */
    public function send(Client $client, string $subject, string $body, array $channels, array $files = []): ?string
    {
        $this->ensureReachable($client, $channels);

        if (in_array(MessageChannel::Correo->value, $channels, true)) {
            Mail::to((string) $client->email, $client->contact_name)->queue(new MensajeCliente($subject, $body, $files));
        }

        if (in_array(MessageChannel::Whatsapp->value, $channels, true)) {
            return $this->whatsApp->send((string) $client->phone, $body);
        }

        return null;
    }

    /**
     * Canales marcados por defecto: solo los que el cliente tiene registrados.
     *
     * @return list<string>
     */
    public static function defaultChannels(Client $client): array
    {
        return array_values(array_filter([
            filled($client->email) ? MessageChannel::Correo->value : null,
            filled($client->phone) ? MessageChannel::Whatsapp->value : null,
        ]));
    }
}
