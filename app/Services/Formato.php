<?php

namespace App\Services;

use Carbon\CarbonInterface;

/**
 * Formatos de moneda y fecha usados en todo el panel (español de Perú).
 */
class Formato
{
    private const array MONTHS_SHORT = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];

    private const array MONTHS_LONG = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];

    private const array WEEKDAYS = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];

    /**
     * "S/ 1,200": soles redondeados, con coma de miles.
     */
    public static function money(float|int|null $amount): string
    {
        return 'S/ '.number_format(round((float) $amount), 0, '.', ',');
    }

    /**
     * "4 dic 2026".
     */
    public static function date(?CarbonInterface $date): string
    {
        if ($date === null) {
            return '';
        }

        return $date->day.' '.self::MONTHS_SHORT[$date->month - 1].' '.$date->year;
    }

    /**
     * "4 dic 2026, 09:42".
     */
    public static function dateTime(?CarbonInterface $date): string
    {
        return $date === null ? '' : self::date($date).', '.$date->format('H:i');
    }

    /**
     * "Viernes 4 de diciembre de 2026".
     */
    public static function longDate(CarbonInterface $date): string
    {
        return self::WEEKDAYS[$date->dayOfWeek].' '.$date->day.' de '.self::MONTHS_LONG[$date->month - 1].' de '.$date->year;
    }

    /**
     * "4 de diciembre de 2026" (documentos formales).
     */
    public static function fullDate(CarbonInterface $date): string
    {
        return $date->copy()->locale('es')->translatedFormat('j \d\e F \d\e Y');
    }

    public static function monthShort(int $month): string
    {
        return self::MONTHS_SHORT[$month - 1];
    }
}
