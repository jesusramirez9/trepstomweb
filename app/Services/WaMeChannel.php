<?php

namespace App\Services;

use App\Contracts\WhatsAppChannel;

/**
 * WhatsApp sin API: genera el enlace https://wa.me/51XXXXXXXXX?text=… para abrirlo en una pestaña nueva.
 */
class WaMeChannel implements WhatsAppChannel
{
    public function send(string $phone, string $message): ?string
    {
        return 'https://wa.me/'.$this->normalizePhone($phone).'?text='.rawurlencode($message);
    }

    public function normalizePhone(string $phone): string
    {
        $digits = (string) preg_replace('/\D/', '', $phone);

        return strlen($digits) === 9 ? '51'.$digits : $digits;
    }
}
