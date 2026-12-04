<?php

namespace App\Models;

use App\PaymentMethod;
use Carbon\CarbonImmutable;
use Database\Factories\ServicePaymentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $service_id
 * @property CarbonImmutable $period_start
 * @property CarbonImmutable $period_end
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
#[Fillable(['service_id', 'period_start', 'period_end', 'amount', 'paid_at', 'method', 'voucher_path', 'voucher_name', 'verified_at', 'verified_by', 'uploaded_by_client'])]
class ServicePayment extends Model
{
    /** @use HasFactory<ServicePaymentFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'amount' => 'float',
            'paid_at' => 'date',
            'method' => PaymentMethod::class,
            'verified_at' => 'datetime',
            'uploaded_by_client' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Service, $this>
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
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
