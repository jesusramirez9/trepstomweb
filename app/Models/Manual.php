<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\ManualFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Manual de uso guardado en el disco privado.
 *
 * @property int $id
 * @property string $name
 * @property string $file_path
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable(['name', 'file_path'])]
class Manual extends Model
{
    /** @use HasFactory<ManualFactory> */
    use HasFactory;
}
