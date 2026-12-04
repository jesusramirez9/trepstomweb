<?php

namespace App;

enum InquirySource: string
{
    case Formulario = 'formulario';
    case Calculadora = 'calculadora';
    case Agenda = 'agenda';

    public function label(): string
    {
        return match ($this) {
            self::Formulario => 'Formulario web',
            self::Calculadora => 'Calculadora de ahorro',
            self::Agenda => 'Agenda diagnóstico',
        };
    }
}
