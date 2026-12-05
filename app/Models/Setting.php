<?php

namespace App\Models;

use App\ProposalIgvNote;
use Carbon\CarbonImmutable;
use Database\Factories\SettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Ajustes clave/valor del panel.
 *
 * @property int $id
 * @property string $key
 * @property string|null $value
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable(['key', 'value'])]
class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory;

    public const string HOSTING_DEFAULT_PRICE = 'hosting_default_price';

    public static function read(string $key, ?string $default = null): ?string
    {
        $value = static::query()->where('key', $key)->value('value');

        return is_string($value) ? $value : $default;
    }

    public static function write(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public const string PROPOSAL_SHOW_LETTER = 'proposal_show_letter';

    public const string PROPOSAL_IGV_NOTE = 'proposal_igv_note';

    public const string PROPOSAL_SIGNER_NAME = 'proposal_signer_name';

    public const string PROPOSAL_SIGNER_ROLE = 'proposal_signer_role';

    public const string PROPOSAL_YAPE_TEXT = 'proposal_yape_text';

    public const string PROPOSAL_BANK_TEXT = 'proposal_bank_text';

    public static function hostingDefaultPrice(): float
    {
        return (float) static::read(self::HOSTING_DEFAULT_PRICE, '300');
    }

    /**
     * Ajustes del documento de propuesta (PDF), con los valores por defecto del diseño.
     *
     * @return array{showLetter: bool, igvNote: ProposalIgvNote, signerName: string, signerRole: string, yapeText: string, bankText: string}
     */
    public static function proposalDocument(): array
    {
        $values = static::query()
            ->whereIn('key', [self::PROPOSAL_SHOW_LETTER, self::PROPOSAL_IGV_NOTE, self::PROPOSAL_SIGNER_NAME, self::PROPOSAL_SIGNER_ROLE, self::PROPOSAL_YAPE_TEXT, self::PROPOSAL_BANK_TEXT])
            ->pluck('value', 'key');

        $text = fn (string $key, string $default): string => filled($values[$key] ?? null) ? (string) $values[$key] : $default;

        return [
            'showLetter' => ($values[self::PROPOSAL_SHOW_LETTER] ?? '1') !== '0',
            'igvNote' => ProposalIgvNote::tryFrom((string) ($values[self::PROPOSAL_IGV_NOTE] ?? '')) ?? ProposalIgvNote::SinNota,
            'signerName' => $text(self::PROPOSAL_SIGNER_NAME, 'Equipo Trepstom'),
            'signerRole' => $text(self::PROPOSAL_SIGNER_ROLE, 'Asesoría comercial'),
            'yapeText' => $text(self::PROPOSAL_YAPE_TEXT, 'Número: por completar · Titular: Trepstom'),
            'bankText' => $text(self::PROPOSAL_BANK_TEXT, "Banco y cuenta en soles: por completar\nCCI: por completar"),
        ];
    }
}
