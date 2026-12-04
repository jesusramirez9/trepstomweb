<?php

namespace App;

/**
 * Estado calculado de un servicio según los días que faltan para su vencimiento.
 */
enum ServiceStatus: string
{
    case Vigente = 'vigente';
    case PorVencer = 'por_vencer';
    case Vencido = 'vencido';

    public const int WARNING_DAYS = 30;

    public static function fromDaysLeft(int $daysLeft): self
    {
        return match (true) {
            $daysLeft < 0 => self::Vencido,
            $daysLeft <= self::WARNING_DAYS => self::PorVencer,
            default => self::Vigente,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Vigente => 'Vigente',
            self::PorVencer => 'Por vencer',
            self::Vencido => 'Vencido',
        };
    }

    public function tone(): StatusTone
    {
        return match ($this) {
            self::Vigente => StatusTone::Success,
            self::PorVencer => StatusTone::Warning,
            self::Vencido => StatusTone::Solid,
        };
    }

    /**
     * Color del texto de vencimiento en las listas (Clientes, Dominio y hosting).
     */
    public function textClass(): string
    {
        return match ($this) {
            self::Vigente => 'text-muted',
            self::PorVencer => 'text-warning',
            self::Vencido => 'text-brand-red',
        };
    }
}
