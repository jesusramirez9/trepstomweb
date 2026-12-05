<?php

namespace Tests\Feature\Portal;

use App\AdminRole;
use App\Livewire\Admin\PaymentModal;
use App\Livewire\Portal\Dashboard;
use App\Livewire\Portal\Login;
use App\Livewire\Portal\ResetPassword;
use App\Models\Client;
use App\Models\ClientUser;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\Service;
use App\Models\User;
use App\ProposalStatus;
use App\Services\PortalInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ClientPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_invited_client_defines_a_password_and_lands_in_the_portal(): void
    {
        $client = Client::factory()->create(['email' => 'carlos@ironboxgym.pe']);
        $link = app(PortalInvitation::class)->prepare($client);
        $token = basename((string) parse_url($link, PHP_URL_PATH));

        $this->get($link)->assertOk()->assertSee('Define tu contraseña');

        Livewire::withQueryParams(['email' => 'carlos@ironboxgym.pe'])
            ->test(ResetPassword::class, ['token' => $token])
            ->set('password', 'clave-segura-1')
            ->set('password_confirmation', 'clave-segura-1')
            ->call('save')
            ->assertRedirect(route('portal.dashboard'));

        $this->assertTrue(Auth::guard('client')->check());
        $this->assertNotNull($client->fresh()?->portal_invited_at);
    }

    public function test_a_client_logs_in_with_the_client_guard_only(): void
    {
        $clientUser = ClientUser::factory()->create(['email' => 'carlos@ironboxgym.pe', 'password' => 'secreto-123']);

        Livewire::test(Login::class)
            ->set('email', 'carlos@ironboxgym.pe')
            ->set('password', 'secreto-123')
            ->call('login')
            ->assertRedirect(route('portal.dashboard'));

        $this->assertTrue(Auth::guard('client')->user()?->is($clientUser));
        $this->assertFalse(Auth::guard('web')->check());

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_wrong_credentials_are_rejected(): void
    {
        ClientUser::factory()->create(['email' => 'carlos@ironboxgym.pe', 'password' => 'secreto-123']);

        Livewire::test(Login::class)
            ->set('email', 'carlos@ironboxgym.pe')
            ->set('password', 'otra')
            ->call('login')
            ->assertHasErrors('email');
    }

    public function test_a_client_only_sees_and_acts_on_its_own_records(): void
    {
        $clientUser = ClientUser::factory()->create();
        $ownService = Service::factory()->for($clientUser->client)->create(['domain' => 'propio.pe']);
        $otherService = Service::factory()->create(['domain' => 'ajeno.pe']);

        Livewire::actingAs($clientUser, 'client')
            ->test(Dashboard::class)
            ->assertSee('propio.pe')
            ->assertDontSee('ajeno.pe')
            ->call('uploadServiceVoucher', $ownService->id)
            ->assertDispatched('open-payment')
            ->call('uploadServiceVoucher', $otherService->id)
            ->assertNotFound();

        Livewire::actingAs($clientUser, 'client')
            ->test(PaymentModal::class, ['fromPortal' => true])
            ->call('openPayment', 'service', $otherService->id)
            ->assertForbidden();
    }

    public function test_a_client_uploads_a_renewal_voucher_from_the_portal(): void
    {
        Storage::fake('local');
        $clientUser = ClientUser::factory()->create();
        $service = Service::factory()->for($clientUser->client)->create();

        Livewire::actingAs($clientUser, 'client')
            ->test(PaymentModal::class, ['fromPortal' => true])
            ->call('openPayment', 'service', $service->id)
            ->set('voucher', UploadedFile::fake()->create('voucher.pdf', 200, 'application/pdf'))
            ->call('save')
            ->assertHasNoErrors();

        $payment = $service->payments()->sole();
        $this->assertTrue($payment->uploaded_by_client);
        $this->assertNull($payment->verified_at);

        Livewire::actingAs($clientUser, 'client')->test(Dashboard::class)->assertSee('Recibimos tu voucher. Lo estamos verificando.');
    }

    public function test_accepting_a_sent_proposal_from_the_portal_creates_the_project(): void
    {
        $clientUser = ClientUser::factory()->create();
        $proposal = Proposal::factory()->sent()->for($clientUser->client)->create();

        Livewire::actingAs($clientUser, 'client')->test(Dashboard::class)->call('acceptProposal', $proposal->id);

        $this->assertSame(ProposalStatus::Aceptada, $proposal->fresh()?->status);
        $this->assertSame(1, Project::query()->where('proposal_id', $proposal->id)->count());
    }

    public function test_the_admin_preview_is_read_only(): void
    {
        $admin = User::factory()->withRole(AdminRole::Administrador)->create();
        $client = Client::factory()->create();
        $proposal = Proposal::factory()->sent()->for($client)->create();

        Livewire::actingAs($admin)
            ->test(Dashboard::class, ['client' => $client])
            ->assertSee('Vista previa del portal de '.$client->business_name)
            ->call('acceptProposal', $proposal->id)
            ->assertForbidden();

        $this->assertSame(ProposalStatus::Enviada, $proposal->fresh()?->status);
    }

    public function test_a_client_downloads_the_pdf_of_its_sent_proposal(): void
    {
        $clientUser = ClientUser::factory()->create();
        $proposal = Proposal::factory()->sent()->for($clientUser->client)->create();

        Livewire::actingAs($clientUser, 'client')->test(Dashboard::class)->assertSee(route('portal.proposals.pdf', $proposal));

        $this->actingAs($clientUser, 'client')
            ->get(route('portal.proposals.pdf', $proposal))
            ->assertOk()
            ->assertDownload();
    }

    public function test_a_client_cannot_download_another_clients_proposal_or_a_draft(): void
    {
        $clientUser = ClientUser::factory()->create();
        $otherClientsProposal = Proposal::factory()->sent()->create();
        $draft = Proposal::factory()->for($clientUser->client)->create();

        $this->actingAs($clientUser, 'client')->get(route('portal.proposals.pdf', $otherClientsProposal))->assertForbidden();
        $this->actingAs($clientUser, 'client')->get(route('portal.proposals.pdf', $draft))->assertForbidden();
    }

    public function test_guests_are_sent_to_the_portal_login_to_download_a_proposal(): void
    {
        $this->get(route('portal.proposals.pdf', Proposal::factory()->sent()->create()))
            ->assertRedirect(route('portal.login'));
    }
}
