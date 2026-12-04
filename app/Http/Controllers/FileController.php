<?php

namespace App\Http\Controllers;

use App\AdminPermission;
use App\Models\ClientUser;
use App\Models\Manual;
use App\Models\ProjectPayment;
use App\Models\ServiceAccessDelivery;
use App\Models\ServicePayment;
use App\Models\User;
use App\Services\PaymentLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Archivos del disco privado (vouchers y manuales). Sirve al equipo y al cliente dueño del recurso.
 */
class FileController extends Controller
{
    public function projectVoucher(Request $request, ProjectPayment $payment): StreamedResponse
    {
        Gate::forUser($this->actor($request))->authorize('view', $payment->project);

        return $this->inline($payment->voucher_path, $payment->voucher_name);
    }

    public function serviceVoucher(Request $request, ServicePayment $payment): StreamedResponse
    {
        Gate::forUser($this->actor($request))->authorize('view', $payment->service);

        return $this->inline($payment->voucher_path, $payment->voucher_name);
    }

    public function manual(Request $request, Manual $manual): StreamedResponse
    {
        $actor = $this->actor($request);

        $allowed = $actor instanceof User
            ? $actor->canAccess(AdminPermission::ClientesVer)
            : ServiceAccessDelivery::query()
                ->whereHas('service', fn ($query) => $query->where('client_id', $actor->client_id))
                ->whereJsonContains('manual_ids', $manual->id)
                ->exists();

        abort_unless($allowed, 403);

        return $this->inline($manual->file_path, $manual->name);
    }

    private function inline(?string $path, ?string $name): StreamedResponse
    {
        $disk = Storage::disk(PaymentLedger::DISK);
        abort_if($path === null || ! $disk->exists($path), 404);

        return $disk->response($path, $name, ['Content-Disposition' => 'inline; filename="'.addcslashes((string) ($name ?? basename($path)), '"\\').'"']);
    }

    /**
     * En el portal manda la sesión del cliente; en el panel, la del equipo.
     */
    private function actor(Request $request): User|ClientUser
    {
        $user = auth('web')->user() ?? auth('client')->user();
        abort_unless($user instanceof User || $user instanceof ClientUser, 403);

        return $user;
    }
}
