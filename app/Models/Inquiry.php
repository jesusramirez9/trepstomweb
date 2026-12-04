<?php

namespace App\Models;

use App\InquirySource;
use App\InquiryStatus;
use App\Rubro;
use Carbon\CarbonImmutable;
use Database\Factories\InquiryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Consulta recibida desde la landing.
 *
 * @property int $id
 * @property string $name
 * @property string|null $business_name
 * @property string|null $email
 * @property string|null $phone
 * @property Rubro|null $rubro
 * @property InquirySource $source
 * @property string|null $message
 * @property array<string, mixed>|null $meta
 * @property InquiryStatus $status
 * @property int|null $client_id
 * @property CarbonImmutable $received_at
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable(['name', 'business_name', 'email', 'phone', 'rubro', 'source', 'message', 'meta', 'status', 'client_id', 'received_at'])]
class Inquiry extends Model
{
    /** @use HasFactory<InquiryFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rubro' => Rubro::class,
            'source' => InquirySource::class,
            'status' => InquiryStatus::class,
            'meta' => 'array',
            'received_at' => 'datetime',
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
     * @return HasMany<InquiryReply, $this>
     */
    public function replies(): HasMany
    {
        return $this->hasMany(InquiryReply::class);
    }
}
