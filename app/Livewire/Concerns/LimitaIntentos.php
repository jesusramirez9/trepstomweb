<?php

namespace App\Livewire\Concerns;

use Illuminate\Support\Facades\RateLimiter;

trait LimitaIntentos
{
    /**
     * Registra un intento de la acción para la IP actual y, si ya se superó el
     * límite, agrega el error al campo indicado.
     */
    protected function superoLimiteDeIntentos(string $accion, string $campoError, int $maximo = 5, int $segundos = 600): bool
    {
        $clave = "landing-{$accion}:".request()->ip();

        if (RateLimiter::tooManyAttempts($clave, $maximo)) {
            $this->addError($campoError, 'Demasiados intentos. Inténtalo de nuevo en unos minutos.');

            return true;
        }

        RateLimiter::hit($clave, $segundos);

        return false;
    }
}
