<?php

namespace Tests\Feature\Admin;

use App\AdminRole;
use App\ClientStatus;
use App\InquiryStatus;
use App\Livewire\Admin\Inquiries\Index;
use App\Mail\MensajeCliente;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class InquiriesTest extends TestCase
{
    use RefreshDatabase;

    private User $seller;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seller = User::factory()->withRole(AdminRole::Ventas)->create();
    }

    public function test_opening_a_new_inquiry_marks_it_as_read(): void
    {
        $inquiry = Inquiry::factory()->create(['status' => InquiryStatus::Nueva]);

        Livewire::actingAs($this->seller)
            ->test(Index::class)
            ->assertSee($inquiry->name)
            ->call('select', $inquiry->id)
            ->assertSet('selectedId', $inquiry->id);

        $this->assertSame(InquiryStatus::Leida, $inquiry->fresh()?->status);
    }

    public function test_replying_by_email_sends_the_message_and_records_it(): void
    {
        Mail::fake();
        $inquiry = Inquiry::factory()->create(['email' => 'ana@example.com', 'status' => InquiryStatus::Leida]);

        Livewire::actingAs($this->seller)
            ->test(Index::class)
            ->call('select', $inquiry->id)
            ->call('openReply')
            ->set('replyText', 'Hola Ana, te escribimos por tu consulta.')
            ->call('sendReply')
            ->assertHasNoErrors()
            ->assertSet('replyOpen', false);

        $this->assertSame(InquiryStatus::Respondida, $inquiry->fresh()?->status);
        $this->assertSame('Hola Ana, te escribimos por tu consulta.', $inquiry->replies()->sole()->body);
        Mail::assertQueued(MensajeCliente::class, fn (MensajeCliente $mail): bool => $mail->hasTo('ana@example.com'));
    }

    public function test_an_empty_reply_is_rejected(): void
    {
        $inquiry = Inquiry::factory()->create();

        Livewire::actingAs($this->seller)
            ->test(Index::class)
            ->call('select', $inquiry->id)
            ->call('sendReply')
            ->assertHasErrors(['replyText' => 'required']);
    }

    public function test_an_inquiry_can_be_converted_into_a_prospect_once(): void
    {
        $inquiry = Inquiry::factory()->create(['name' => 'Carlos Vega', 'business_name' => 'Iron Box']);

        $component = Livewire::actingAs($this->seller)->test(Index::class)->call('select', $inquiry->id);
        $component->call('convert');
        $component->call('convert');

        $client = $inquiry->fresh()?->client;
        $this->assertNotNull($client);
        $this->assertSame('Iron Box', $client->business_name);
        $this->assertSame(ClientStatus::Prospecto, $client->status);
        $this->assertDatabaseCount('clients', 1);
    }

    public function test_archiving_moves_it_out_of_the_main_inbox_and_restoring_brings_it_back(): void
    {
        $inquiry = Inquiry::factory()->create(['status' => InquiryStatus::Leida]);

        $component = Livewire::actingAs($this->seller)->test(Index::class)->call('select', $inquiry->id)->call('toggleArchive');
        $this->assertSame(InquiryStatus::Archivada, $inquiry->fresh()?->status);

        $component->call('setTab', 'archivadas')->call('select', $inquiry->id)->call('toggleArchive');
        $this->assertSame(InquiryStatus::Leida, $inquiry->fresh()?->status);
    }

    public function test_users_without_client_access_cannot_open_the_inbox(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.inquiries.index'))->assertForbidden();
    }
}
