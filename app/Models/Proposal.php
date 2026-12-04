<?php

namespace App\Models;

use App\ProposalStatus;
use App\Services\ProposalCalculator;
use Carbon\CarbonImmutable;
use Database\Factories\ProposalFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property int $client_id
 * @property string $number
 * @property string $plan_key
 * @property string $plan_name
 * @property float $plan_price
 * @property list<string> $plan_items
 * @property float $discount_percent
 * @property int $validity_days
 * @property bool $include_hosting
 * @property float|null $hosting_amount
 * @property string|null $notes
 * @property ProposalStatus $status
 * @property CarbonImmutable|null $sent_at
 * @property CarbonImmutable|null $accepted_at
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable(['client_id', 'number', 'plan_key', 'plan_name', 'plan_price', 'plan_items', 'discount_percent', 'validity_days', 'include_hosting', 'hosting_amount', 'notes', 'status', 'sent_at', 'accepted_at'])]
class Proposal extends Model
{
    /** @use HasFactory<ProposalFactory> */
    use HasFactory;

    /**
     * Días sin respuesta a partir de los cuales se sugiere un recordatorio.
     */
    public const int FOLLOWUP_AFTER_DAYS = 5;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'plan_price' => 'float',
            'plan_items' => 'array',
            'discount_percent' => 'float',
            'validity_days' => 'integer',
            'include_hosting' => 'boolean',
            'hosting_amount' => 'float',
            'status' => ProposalStatus::class,
            'sent_at' => 'datetime',
            'accepted_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Client, $this>
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * @return HasMany<ProposalItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(ProposalItem::class)->orderBy('sort');
    }

    /**
     * @return HasMany<ProposalFollowup, $this>
     */
    public function followups(): HasMany
    {
        return $this->hasMany(ProposalFollowup::class)->latest('sent_at');
    }

    /**
     * @return HasOne<Project, $this>
     */
    public function project(): HasOne
    {
        return $this->hasOne(Project::class);
    }

    /**
     * @return array{subtotal: float, discount: float, total: float}
     */
    public function totals(): array
    {
        return ProposalCalculator::totals($this->plan_price, $this->items->pluck('amount'), $this->discount_percent);
    }

    public function subtotal(): float
    {
        return $this->totals()['subtotal'];
    }

    public function discountAmount(): float
    {
        return $this->totals()['discount'];
    }

    public function total(): float
    {
        return $this->totals()['total'];
    }

    /**
     * Último contacto con el cliente: el envío o el último recordatorio.
     */
    public function lastContactAt(): ?CarbonImmutable
    {
        $lastFollowup = $this->followups->first()?->sent_at;

        if ($lastFollowup === null || ($this->sent_at !== null && $this->sent_at->greaterThan($lastFollowup))) {
            return $this->sent_at;
        }

        return $lastFollowup;
    }

    /**
     * Días desde el último contacto de una propuesta enviada; null si no aplica.
     */
    public function daysWithoutResponse(): ?int
    {
        $lastContactAt = $this->lastContactAt();

        if ($this->status !== ProposalStatus::Enviada || $lastContactAt === null) {
            return null;
        }

        return (int) $lastContactAt->copy()->startOfDay()->diffInDays(today());
    }

    public function needsFollowup(): bool
    {
        return ($this->daysWithoutResponse() ?? 0) >= self::FOLLOWUP_AFTER_DAYS;
    }
}
