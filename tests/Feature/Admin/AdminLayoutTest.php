<?php

namespace Tests\Feature\Admin;

use App\AdminRole;
use App\Livewire\Admin\Sidebar;
use App\Models\Inquiry;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdminLayoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::create(2026, 12, 4, 9, 0, 0, 'America/Lima'));
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_the_dashboard_renders_inside_the_admin_layout(): void
    {
        $user = User::factory()->withRole(AdminRole::Ventas)->create(['name' => 'Valeria Campos']);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Panel de administración')
            ->assertSee('Hola, Valeria')
            ->assertSee('Viernes 4 de diciembre de 2026')
            ->assertSee('Ventas')
            ->assertSee('Cerrar sesión');
    }

    public function test_the_sidebar_component_counts_new_inquiries_and_expiring_services(): void
    {
        Inquiry::factory()->count(2)->create();
        Service::factory()->create(['expires_on' => today()->addDays(10)]);
        Service::factory()->create(['expires_on' => today()->subDay()]);
        Service::factory()->create(['expires_on' => today()->addDays(90)]);

        $sidebar = new Sidebar;

        $this->assertSame(2, (fn (): ?int => $this->newInquiriesCount())->call($sidebar));
        $this->assertSame(2, (fn (): ?int => $this->expiringServicesCount())->call($sidebar));
    }
}
