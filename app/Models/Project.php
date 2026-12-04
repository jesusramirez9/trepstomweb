<?php

namespace App\Models;

use App\ProjectStatus;
use Carbon\CarbonImmutable;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $client_id
 * @property int|null $proposal_id
 * @property string $name
 * @property float $total
 * @property ProjectStatus $status
 * @property CarbonImmutable $started_at
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable(['client_id', 'proposal_id', 'name', 'total', 'status', 'started_at'])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total' => 'float',
            'status' => ProjectStatus::class,
            'started_at' => 'date',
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
     * @return BelongsTo<Proposal, $this>
     */
    public function proposal(): BelongsTo
    {
        return $this->belongsTo(Proposal::class);
    }

    /**
     * @return HasMany<ProjectPayment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(ProjectPayment::class)->latest('paid_at');
    }

    /**
     * Monto cobrado: solo cuentan los pagos verificados.
     */
    public function paidAmount(): float
    {
        return (float) $this->payments->whereNotNull('verified_at')->sum('amount');
    }

    public function pendingVerificationAmount(): float
    {
        return (float) $this->payments->whereNull('verified_at')->sum('amount');
    }

    public function balance(): float
    {
        return max(0, $this->total - $this->paidAmount());
    }

    /**
     * "Pagado" no es un estado guardado: se calcula cuando el saldo llega a 0.
     */
    public function isPaid(): bool
    {
        return $this->balance() <= 0;
    }

    public function paidPercent(): int
    {
        return $this->total > 0 ? (int) min(100, round($this->paidAmount() / $this->total * 100)) : 0;
    }
}
