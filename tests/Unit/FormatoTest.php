<?php

namespace Tests\Unit;

use App\Rubro;
use App\Services\Formato;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\TestCase;

class FormatoTest extends TestCase
{
    public function test_money_uses_soles_with_thousands_separator(): void
    {
        $this->assertSame('S/ 1,200', Formato::money(1200));
        $this->assertSame('S/ 1,081', Formato::money(1080.5));
        $this->assertSame('S/ 0', Formato::money(null));
    }

    public function test_dates_are_written_in_peruvian_spanish(): void
    {
        $date = CarbonImmutable::create(2026, 12, 4, 9, 42);

        $this->assertSame('4 dic 2026', Formato::date($date));
        $this->assertSame('4 dic 2026, 09:42', Formato::dateTime($date));
        $this->assertSame('Viernes 4 de diciembre de 2026', Formato::longDate($date));
    }

    public function test_free_text_rubros_are_normalized(): void
    {
        $this->assertSame(Rubro::Reposteria, Rubro::fromLabel('Repostería'));
        $this->assertSame(Rubro::Ecommerce, Rubro::fromLabel('E-commerce'));
        $this->assertSame(Rubro::Otro, Rubro::fromLabel('Contabilidad'));
        $this->assertNull(Rubro::fromLabel(''));
    }
}
