<?php

namespace Tests\Feature\Admin;

use App\AdminRole;
use App\ClientStatus;
use App\Livewire\Admin\Proposals\Editor;
use App\Mail\PropuestaEnviada;
use App\Models\CatalogExtra;
use App\Models\CatalogPlan;
use App\Models\Client;
use App\Models\Proposal;
use App\Models\User;
use App\ProposalStatus;
use App\Services\ProposalDocument;
use App\Services\ProposalWorkflow;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class ProposalEditorTest extends TestCase
{
    use RefreshDatabase;

    private User $seller;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::create(2026, 12, 4, 9, 0, 0, 'America/Lima'));
        $this->seed(CatalogSeeder::class);
        $this->seller = User::factory()->withRole(AdminRole::Ventas)->create();
    }

    public function test_saving_a_draft_snapshots_the_plan_and_numbers_it_by_year(): void
    {
        $client = Client::factory()->prospect()->create();
        Proposal::factory()->for($client)->create(['number' => 'P-2026-007']);
        $extra = CatalogExtra::query()->firstOrFail();

        Livewire::actingAs($this->seller)
            ->test(Editor::class, ['client' => $client])
            ->call('selectPlan', 'web')
            ->call('addExtra', $extra->id)
            ->set('form.discount_percent', '10')
            ->call('saveDraft')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.clients.show', $client));

        $proposal = Proposal::query()->where('number', 'P-2026-008')->sole();
        $this->assertSame(ProposalStatus::Borrador, $proposal->status);
        $this->assertSame(500.0, $proposal->plan_price);
        $this->assertSame((500 + $extra->price) * 0.9, $proposal->total());
        $this->assertSame(ClientStatus::EnPropuesta, $client->fresh()?->status);

        CatalogPlan::query()->where('key', 'web')->update(['price' => 900]);
        $this->assertSame(500.0, $proposal->fresh()?->plan_price);
    }

    public function test_additional_items_are_validated(): void
    {
        $client = Client::factory()->create();

        Livewire::actingAs($this->seller)
            ->test(Editor::class, ['client' => $client])
            ->call('addItem')
            ->set('form.items.0.amount', 'abc')
            ->call('saveDraft')
            ->assertHasErrors(['form.items.0.description', 'form.items.0.amount']);

        $this->assertDatabaseCount('proposals', 0);
    }

    public function test_sending_by_email_queues_the_proposal_with_the_pdf_attached(): void
    {
        Mail::fake();
        $client = Client::factory()->create(['email' => 'rosa@example.com']);

        Livewire::actingAs($this->seller)
            ->test(Editor::class, ['client' => $client])
            ->call('send')
            ->assertRedirect(route('admin.clients.show', $client));

        $proposal = Proposal::query()->sole();
        $this->assertSame(ProposalStatus::Enviada, $proposal->status);
        $this->assertNotNull($proposal->sent_at);

        Mail::assertQueued(PropuestaEnviada::class, function (PropuestaEnviada $mail) use ($proposal): bool {
            return $mail->hasTo('rosa@example.com')
                && $mail->proposal->is($proposal)
                && $mail->attachments()[0]->as === app(ProposalDocument::class)->filename($proposal)
                && $mail->attachments()[0]->mime === 'application/pdf'
                && str_starts_with(app(ProposalDocument::class)->pdf($proposal)->output(), '%PDF');
        });
    }

    public function test_sending_without_email_returns_a_whatsapp_link(): void
    {
        Mail::fake();
        $client = Client::factory()->create(['email' => null, 'phone' => '998 905 385']);

        Livewire::actingAs($this->seller)
            ->test(Editor::class, ['client' => $client])
            ->call('send')
            ->assertReturned(fn (?string $url): bool => str_starts_with((string) $url, 'https://wa.me/51998905385?text='));

        Mail::assertNothingQueued();
    }

    public function test_accepting_a_proposal_creates_its_project_once(): void
    {
        $proposal = Proposal::factory()->sent()->create(['plan_price' => 1200, 'discount_percent' => 0]);
        $workflow = app(ProposalWorkflow::class);

        $workflow->changeStatus($proposal, ProposalStatus::Aceptada);
        $workflow->changeStatus($proposal->fresh() ?? $proposal, ProposalStatus::Aceptada);

        $this->assertSame(1, $proposal->client->projects()->count());
        $this->assertSame(1200.0, $proposal->project()->sole()->total);
    }

    public function test_the_pdf_can_be_downloaded(): void
    {
        $proposal = Proposal::factory()->create();

        $this->actingAs($this->seller)
            ->get(route('admin.proposals.pdf', $proposal))
            ->assertOk()
            ->assertDownload(app(ProposalDocument::class)->filename($proposal));
    }

    public function test_support_cannot_open_the_editor(): void
    {
        $support = User::factory()->withRole(AdminRole::Soporte)->create();

        $this->actingAs($support)
            ->get(route('admin.proposals.editor', Client::factory()->create()))
            ->assertForbidden();
    }
}
