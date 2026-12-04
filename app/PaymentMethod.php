<?php

namespace App;

enum PaymentMethod: string
{
    case Yape = 'yape';
    case Plin = 'plin';
    case TransferenciaBcp = 'transferencia_bcp';
    case TransferenciaInterbank = 'transferencia_interbank';
    case Efectivo = 'efectivo';

    public function label(): string
    {
        return match ($this) {
            self::Yape => 'Yape',
            self::Plin => 'Plin',
            self::TransferenciaBcp => 'Transferencia BCP',
            self::TransferenciaInterbank => 'Transferencia Interbank',
            self::Efectivo => 'Efectivo',
        };
    }
}
