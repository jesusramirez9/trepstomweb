<?php

namespace App\Services;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Mail;
use Throwable;

class NotificadorLanding
{
    /**
     * Envía el aviso interno de un nuevo lead o cita.
     *
     * Un fallo del servidor de correo no debe impedir que el visitante vea la
     * confirmación: el registro ya quedó guardado, así que solo se reporta el error.
     */
    public function enviar(Mailable $correo): bool
    {
        try {
            Mail::to(config('landing.email_notificaciones'))
                ->cc(array_filter((array) config('landing.email_copia')))
                ->send($correo);

            return true;
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }
    }
}
