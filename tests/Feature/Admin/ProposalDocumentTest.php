<?php

namespace Tests\Feature\Admin;

use App\AdminRole;
use App\Livewire\Admin\Catalog;
use App\Models\Client;
use App\Models\Proposal;
use App\Models\ProposalItem;
use App\Models\Setting;
use App\Models\User;
use App\ProposalIgvNote;
use App\Services\ProposalDocument;
use Barryvdh\DomPDF\Facade\Pdf;
use Database\Seeders\CatalogSeeder;
use DOMElement;
use Dompdf\Frame;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Tests\TestCase;

class ProposalDocumentTest extends TestCase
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

    public function test_the_document_with_the_cover_letter_has_five_pages_with_the_footer_on_each(): void
    {
        $proposal = $this->sampleProposal();

        $this->assertSame([1, 2, 3, 4, 5], $this->pagesWithFooter($proposal));
        $this->assertSame(5, app(ProposalDocument::class)->pdf($proposal)->getDomPDF()->getCanvas()->get_page_count());
    }

    public function test_the_document_without_the_cover_letter_has_four_pages(): void
    {
        Setting::write(Setting::PROPOSAL_SHOW_LETTER, '0');
        $proposal = $this->sampleProposal();

        $this->assertSame([1, 2, 3, 4], $this->pagesWithFooter($proposal));

        $this->actingAs($this->seller)
            ->get(route('admin.proposals.preview', $proposal))
            ->assertOk()
            ->assertDontSee('Atentamente,')
            ->assertSee('04 / 04');
    }

    public function test_totals_use_the_stored_plan_price_and_the_discount(): void
    {
        $proposal = $this->sampleProposal(['plan_price' => 1000, 'discount_percent' => 10]);

        $this->assertSame(1125.0, $proposal->total());

        $this->actingAs($this->seller)
            ->get(route('admin.proposals.preview', $proposal))
            ->assertOk()
            ->assertSeeInOrder(['Sistema de gestión', 'S/ 1,000', 'Catálogo de tortas con fotos', 'S/ 250'])
            ->assertSeeInOrder(['Subtotal', 'S/ 1,250', 'Descuento 10%', 'S/ 125', 'Total inversión', 'S/ 1,125'])
            ->assertSeeInOrder(['Primer pago · 50%', 'S/ 563', 'Segundo pago · 50%', 'S/ 562']);
    }

    public function test_additional_items_and_hosting_sections_are_hidden_when_they_do_not_apply(): void
    {
        $proposal = Proposal::factory()->sent()->create(['include_hosting' => false]);

        $this->actingAs($this->seller)
            ->get(route('admin.proposals.preview', $proposal))
            ->assertOk()
            ->assertDontSee('Adicionales')
            ->assertDontSee('Renovación anual')
            ->assertSee('Medios de pago');
    }

    public function test_hosting_without_an_amount_is_shown_as_to_be_defined(): void
    {
        $proposal = $this->sampleProposal(['hosting_amount' => null]);

        $this->actingAs($this->seller)
            ->get(route('admin.proposals.preview', $proposal))
            ->assertSeeInOrder(['Administración de dominio y hosting', 'Por definir']);
    }

    public function test_the_catalog_settings_change_the_document(): void
    {
        $proposal = $this->sampleProposal();

        Livewire::actingAs($this->seller)
            ->test(Catalog::class)
            ->set('document.igvNote', ProposalIgvNote::NoIncluye->value)
            ->set('document.signerName', 'Ana Torres')
            ->set('document.bankText', "BCP soles 191-1234567-0-01\nCCI 002-191-001234567001-55")
            ->assertHasNoErrors();

        $this->actingAs($this->seller)
            ->get(route('admin.proposals.preview', $proposal))
            ->assertSee('Precios no incluyen IGV')
            ->assertSee('Ana Torres')
            ->assertSee("BCP soles 191-1234567-0-01\nCCI 002-191-001234567001-55", false);
    }

    public function test_the_pdf_downloads_with_the_number_and_business_in_its_name(): void
    {
        $proposal = $this->sampleProposal();

        $this->actingAs($this->seller)
            ->get(route('admin.proposals.pdf', $proposal))
            ->assertOk()
            ->assertDownload('Propuesta-P-2026-011-dulce-rosa-reposteria.pdf');
    }

    public function test_support_cannot_open_the_document(): void
    {
        $support = User::factory()->withRole(AdminRole::Soporte)->create();

        $this->actingAs($support)
            ->get(route('admin.proposals.preview', $this->sampleProposal()))
            ->assertForbidden();
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function sampleProposal(array $attributes = []): Proposal
    {
        $client = Client::factory()->create(['business_name' => 'Dulce Rosa Repostería', 'contact_name' => 'Rosa Huamán']);
        $proposal = Proposal::factory()->sent()->for($client)->create(['number' => 'P-2026-011', ...$attributes]);
        ProposalItem::factory()->for($proposal)->create(['description' => 'Catálogo de tortas con fotos', 'amount' => 250, 'sort' => 0]);

        return $proposal;
    }

    /**
     * Páginas del PDF en las que dompdf dibujó el pie fijo.
     *
     * @return list<int>
     */
    private function pagesWithFooter(Proposal $proposal): array
    {
        $pages = [];

        $pdf = Pdf::loadHTML(app(ProposalDocument::class)->render($proposal))
            ->setPaper('a4')
            ->setOption('font_height_ratio', ProposalDocument::FONT_HEIGHT_RATIO);

        $pdf->getDomPDF()->setCallbacks([[
            'event' => 'end_frame',
            'f' => function (Frame $frame, $canvas) use (&$pages): void {
                $node = $frame->get_node();

                if ($node instanceof DOMElement && $node->getAttribute('class') === 'doc-footer') {
                    $pages[] = $canvas->get_page_number();
                }
            },
        ]]);

        $pdf->render();

        return array_values(array_unique($pages));
    }
}
