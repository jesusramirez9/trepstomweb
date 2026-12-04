<?php

namespace App\Models;

use App\ServiceStatus;
use App\ServiceType;
use Carbon\CarbonImmutable;
use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Dominio y/o hosting de un cliente.
 *
 * @property int $id
 * @property int $client_id
 * @property string $domain
 * @property ServiceType $type
 * @property CarbonImmutable $expires_on
 * @property float $annual_amount
 * @property string|null $cpanel_url
 * @property string|null $cpanel_user
 * @property string|null $cpanel_password
 * @property string|null $webmail_url
 * @property string|null $mail_user
 * @property string|null $mail_password
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable(['client_id', 'domain', 'type', 'expires_on', 'annual_amount', 'cpanel_url', 'cpanel_user', 'cpanel_password', 'webmail_url', 'mail_user', 'mail_password'])]
#[Hidden(['cpanel_password', 'mail_password'])]
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => ServiceType::class,
            'expires_on' => 'date',
            'annual_amount' => 'float',
            'cpanel_password' => 'encrypted',
            'mail_password' => 'encrypted',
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
     * @return HasMany<ServicePayment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(ServicePayment::class)->latest('period_start');
    }

    /**
     * @return HasMany<ServiceAlert, $this>
     */
    public function alerts(): HasMany
    {
        return $this->hasMany(ServiceAlert::class)->latest('sent_at');
    }

    /**
     * @return HasMany<ServiceAccessDelivery, $this>
     */
    public function accessDeliveries(): HasMany
    {
        return $this->hasMany(ServiceAccessDelivery::class)->latest('sent_at');
    }

    public function daysLeft(): int
    {
        return (int) today()->diffInDays($this->expires_on, false);
    }

    public function status(): ServiceStatus
    {
        return ServiceStatus::fromDaysLeft($this->daysLeft());
    }

    /**
     * "En 18 días", "Vence hoy" o "Venció hace 3 días".
     */
    public function daysLeftText(): string
    {
        $days = $this->daysLeft();

        return match (true) {
            $days < 0 => 'Venció hace '.abs($days).' '.($days === -1 ? 'día' : 'días'),
            $days === 0 => 'Vence hoy',
            default => 'En '.$days.' '.($days === 1 ? 'día' : 'días'),
        };
    }

    public function hasAccessData(): bool
    {
        return filled($this->cpanel_url) || filled($this->cpanel_user) || filled($this->webmail_url) || filled($this->mail_user);
    }
}
