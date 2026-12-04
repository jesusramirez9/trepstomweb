<?php

namespace Tests\Feature\Admin;

use App\InquiryStatus;
use App\Models\Client;
use App\Models\Inquiry;
use App\Models\MessageTemplate;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\ServiceStatus;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DemoDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_database_seeder_fills_every_screen_with_example_data(): void
    {
        Storage::fake('local');

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(4, User::count());
        $this->assertTrue(User::where('email', 'atencion@trepstom.com')->firstOrFail()->is_owner);
        $this->assertSame(6, Client::count());
        $this->assertSame(6, MessageTemplate::count());
        $this->assertSame(300.0, Setting::hostingDefaultPrice());
        $this->assertSame(3, Inquiry::where('status', InquiryStatus::Nueva)->count());
        $this->assertSame(2, Project::count());

        $statuses = Service::all()->map(fn (Service $service): ServiceStatus => $service->status());
        $this->assertContains(ServiceStatus::Vencido, $statuses);
        $this->assertContains(ServiceStatus::PorVencer, $statuses);
        $this->assertContains(ServiceStatus::Vigente, $statuses);

        $awaitingFollowup = Proposal::with('followups')->get()->filter(fn (Proposal $proposal): bool => $proposal->needsFollowup());
        $this->assertCount(1, $awaitingFollowup);

        $ironBox = Service::where('domain', 'ironboxgym.pe')->firstOrFail();
        $this->assertSame('Ib#2025-cp', $ironBox->cpanel_password);
        $this->assertNotSame('Ib#2025-cp', $ironBox->getRawOriginal('cpanel_password'));

        Storage::disk('local')->assertExists('manuales/guia-de-cpanel-trepstom.pdf');
    }
}
