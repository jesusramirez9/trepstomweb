<?php

namespace Tests\Feature\Landing;

use App\InquirySource;
use App\Mail\NuevoLead;
use App\Models\Inquiry;
use App\Rubro;
use App\Services\Recaptcha;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class FormularioCotizacionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.recaptcha.secret_key' => 'clave-secreta']);
        Mail::fake();
    }

    public function test_a_quote_request_is_stored_after_verifying_the_captcha(): void
    {
        Http::fake([Recaptcha::VERIFY_URL => Http::response(['success' => true])]);

        $this->formularioCompleto()
            ->call('enviar')
            ->assertHasNoErrors()
            ->assertSet('enviado', true)
            ->assertSee('¡Gracias! Recibimos tu solicitud.');

        $inquiry = Inquiry::sole();
        $this->assertSame(InquirySource::Formulario, $inquiry->source);
        $this->assertSame('Ana Pérez', $inquiry->name);
        $this->assertSame(Rubro::Gimnasio, $inquiry->rubro);
        $this->assertSame('ana@example.com', $inquiry->email);

        Http::assertSent(fn ($request) => $request->url() === Recaptcha::VERIFY_URL
            && $request['secret'] === 'clave-secreta'
            && $request['response'] === 'token-valido');

        Mail::assertSent(NuevoLead::class, fn (NuevoLead $mail) => $mail->hasTo('atencion@trepstom.com'));
    }

    public function test_the_captcha_is_required(): void
    {
        Http::fake();

        $this->formularioCompleto()
            ->set('captcha', '')
            ->call('enviar')
            ->assertHasErrors(['captcha' => 'required'])
            ->assertSee('Confirma que no eres un robot para enviar el formulario.');

        Http::assertNothingSent();
        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_a_captcha_rejected_by_google_is_not_accepted(): void
    {
        Http::fake([Recaptcha::VERIFY_URL => Http::response(['success' => false])]);

        $this->formularioCompleto()
            ->call('enviar')
            ->assertHasErrors('captcha')
            ->assertSet('captcha', '')
            ->assertDispatched('recaptcha-reset')
            ->assertSet('enviado', false);

        $this->assertDatabaseCount('inquiries', 0);
        Mail::assertNothingSent();
    }

    public function test_name_and_a_valid_email_are_required(): void
    {
        Http::fake();

        Livewire::test('landing.formulario-cotizacion')
            ->set('email', 'no-es-correo')
            ->set('captcha', 'token-valido')
            ->call('enviar')
            ->assertHasErrors(['nombre' => 'required', 'email' => 'email']);

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_choosing_a_plan_preselects_its_industry(): void
    {
        Http::fake([Recaptcha::VERIFY_URL => Http::response(['success' => true])]);

        $this->formularioCompleto()
            ->set('rubro', null)
            ->dispatch('plan-elegido', rubro: 'E-commerce', plan: 'Tienda en línea')
            ->assertSet('rubro', 'E-commerce')
            ->assertSet('plan', 'Tienda en línea')
            ->call('enviar')
            ->assertHasNoErrors();

        $this->assertSame('Tienda en línea', Inquiry::sole()->meta['plan']);
    }

    public function test_unknown_plan_data_is_ignored(): void
    {
        Livewire::test('landing.formulario-cotizacion')
            ->dispatch('plan-elegido', rubro: 'Hackeo', plan: 'Gratis')
            ->assertSet('rubro', null)
            ->assertSet('plan', null);
    }

    public function test_a_new_request_can_be_started_after_sending(): void
    {
        Http::fake([Recaptcha::VERIFY_URL => Http::response(['success' => true])]);

        $this->formularioCompleto()
            ->call('enviar')
            ->call('nuevaSolicitud')
            ->assertSet('enviado', false)
            ->assertSet('nombre', '')
            ->assertSet('rubro', null);
    }

    private function formularioCompleto(): Testable
    {
        return Livewire::test('landing.formulario-cotizacion')
            ->set('nombre', 'Ana Pérez')
            ->set('empresa', 'Gym Ana')
            ->set('email', 'ana@example.com')
            ->set('telefono', '999888777')
            ->set('rubro', 'Gimnasio')
            ->set('mensaje', 'Llevo las membresías en Excel.')
            ->set('captcha', 'token-valido');
    }
}
