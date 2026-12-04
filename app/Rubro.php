<?php

namespace App;

enum Rubro: string
{
    case Gimnasio = 'gimnasio';
    case Reposteria = 'reposteria';
    case Veterinaria = 'veterinaria';
    case Ecommerce = 'ecommerce';
    case Otro = 'otro';

    public function label(): string
    {
        return match ($this) {
            self::Gimnasio => 'Gimnasio',
            self::Reposteria => 'Repostería',
            self::Veterinaria => 'Veterinaria',
            self::Ecommerce => 'E-commerce',
            self::Otro => 'Otro',
        };
    }

    /**
     * Normaliza los rubros escritos a mano (landing, datos antiguos) al enum.
     */
    public static function fromLabel(?string $value): ?self
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $normalized = str((string) $value)->ascii()->lower()->replace(['-', ' '], '')->toString();

        return match (true) {
            str_contains($normalized, 'gimnasio'), str_contains($normalized, 'gym') => self::Gimnasio,
            str_contains($normalized, 'reposteria'), str_contains($normalized, 'pasteleria') => self::Reposteria,
            str_contains($normalized, 'veterinaria') => self::Veterinaria,
            str_contains($normalized, 'ecommerce'), str_contains($normalized, 'tienda') => self::Ecommerce,
            default => self::Otro,
        };
    }
}
