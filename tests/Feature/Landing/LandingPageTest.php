<?php

namespace Tests\Feature\Landing;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_renders_every_landing_section(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Automatizamos lo que hoy te quita')
            ->assertSee('id="servicios"', false)
            ->assertSee('id="como-funciona"', false)
            ->assertSee('id="beneficios"', false)
            ->assertSee('id="calculadora"', false)
            ->assertSee('id="planes"', false)
            ->assertSee('id="faq"', false)
            ->assertSee('id="contacto"', false)
            ->assertSee('Agendar gratis')
            ->assertSeeLivewire('landing.calculadora-ahorro')
            ->assertSeeLivewire('landing.agendar-diagnostico')
            ->assertSeeLivewire('landing.formulario-cotizacion');
    }

    public function test_pricing_section_can_be_hidden_by_config(): void
    {
        config(['landing.mostrar_planes' => false]);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('id="planes"', false)
            ->assertDontSee('Precios claros desde el inicio');
    }
}
