<?php

namespace App\Services;

use App\MessageChannel;
use App\Models\ActivityLog;
use App\Models\Client;
use App\Models\ClientActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

/**
 * Registra los eventos del historial de cada cliente y la auditoría sensible.
 */
class ActivityRecorder
{
    public function client(Client|int $client, string $type, string $description): ClientActivity
    {
        return ClientActivity::query()->create([
            'client_id' => $client instanceof Client ? $client->id : $client,
            'user_id' => Auth::guard('web')->id(),
            'type' => $type,
            'description' => $description,
            'occurred_at' => now(),
        ]);
    }

    /**
     * Auditoría: quién vio contraseñas, las envió o verificó pagos.
     */
    public function audit(string $action, ?Model $subject = null, ?string $description = null): void
    {
        ActivityLog::query()->create([
            'user_id' => Auth::guard('web')->id(),
            'action' => $action,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'description' => $description,
            'ip' => request()->ip(),
        ]);
    }

    /**
     * "por correo y whatsapp" para los textos del historial.
     *
     * @param  array<int, string>  $channels
     */
    public static function viaChannels(array $channels): string
    {
        return 'por '.mb_strtolower(MessageChannel::describe($channels));
    }
}
