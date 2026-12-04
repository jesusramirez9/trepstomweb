<?php

namespace Tests\Feature\Landing;

use App\CitaEstado;
use App\InquirySource;
use App\Mail\NuevaCita;
use App\Models\Cita;
use App\Models\Inquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class AgendarDiagnosticoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Jueves 3 de diciembre de 2026, 10:00 en Lima.
        Carbon::setTestNow(Carbon::create(2026, 12, 3, 10, 0, 0, 'America/Lima'));
    }

    public function test_it_offers_the_next_ten_business_days_starting_tomorrow(): void
    {
        $dias = Livewire::test('landing.agendar-diagnostico')->instance()->dias;

        $this->assertCount(10, $dias);
        $this->assertSame('2026-12-04', $dias[0]['fecha']);
        $this->assertSame('2026-12-07', $dias[1]['fecha']);
        $this->assertSame('2026-12-17', $dias[9]['fecha']);
        $this->assertSame('vie', $dias[0]['dia_semana']);
        $this->assertSame('dic', $dias[0]['mes']);
    }

    public function test_a_meeting_can_be_booked(): void
    {
        Mail::fake();

        Livewire::test('landing.agendar-diagnostico')
            ->set('fecha', '2026-12-07')
            ->set('hora', '10:00')
            ->assertSee('Reservar lunes, 7 de diciembre · 10:00')
            ->set('nombre', 'Ana Pérez')
            ->set('contacto', '+51 999 888 777')
            ->call('reservar')
            ->assertHasNoErrors()
            ->assertSet('reservado', true)
            ->assertSee('Te esperamos el lunes, 7 de diciembre a las 10:00.');

        $cita = Cita::sole();
        $this->assertSame('2026-12-07', $cita->fecha->toDateString());
        $this->assertSame('10:00', $cita->hora);
        $this->assertSame(CitaEstado::Pendiente, $cita->estado);

        Mail::assertSent(NuevaCita::class, fn (NuevaCita $mail) => $mail->hasTo('atencion@trepstom.com') && $mail->hasCc('jramg1295@gmail.com') && ! $mail->esReprogramacion);
    }

    public function test_day_and_time_are_required(): void
    {
        Livewire::test('landing.agendar-diagnostico')
            ->set('nombre', 'Ana Pérez')
            ->set('contacto', 'ana@example.com')
            ->call('reservar')
            ->assertHasErrors(['fecha' => 'required', 'hora' => 'required'])
            ->assertSee('Elige un día y una hora para reservar.');

        $this->assertDatabaseCount('citas', 0);
    }

    public function test_weekends_and_days_outside_the_window_are_rejected(): void
    {
        Livewire::test('landing.agendar-diagnostico')
            ->set('fecha', '2026-12-05')
            ->set('hora', '10:00')
            ->set('nombre', 'Ana Pérez')
            ->set('contacto', 'ana@example.com')
            ->call('reservar')
            ->assertHasErrors(['fecha' => 'in']);

        $this->assertDatabaseCount('citas', 0);
    }

    public function test_an_already_booked_slot_cannot_be_booked_again(): void
    {
        Cita::factory()->create(['fecha' => '2026-12-07', 'hora' => '10:00']);

        Livewire::test('landing.agendar-diagnostico')
            ->set('fecha', '2026-12-07')
            ->set('hora', '10:00')
            ->set('nombre', 'Ana Pérez')
            ->set('contacto', 'ana@example.com')
            ->call('reservar')
            ->assertHasErrors('hora')
            ->assertSet('reservado', false);

        $this->assertDatabaseCount('citas', 1);
    }

    public function test_a_cancelled_slot_becomes_available_again(): void
    {
        Mail::fake();
        Cita::factory()->cancelada()->create(['fecha' => '2026-12-07', 'hora' => '10:00']);

        Livewire::test('landing.agendar-diagnostico')
            ->set('fecha', '2026-12-07')
            ->set('hora', '10:00')
            ->set('nombre', 'Ana Pérez')
            ->set('contacto', 'ana@example.com')
            ->call('reservar')
            ->assertHasNoErrors()
            ->assertSet('reservado', true);
    }

    public function test_choosing_a_day_clears_a_time_that_is_taken_on_that_day(): void
    {
        Cita::factory()->create(['fecha' => '2026-12-08', 'hora' => '15:00']);

        Livewire::test('landing.agendar-diagnostico')
            ->set('fecha', '2026-12-07')
            ->set('hora', '15:00')
            ->set('fecha', '2026-12-08')
            ->assertSet('hora', null);
    }

    public function test_changing_the_date_reschedules_the_same_meeting(): void
    {
        Mail::fake();

        Livewire::test('landing.agendar-diagnostico')
            ->set('fecha', '2026-12-07')
            ->set('hora', '10:00')
            ->set('nombre', 'Ana Pérez')
            ->set('contacto', 'ana@example.com')
            ->call('reservar')
            ->call('cambiarFecha')
            ->assertSet('reservado', false)
            ->set('fecha', '2026-12-09')
            ->set('hora', '16:00')
            ->call('reservar')
            ->assertHasNoErrors()
            ->assertSet('reservado', true);

        $cita = Cita::sole();
        $this->assertSame('2026-12-09', $cita->fecha->toDateString());
        $this->assertSame('16:00', $cita->hora);

        Mail::assertSent(NuevaCita::class, fn (NuevaCita $mail) => $mail->esReprogramacion);

        $inquiry = Inquiry::sole();
        $this->assertSame(InquirySource::Agenda, $inquiry->source);
        $this->assertSame('ana@example.com', $inquiry->email);
        $this->assertStringContainsString('16:00', (string) $inquiry->message);
    }
}
