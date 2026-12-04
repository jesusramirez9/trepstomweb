<?php

namespace App\Models;

use App\CitaEstado;
use Database\Factories\CitaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $nombre
 * @property string $contacto
 * @property Carbon $fecha
 * @property string $hora
 * @property CitaEstado $estado
 * @property string|null $ip
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['nombre', 'contacto', 'fecha', 'hora', 'estado', 'ip'])]
class Cita extends Model
{
    /** @use HasFactory<CitaFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'estado' => CitaEstado::class,
        ];
    }

    /**
     * Citas que ocupan un horario (todas menos las canceladas).
     *
     * @param  Builder<Cita>  $query
     */
    public function scopeActivas(Builder $query): void
    {
        $query->where('estado', '!=', CitaEstado::Cancelada);
    }
}
