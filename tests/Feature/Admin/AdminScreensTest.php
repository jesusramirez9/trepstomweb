<?php

namespace Tests\Feature\Admin;

use App\Models\Client;
use App\Models\ClientUser;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Con los datos de ejemplo, cada pantalla del panel y del portal se pinta sin errores.
 */
class AdminScreensTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_every_admin_screen_renders_for_the_administrator(): void
    {
        $admin = User::query()->where('email', 'atencion@trepstom.com')->firstOrFail();
        $client = Client::query()->where('business_name', 'Iron Box Gym')->firstOrFail();
        $proposal = Proposal::query()->firstOrFail();

        $this->actingAs($admin);

        $this->get(route('admin.clients.index'))->assertOk()->assertSee('Iron Box Gym');
        $this->get(route('admin.clients.show', $client))->assertOk()->assertSee('Historial')->assertSee('Portal del cliente');
        $this->get(route('admin.proposals.editor', $client))->assertOk()->assertSee('Vista previa');
        $this->get(route('admin.proposals.editor', [$proposal->client, $proposal]))->assertOk()->assertSee($proposal->number);
        $this->get(route('admin.inquiries.index'))->assertOk()->assertSee('Nuevas');
        $this->get(route('admin.catalog'))->assertOk()->assertSee('Catálogo de servicios');
        $this->get(route('admin.projects.index'))->assertOk()->assertSee('Cobrado');
        $this->get(route('admin.projects.show', Project::query()->firstOrFail()))->assertOk()->assertSee('Cobros');
        $this->get(route('admin.services.index'))->assertOk()->assertSee('Por vencer');
        $this->get(route('admin.services.show', Service::query()->firstOrFail()))->assertOk()->assertSee('Pagos por año');
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Requiere atención')->assertSee('Actividad reciente');
        $this->get(route('admin.revenue'))->assertOk()->assertSee('Por mes');
        $this->get(route('admin.templates'))->assertOk()->assertSee('Variables disponibles');
        $this->get(route('admin.users'))->assertOk()->assertSee('Administrador (titular)');
        $this->get(route('admin.clients.portal-preview', $client))->assertOk()->assertSee('Vista previa del portal de Iron Box Gym');
    }

    public function test_the_client_portal_renders_for_its_user(): void
    {
        $clientUser = ClientUser::query()->where('email', 'carlos@ironboxgym.pe')->firstOrFail();

        $this->actingAs($clientUser, 'client')
            ->get(route('portal.dashboard'))
            ->assertOk()
            ->assertSee('Hola, Carlos')
            ->assertSee('ironboxgym.pe')
            ->assertDontSee('Vista previa del portal');
    }

    public function test_guests_of_the_portal_are_sent_to_the_portal_login(): void
    {
        $this->get(route('portal.dashboard'))->assertRedirect(route('portal.login'));
        $this->get(route('portal.login'))->assertOk()->assertSee('Portal de clientes');
    }
}
