<?php

namespace App\Models;

use App\ClientStatus;
use App\Rubro;
use Carbon\CarbonImmutable;
use Database\Factories\ClientFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $contact_name
 * @property string $business_name
 * @property Rubro $rubro
 * @property string|null $email
 * @property string|null $phone
 * @property ClientStatus $status
 * @property string|null $notes
 * @property CarbonImmutable|null $portal_invited_at
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable(['contact_name', 'business_name', 'rubro', 'email', 'phone', 'status', 'notes', 'portal_invited_at'])]
class Client extends Model
{
    /** @use HasFactory<ClientFactory> */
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
            'status' => ClientStatus::class,
            'portal_invited_at' => 'datetime',
        ];
    }

    /**
     * @return HasMany<Proposal, $this>
     */
    public function proposals(): HasMany
    {
        return $this->hasMany(Proposal::class);
    }

    /**
     * @return HasMany<Project, $this>
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /**
     * @return HasMany<Service, $this>
     */
    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    /**
     * @return HasMany<Inquiry, $this>
     */
    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    /**
     * @return HasMany<ClientActivity, $this>
     */
    public function activities(): HasMany
    {
        return $this->hasMany(ClientActivity::class);
    }

    /**
     * @return HasOne<ClientUser, $this>
     */
    public function portalUser(): HasOne
    {
        return $this->hasOne(ClientUser::class);
    }

    public function firstName(): string
    {
        return Str::before(trim($this->contact_name).' ', ' ');
    }
}
