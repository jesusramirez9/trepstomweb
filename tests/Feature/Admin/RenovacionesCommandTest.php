<?php

namespace Tests\Feature\Admin;

use App\Mail\ResumenRenovaciones;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RenovacionesCommandTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::create(2026, 12, 4, 8, 0, 0, 'America/Lima'));
        Mail::fake();
    }

    public function test_it_mails_the_team_a_summary_of_milestones_and_expired_services(): void
    {
        Service::factory()->create(['domain' => 'quince.pe', 'expires_on' => today()->addDays(15)]);
        Service::factory()->create(['domain' => 'vencido.pe', 'expires_on' => today()->subDays(3)]);
        Service::factory()->create(['domain' => 'veinte.pe', 'expires_on' => today()->addDays(20)]);

        $this->artisan('trepstom:renovaciones')->assertSuccessful();

        Mail::assertSent(ResumenRenovaciones::class, function (ResumenRenovaciones $mail): bool {
            return $mail->hasTo('atencion@trepstom.com')
                && $mail->upcoming->pluck('domain')->all() === ['quince.pe']
                && $mail->expired->pluck('domain')->all() === ['vencido.pe'];
        });
        Mail::assertSentCount(1);
    }

    public function test_nothing_is_sent_when_there_is_nothing_to_report(): void
    {
        Service::factory()->create(['expires_on' => today()->addDays(20)]);

        $this->artisan('trepstom:renovaciones')->assertSuccessful();

        Mail::assertNothingSent();
    }
}
