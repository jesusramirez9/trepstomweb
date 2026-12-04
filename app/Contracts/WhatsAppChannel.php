<?php

namespace App\Contracts;

/**
 * Canal de WhatsApp. Hoy se implementa con enlaces wa.me que abre el navegador;
 * más adelante se puede cambiar por la API de WhatsApp Business sin tocar las pantallas.
 */
interface WhatsAppChannel
{
    /**
     * Envía el mensaje. Devuelve la URL que el navegador debe abrir, o null si
     * el envío se completó en el servidor (por ejemplo, vía API).
     */
    public function send(string $phone, string $message): ?string;

    /**
     * Teléfono en formato internacional solo con dígitos (51987654321).
     */
    public function normalizePhone(string $phone): string;
}
