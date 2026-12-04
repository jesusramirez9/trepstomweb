<?php

namespace App\Models;

use App\LeadOrigen;
use Database\Factories\LeadFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property LeadOrigen $origen
 * @property string|null $nombre
 * @property string|null $empresa
 * @property string $email
 * @property string|null $telefono
 * @property string|null $rubro
 * @property string|null $mensaje
 * @property string|null $plan
 * @property array<string, mixed>|null $meta
 * @property string|null $ip
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['origen', 'nombre', 'empresa', 'email', 'telefono', 'rubro', 'mensaje', 'plan', 'meta', 'ip'])]
class Lead extends Model
{
    /** @use HasFactory<LeadFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'origen' => LeadOrigen::class,
            'meta' => 'array',
        ];
    }
}
