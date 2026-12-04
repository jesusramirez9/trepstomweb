<?php

namespace App\Services;

use App\Models\Proposal;

/**
 * Número correlativo por año: P-2026-014.
 */
class ProposalNumber
{
    public function next(?int $year = null): string
    {
        $year ??= today()->year;
        $prefix = "P-{$year}-";

        $last = Proposal::query()
            ->where('number', 'like', $prefix.'%')
            ->lockForUpdate()
            ->pluck('number')
            ->map(fn (string $number): int => (int) substr($number, strlen($prefix)))
            ->max() ?? 0;

        return $prefix.str_pad((string) ($last + 1), 3, '0', STR_PAD_LEFT);
    }
}
