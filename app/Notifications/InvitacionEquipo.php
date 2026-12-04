<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Invitación al panel: usa el flujo de restablecimiento de Fortify para definir la contraseña.
 */
class InvitacionEquipo extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $token, public string $invitedBy) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->from(config('trepstom.remitente.address'), config('trepstom.remitente.name'))
            ->subject('Te invitaron al panel de Trepstom')
            ->greeting('Hola, '.str($notifiable->name)->before(' ').'.')
            ->line("{$this->invitedBy} te invitó al panel de administración de Trepstom con el rol de ".($notifiable->adminRole()?->label() ?? 'equipo').'.')
            ->action('Definir mi contraseña', route('password.reset', ['token' => $this->token, 'email' => $notifiable->email]))
            ->line('Ingresarás con este correo: '.$notifiable->email)
            ->line('Si el enlace vence, pide que te reenvíen la invitación o usa "¿Olvidaste tu contraseña?" en el inicio de sesión.')
            ->salutation('Equipo Trepstom');
    }
}
