<?php

namespace Tests\Feature\Admin;

use App\AdminRole;
use App\Models\Project;
use App\Models\ProjectPayment;
use App\Models\ServicePayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class RevenueTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::create(2026, 12, 4, 9, 0, 0, 'America/Lima'));
    }

    public function test_only_verified_payments_are_counted(): void
    {
        $project = Project::factory()->create();
        ProjectPayment::factory()->for($project)->verified()->create(['amount' => 600, 'paid_at' => '2026-11-10']);
        ProjectPayment::factory()->for($project)->create(['amount' => 600, 'paid_at' => '2026-11-20']);
        ServicePayment::factory()->verified()->create(['amount' => 300, 'paid_at' => '2026-11-15']);

        $this->actingAs(User::factory()->withRole(AdminRole::Administrador)->create())
            ->get(route('admin.revenue'))
            ->assertOk()
            ->assertSeeInOrder(['Total 2026', 'S/ 900'])
            ->assertSeeInOrder(['Por verificar', 'S/ 600', '1 vouchers pendientes'])
            ->assertSee('Nov 2026');
    }

    public function test_the_export_is_an_excel_friendly_csv(): void
    {
        $project = Project::factory()->create(['name' => 'Sistema']);
        ProjectPayment::factory()->for($project)->verified()->create(['concept' => '=HYPERLINK("x")', 'amount' => 600, 'paid_at' => '2026-11-10']);

        $response = $this->actingAs(User::factory()->withRole(AdminRole::Administrador)->create())
            ->get(route('admin.revenue.export', ['anio' => 2026]))
            ->assertOk()
            ->assertDownload('ingresos-trepstom-2026.csv');

        $csv = (string) $response->getContent();
        $this->assertStringStartsWith("\u{FEFF}\"Fecha\";\"Tipo\";\"Cliente\";\"Detalle\";\"Método\";\"Monto (S/)\";\"Estado\"", $csv);
        $this->assertStringContainsString('"2026-11-10";"Proyecto"', $csv);
        $this->assertStringContainsString('"600,00";"Verificado"', $csv);
    }

    public function test_support_cannot_see_revenue(): void
    {
        $this->actingAs(User::factory()->withRole(AdminRole::Soporte)->create())
            ->get(route('admin.revenue'))
            ->assertForbidden();
    }
}
