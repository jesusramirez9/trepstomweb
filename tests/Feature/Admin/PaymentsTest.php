<?php

namespace Tests\Feature\Admin;

use App\AdminRole;
use App\Livewire\Admin\PaymentModal;
use App\Livewire\Admin\Projects\Show as ProjectShow;
use App\Livewire\Admin\Services\Show as ServiceShow;
use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServicePayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PaymentsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::create(2026, 12, 4, 9, 0, 0, 'America/Lima'));
        Storage::fake('local');
        $this->admin = User::factory()->withRole(AdminRole::Administrador)->create();
    }

    public function test_a_project_payment_is_stored_with_its_voucher_pending_verification(): void
    {
        $project = Project::factory()->create(['total' => 1200]);

        Livewire::actingAs($this->admin)
            ->test(PaymentModal::class)
            ->call('openPayment', 'project', $project->id)
            ->assertSet('amount', '1200')
            ->set('concept', 'Adelanto 50%')
            ->set('amount', '600')
            ->set('voucher', UploadedFile::fake()->create('yape.jpg', 120, 'image/jpeg'))
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('open', false);

        $payment = $project->payments()->sole();
        $this->assertNull($payment->verified_at);
        $this->assertSame('yape.jpg', $payment->voucher_name);
        Storage::disk('local')->assertExists((string) $payment->voucher_path);
        $this->assertSame(0.0, $project->fresh()?->paidAmount());
    }

    public function test_a_payment_needs_a_voucher(): void
    {
        $project = Project::factory()->create();

        Livewire::actingAs($this->admin)
            ->test(PaymentModal::class)
            ->call('openPayment', 'project', $project->id)
            ->set('concept', 'Saldo')
            ->call('save')
            ->assertHasErrors(['voucher' => 'required']);

        $this->assertSame(0, $project->payments()->count());
    }

    public function test_verifying_a_project_payment_counts_it_as_collected(): void
    {
        $project = Project::factory()->create(['total' => 1200]);
        $payment = $project->payments()->create(['concept' => 'Adelanto', 'amount' => 600, 'paid_at' => today(), 'method' => 'yape']);

        Livewire::actingAs($this->admin)->test(ProjectShow::class, ['project' => $project])->call('verify', $payment->id);

        $this->assertNotNull($payment->fresh()?->verified_at);
        $this->assertSame(600.0, $project->fresh()?->balance());
    }

    public function test_verifying_a_renewal_moves_the_expiry_one_year(): void
    {
        $service = Service::factory()->create(['expires_on' => '2026-12-20']);
        $payment = ServicePayment::factory()->for($service)->create(['period_start' => '2026-12-20', 'period_end' => '2027-12-20']);

        Livewire::actingAs($this->admin)->test(ServiceShow::class, ['service' => $service])->call('verify', $payment->id);
        Livewire::actingAs($this->admin)->test(ServiceShow::class, ['service' => $service])->call('verify', $payment->id);

        $this->assertSame('2027-12-20', $service->fresh()?->expires_on->toDateString());
    }

    public function test_sales_cannot_verify_payments(): void
    {
        $seller = User::factory()->withRole(AdminRole::Ventas)->create();
        $service = Service::factory()->create();
        $payment = ServicePayment::factory()->for($service)->create();

        Livewire::actingAs($seller)->test(ServiceShow::class, ['service' => $service])->call('verify', $payment->id)->assertForbidden();

        $this->assertNull($payment->fresh()?->verified_at);
    }

    public function test_revealing_passwords_is_audited_and_hidden_by_default(): void
    {
        $service = Service::factory()->withAccess()->create(['cpanel_password' => 'Secreta#2026']);

        $component = Livewire::actingAs($this->admin)->test(ServiceShow::class, ['service' => $service])
            ->assertSet('access.cpanel_password', '')
            ->assertDontSee('Secreta#2026');

        $component->call('togglePasswords')->assertSet('access.cpanel_password', 'Secreta#2026');

        $this->assertTrue(ActivityLog::query()->where('action', 'contrasenas.ver')->where('user_id', $this->admin->id)->exists());
    }

    public function test_roles_without_password_permission_cannot_reveal_them(): void
    {
        $seller = User::factory()->withRole(AdminRole::Ventas)->create();
        $service = Service::factory()->withAccess()->create();

        Livewire::actingAs($seller)->test(ServiceShow::class, ['service' => $service])
            ->assertSee('Tu rol no tiene permiso para ver ni enviar contraseñas.')
            ->call('togglePasswords')
            ->assertForbidden();
    }

    public function test_vouchers_are_served_only_to_authorized_users(): void
    {
        Storage::disk('local')->put('vouchers/test.pdf', '%PDF-1.4');
        $payment = ServicePayment::factory()->create(['voucher_path' => 'vouchers/test.pdf', 'voucher_name' => 'test.pdf']);

        $this->actingAs($this->admin)->get(route('files.service-voucher', $payment))->assertOk();
        $this->actingAs(User::factory()->create())->get(route('files.service-voucher', $payment))->assertForbidden();
    }
}
