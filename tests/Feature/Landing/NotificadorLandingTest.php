<?php

namespace Tests\Feature\Landing;

use App\Models\Cita;
use App\Models\Inquiry;
use App\Services\Recaptcha;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use RuntimeException;
use Tests\TestCase;

class NotificadorLandingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Exceptions::fake();
        Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP caído'));
    }

    public function test_a_booking_is_confirmed_even_if_the_mail_server_fails(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 3, 10, 0, 0, 'America/Lima'));

        Livewire::test('landing.agendar-diagnostico')
            ->set('fecha', '2026-12-07')
            ->set('hora', '10:00')
            ->set('nombre', 'Ana Pérez')
            ->set('contacto', 'ana@example.com')
            ->call('reservar')
            ->assertHasNoErrors()
            ->assertSet('reservado', true);

        $this->assertSame(1, Cita::count());
        Exceptions::assertReported(fn (RuntimeException $e) => $e->getMessage() === 'SMTP caído');
    }

    public function test_a_quote_request_is_confirmed_even_if_the_mail_server_fails(): void
    {
        Http::fake([Recaptcha::VERIFY_URL => Http::response(['success' => true])]);

        Livewire::test('landing.formulario-cotizacion')
            ->set('nombre', 'Ana Pérez')
            ->set('email', 'ana@example.com')
            ->set('captcha', 'token-valido')
            ->call('enviar')
            ->assertHasNoErrors()
            ->assertSet('enviado', true);

        $this->assertSame(1, Inquiry::count());
        Exceptions::assertReported(RuntimeException::class);
    }
}
