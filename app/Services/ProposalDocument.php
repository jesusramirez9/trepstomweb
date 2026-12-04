<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Proposal;
use Carbon\CarbonInterface;

/**
 * Datos del documento de propuesta, compartidos por la vista previa en vivo, el PDF y el portal.
 *
 * @phpstan-type ProposalDocumentData array{
 *     number: string,
 *     issued: string,
 *     validUntil: string,
 *     clientBusiness: string,
 *     clientName: string,
 *     planName: string,
 *     planItems: list<string>,
 *     planPrice: string,
 *     lines: list<array{description: string, amount: string}>,
 *     subtotal: string,
 *     discountPercent: float,
 *     discount: string,
 *     total: string,
 *     includeHosting: bool,
 *     hosting: string,
 *     notes: string
 * }
 */
class ProposalDocument
{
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
    ): array {
        $lines = array_values(array_filter($items, fn (array $item): bool => trim($item['description']) !== '' || ProposalCalculator::number($item['amount']) > 0));
        $totals = ProposalCalculator::totals($planPrice, array_column($lines, 'amount'), $discountPercent);

        return [
            'number' => $number,
            'issued' => Formato::date($issuedAt),
            'validUntil' => Formato::date($issuedAt->copy()->addDays(max(0, $validityDays))),
            'clientBusiness' => $client->business_name,
            'clientName' => $client->contact_name,
            'planName' => $planName,
            'planItems' => $planItems,
            'planPrice' => Formato::money($planPrice),
            'lines' => array_map(fn (array $line): array => [
                'description' => trim($line['description']) !== '' ? trim($line['description']) : 'Ítem adicional',
                'amount' => Formato::money(ProposalCalculator::number($line['amount'])),
            ], $lines),
            'subtotal' => Formato::money($totals['subtotal']),
            'discountPercent' => min(100, max(0, $discountPercent)),
            'discount' => Formato::money($totals['discount']),
            'total' => Formato::money($totals['total']),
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
        );
    }
}
