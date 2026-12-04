<?php

namespace Tests\Feature\Admin;

use App\Models\Project;
use App\Models\ProjectPayment;
use App\Models\Proposal;
use App\Models\ProposalFollowup;
use App\Models\ProposalItem;
use App\Models\Service;
use App\ProposalStatus;
use App\ServiceStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DomainModelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::create(2026, 12, 4, 9, 0, 0, 'America/Lima'));
    }

    public function test_proposal_total_applies_the_discount_to_the_plan_snapshot_and_items(): void
    {
        $proposal = Proposal::factory()->create(['plan_price' => 1200, 'discount_percent' => 10]);
        ProposalItem::factory()->for($proposal)->create(['amount' => 250]);

        $proposal->load('items');

        $this->assertSame(1450.0, $proposal->subtotal());
        $this->assertSame(145.0, $proposal->discountAmount());
        $this->assertSame(1305.0, $proposal->total());
    }

    public function test_a_sent_proposal_needs_followup_after_five_days_since_the_last_contact(): void
    {
        $proposal = Proposal::factory()->create(['status' => ProposalStatus::Enviada, 'sent_at' => now()->subDays(6)]);

        $this->assertSame(6, $proposal->daysWithoutResponse());
        $this->assertTrue($proposal->needsFollowup());

        ProposalFollowup::factory()->for($proposal)->create(['sent_at' => now()->subDays(2)]);

        $proposal->load('followups');
        $this->assertSame(2, $proposal->daysWithoutResponse());
        $this->assertFalse($proposal->needsFollowup());
    }

    public function test_project_balance_only_counts_verified_payments(): void
    {
        $project = Project::factory()->create(['total' => 1000]);
        ProjectPayment::factory()->for($project)->verified()->create(['amount' => 600]);
        ProjectPayment::factory()->for($project)->create(['amount' => 400]);

        $project->load('payments');

        $this->assertSame(600.0, $project->paidAmount());
        $this->assertSame(400.0, $project->pendingVerificationAmount());
        $this->assertSame(400.0, $project->balance());
        $this->assertSame(60, $project->paidPercent());
        $this->assertFalse($project->isPaid());
    }

    public function test_service_status_depends_on_days_left(): void
    {
        $this->assertSame(ServiceStatus::Vencido, Service::factory()->make(['expires_on' => today()->subDay()])->status());
        $this->assertSame(ServiceStatus::PorVencer, Service::factory()->make(['expires_on' => today()->addDays(30)])->status());
        $this->assertSame(ServiceStatus::Vigente, Service::factory()->make(['expires_on' => today()->addDays(31)])->status());
    }
}
