<?php

namespace App\Services;

use App\Models\CatalogPlan;
use App\Models\Client;
use App\Models\Proposal;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPdf;
use Carbon\CarbonInterface;
use Illuminate\Support\Str;

/**
 * Documento formal de la propuesta (PDF A4 de 4 o 5 páginas) y los datos que comparten
 * la vista previa en vivo del editor, el PDF, el correo y el portal.
 *
 * @phpstan-type ProposalDocumentData array{
 *     number: string,
 *     issued: string,
 *     issuedFull: string,
 *     validUntil: string,
 *     validUntilFull: string,
 *     clientBusiness: string,
 *     clientName: string,
 *     planName: string,
 *     planDescription: string,
 *     planItems: list<string>,
 *     planPrice: string,
 *     lines: list<array{description: string, amount: string}>,
 *     subtotal: string,
 *     discountPercent: float,
 *     discountLabel: string,
 *     hasDiscount: bool,
 *     discount: string,
 *     total: string,
 *     firstPayment: string,
 *     secondPayment: string,
 *     includeHosting: bool,
 *     hosting: string,
 *     notes: string
 * }
 */
class ProposalDocument
{
    /**
     * dompdf multiplica el line-height por la altura de la fuente (ascendente − descendente)
     * y por este factor. DM Sans y Outfit miden ~1.3 em, así que 0.77 deja la línea en ~1 em
     * y el line-height del CSS se ve igual que en el navegador.
     */
    public const float FONT_HEIGHT_RATIO = 0.77;

    /**
     * @param  list<string>  $planItems
     * @param  list<array{description: string, amount: string|float|int|null}>  $items
     * @return ProposalDocumentData
     */
    public static function make(
        Client $client,
        string $number,
        CarbonInterface $issuedAt,
        int $validityDays,
        string $planName,
        array $planItems,
        float $planPrice,
        array $items,
        float $discountPercent,
        bool $includeHosting,
        ?float $hostingAmount,
        ?string $notes,
        ?string $planDescription = null,
    ): array {
        $lines = array_values(array_filter($items, fn (array $item): bool => trim($item['description']) !== '' || ProposalCalculator::number($item['amount']) > 0));
        $totals = ProposalCalculator::totals($planPrice, array_column($lines, 'amount'), $discountPercent);
        $validUntil = $issuedAt->copy()->addDays(max(0, $validityDays));
        $discountPercent = min(100, max(0, $discountPercent));

        $total = round($totals['total']);
        $firstPayment = round($total / 2);

        return [
            'number' => $number,
            'issued' => Formato::date($issuedAt),
            'issuedFull' => Formato::fullDate($issuedAt),
            'validUntil' => Formato::date($validUntil),
            'validUntilFull' => Formato::fullDate($validUntil),
            'clientBusiness' => $client->business_name,
            'clientName' => $client->contact_name,
            'planName' => $planName,
            'planDescription' => trim((string) $planDescription),
            'planItems' => $planItems,
            'planPrice' => Formato::money($planPrice),
            'lines' => array_map(fn (array $line): array => [
                'description' => trim($line['description']) !== '' ? trim($line['description']) : 'Ítem adicional',
                'amount' => Formato::money(ProposalCalculator::number($line['amount'])),
            ], $lines),
            'subtotal' => Formato::money($totals['subtotal']),
            'discountPercent' => $discountPercent,
            'discountLabel' => rtrim(rtrim(number_format($discountPercent, 2), '0'), '.'),
            'hasDiscount' => $totals['discount'] > 0,
            'discount' => Formato::money($totals['discount']),
            'total' => Formato::money($totals['total']),
            'firstPayment' => Formato::money($firstPayment),
            'secondPayment' => Formato::money($total - $firstPayment),
            'includeHosting' => $includeHosting,
            'hosting' => $hostingAmount !== null && $hostingAmount > 0 ? Formato::money($hostingAmount).' / año' : 'Por definir',
            'notes' => trim((string) $notes),
        ];
    }

    /**
     * @return ProposalDocumentData
     */
    public static function fromProposal(Proposal $proposal): array
    {
        $proposal->loadMissing(['client', 'items']);

        return self::make(
            client: $proposal->client,
            number: $proposal->number,
            issuedAt: $proposal->sent_at ?? $proposal->created_at ?? today(),
            validityDays: $proposal->validity_days,
            planName: $proposal->plan_name,
            planItems: $proposal->plan_items,
            planPrice: $proposal->plan_price,
            items: array_values($proposal->items->map(fn ($item): array => ['description' => $item->description, 'amount' => $item->amount])->all()),
            discountPercent: $proposal->discount_percent,
            includeHosting: $proposal->include_hosting,
            hostingAmount: $proposal->hosting_amount,
            notes: $proposal->notes,
            planDescription: CatalogPlan::query()->where('key', $proposal->plan_key)->value('description'),
        );
    }

    /**
     * HTML del documento. Para el PDF (dompdf) la cabecera y el pie son fijos y se repiten en cada hoja;
     * en pantalla cada página se dibuja como una hoja A4 con su propia cabecera y pie.
     */
    public function render(Proposal $proposal, bool $forScreen = false, ?int $totalPages = null): string
    {
        $settings = Setting::proposalDocument();
        $pages = $this->pages($settings['showLetter']);

        return view('pdf.proposal', [
            'document' => self::fromProposal($proposal),
            'settings' => $settings,
            'pages' => $pages,
            'totalPages' => $totalPages ?? count($pages),
            'forScreen' => $forScreen,
            'logo' => $forScreen ? asset('assets/trepstom-horizontal.svg') : $this->inlineLogo(),
        ])->render();
    }

    /**
     * PDF listo para descargar o adjuntar. Si algún contenido largo agrega hojas,
     * se vuelve a generar para que el pie muestre el total real de páginas.
     */
    public function pdf(Proposal $proposal): DomPdf
    {
        $pdf = $this->load($this->render($proposal));
        $pdf->render();

        $expected = count($this->pages(Setting::proposalDocument()['showLetter']));
        $actual = $pdf->getDomPDF()->getCanvas()->get_page_count();

        if ($actual !== $expected) {
            $pdf = $this->load($this->render($proposal, totalPages: $actual));
            $pdf->render();
        }

        return $pdf;
    }

    public function filename(Proposal $proposal): string
    {
        $proposal->loadMissing('client');

        return 'Propuesta-'.$proposal->number.'-'.Str::slug($proposal->client->business_name).'.pdf';
    }

    /**
     * Páginas del documento en orden; la carta de presentación es opcional.
     *
     * @return list<string>
     */
    private function pages(bool $showLetter): array
    {
        return $showLetter
            ? ['letter', 'about', 'solution', 'investment', 'conditions']
            : ['about', 'solution', 'investment', 'conditions'];
    }

    private function load(string $html): DomPdf
    {
        return Pdf::loadHTML($html)
            ->setPaper('a4')
            ->setOption('font_height_ratio', self::FONT_HEIGHT_RATIO);
    }

    /**
     * Logo vectorial embebido: dompdf dibuja el SVG sin necesitar la extensión GD.
     */
    private function inlineLogo(): string
    {
        return 'data:image/svg+xml;base64,'.base64_encode((string) file_get_contents(public_path('assets/trepstom-horizontal.svg')));
    }
}
