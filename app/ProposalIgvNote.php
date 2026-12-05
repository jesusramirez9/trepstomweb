<?php

namespace App;

/**
 * Nota de IGV que se imprime bajo el total del documento de propuesta.
 */
enum ProposalIgvNote: string
{
    case SinNota = 'sin_nota';
    case Incluye = 'incluye';
    case NoIncluye = 'no_incluye';

    public function label(): string
    {
        return match ($this) {
            self::SinNota => 'Sin nota',
            self::Incluye => 'Precios incluyen IGV',
            self::NoIncluye => 'Precios no incluyen IGV',
        };
    }
}
