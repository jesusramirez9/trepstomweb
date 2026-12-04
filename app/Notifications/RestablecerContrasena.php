<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Enlace para restablecer la contraseña de un miembro del equipo.
 */
class RestablecerContrasena extends Notification implements ShouldQueue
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

    public function toMail(User $notifiable): MailMessage
    {
        $minutes = (int) config('auth.passwords.users.expire', 60);

        return (new MailMessage)
            ->from(config('trepstom.remitente.address'), config('trepstom.remitente.name'))
            ->subject('Restablece tu contraseña del panel Trepstom')
            ->greeting('Hola, '.str($notifiable->name)->before(' ').'.')
            ->line('Recibimos una solicitud para restablecer la contraseña de tu cuenta del panel de Trepstom.')
            ->action('Crear nueva contraseña', $this->resetUrl($notifiable))
            ->line("El enlace vence en {$minutes} minutos.")
            ->line('Si no lo solicitaste, puedes ignorar este correo: tu contraseña seguirá igual.')
            ->salutation('Equipo Trepstom');
    }

    protected function resetUrl(User $notifiable): string
    {
        return route('password.reset', ['token' => $this->token, 'email' => $notifiable->email]);
    }
}
