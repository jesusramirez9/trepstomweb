<?php

namespace App\Models;

use App\PaymentMethod;
use Carbon\CarbonImmutable;
use Database\Factories\ProjectPaymentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $project_id
 * @property string $concept
 * @property float $amount
 * @property CarbonImmutable $paid_at
 * @property PaymentMethod $method
 * @property string|null $voucher_path
 * @property string|null $voucher_name
 * @property CarbonImmutable|null $verified_at
 * @property int|null $verified_by
 * @property bool $uploaded_by_client
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable(['project_id', 'concept', 'amount', 'paid_at', 'method', 'voucher_path', 'voucher_name', 'verified_at', 'verified_by', 'uploaded_by_client'])]
class ProjectPayment extends Model
{
    /** @use HasFactory<ProjectPaymentFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'float',
            'paid_at' => 'date',
            'method' => PaymentMethod::class,
            'verified_at' => 'datetime',
            'uploaded_by_client' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function isVerified(): bool
    {
        return $this->verified_at !== null;
    }
}
