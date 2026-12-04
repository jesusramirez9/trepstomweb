<?php

namespace App\Notifications;

use App\Models\ClientUser;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Enlace para restablecer la contraseña del portal de clientes.
 */
class RestablecerContrasenaPortal extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $token) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(ClientUser $notifiable): MailMessage
    {
        return (new MailMessage)
            ->from(config('trepstom.remitente.address'), config('trepstom.remitente.name'))
            ->subject('Restablece tu contraseña del portal Trepstom')
            ->greeting('Hola, '.$notifiable->client->firstName().'.')
            ->line('Recibimos una solicitud para restablecer la contraseña de tu portal de cliente en Trepstom.')
            ->action('Crear nueva contraseña', route('portal.password.reset', ['token' => $this->token, 'email' => $notifiable->email]))
            ->line('Si no lo solicitaste, puedes ignorar este correo: tu contraseña seguirá igual.')
            ->salutation('Equipo Trepstom');
    }
}
