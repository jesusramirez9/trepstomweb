<?php

namespace App\Services;

/**
 * Totales de una propuesta: precio del plan (snapshot) + adicionales, menos el descuento.
 * La administración anual de dominio y hosting se muestra aparte y no suma al pago único.
 */
class ProposalCalculator
{
    /**
     * @param  iterable<float|int|string|null>  $itemAmounts
     * @return array{subtotal: float, discount: float, total: float}
     */
    public static function totals(float $planPrice, iterable $itemAmounts, float $discountPercent): array
    {
        $subtotal = $planPrice;

        foreach ($itemAmounts as $amount) {
            $subtotal += self::number($amount);
        }

        $discount = $subtotal * min(100, max(0, $discountPercent)) / 100;

        return ['subtotal' => $subtotal, 'discount' => $discount, 'total' => $subtotal - $discount];
    }

    /**
     * Convierte lo que se escribe en un campo de monto ("S/ 1,200") en número.
     */
    public static function number(float|int|string|null $value): float
    {
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }

        $clean = (string) preg_replace('/[^0-9.]/', '', (string) $value);

        return is_numeric($clean) ? (float) $clean : 0.0;
    }
}
