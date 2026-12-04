<?php

namespace Tests\Feature\Landing;

use App\LeadOrigen;
use App\Mail\NuevoLead;
use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class CalculadoraAhorroTest extends TestCase
{
    use RefreshDatabase;

    public function test_savings_stay_hidden_until_an_email_is_left(): void
    {
        Livewire::test('landing.calculadora-ahorro')
            ->assertSet('desbloqueado', false)
            ->assertSee('blur-[10px]', false)
            ->assertDontSee('Te enviamos a');
    }

    public function test_leaving_an_email_stores_the_lead_and_reveals_the_savings(): void
    {
        Mail::fake();

        Livewire::test('landing.calculadora-ahorro')
            ->set('personas', 5)
            ->set('horas', 20)
            ->set('costoHora', 25)
            ->set('email', 'cliente@example.com')
            ->call('desbloquear')
            ->assertHasNoErrors()
            ->assertSet('desbloqueado', true)
            ->assertSee('S/ <span x-text="formato(ahorroAnual)">78,000</span>', false)
            ->assertSee('Te enviamos a cliente@example.com');

        $lead = Lead::sole();
        $this->assertSame(LeadOrigen::Calculadora, $lead->origen);
        $this->assertSame('cliente@example.com', $lead->email);
        $this->assertSame([
            'personas' => 5,
            'horas_por_semana' => 20,
            'costo_hora' => 25,
            'horas_al_mes' => 260,
            'ahorro_anual' => 78000,
        ], $lead->meta);

        Mail::assertSent(NuevoLead::class, fn (NuevoLead $mail) => $mail->hasTo('atencion@trepstom.com') && $mail->hasCc('jramg1295@gmail.com') && $mail->lead->is($lead));
    }

    public function test_email_must_be_valid(): void
    {
        Livewire::test('landing.calculadora-ahorro')
            ->set('email', 'no-es-correo')
            ->call('desbloquear')
            ->assertHasErrors(['email' => 'email'])
            ->assertSet('desbloqueado', false);

        $this->assertDatabaseCount('leads', 0);
    }

    public function test_slider_values_outside_the_allowed_range_are_rejected(): void
    {
        Livewire::test('landing.calculadora-ahorro')
            ->set('personas', 500)
            ->set('email', 'cliente@example.com')
            ->call('desbloquear')
            ->assertHasErrors(['personas' => 'between']);

        $this->assertDatabaseCount('leads', 0);
    }

    public function test_submissions_are_rate_limited(): void
    {
        Mail::fake();

        $componente = Livewire::test('landing.calculadora-ahorro')->set('email', 'cliente@example.com');

        foreach (range(1, 5) as $intento) {
            $componente->call('desbloquear')->assertHasNoErrors();
        }

        $componente->call('desbloquear')->assertHasErrors('email');

        $this->assertDatabaseCount('leads', 5);
    }
}
