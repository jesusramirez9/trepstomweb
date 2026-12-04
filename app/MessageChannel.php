<?php

namespace App;

enum MessageChannel: string
{
    case Correo = 'correo';
    case Whatsapp = 'whatsapp';

    public function label(): string
    {
        return match ($this) {
            self::Correo => 'Correo',
            self::Whatsapp => 'WhatsApp',
        };
    }

    /**
     * Texto legible de una lista de canales: "Correo y WhatsApp".
     *
     * @param  array<int, string>|null  $channels
     */
    public static function describe(?array $channels): string
    {
        return collect($channels ?? [])
            ->map(fn (string $channel): string => self::tryFrom($channel)?->label() ?? $channel)
            ->join(', ', ' y ');
    }
}
