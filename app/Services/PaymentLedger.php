<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectPayment;
use App\Models\Service;
use App\Models\ServicePayment;
use App\Models\User;
use App\PaymentMethod;
use Carbon\CarbonImmutable;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

/**
 * Cobros de proyectos y pagos de renovación. Todo pago entra "por verificar"
 * con su voucher en el disco privado; verificar un pago de renovación extiende el vencimiento un año.
 */
class PaymentLedger
{
    public const string DISK = 'local';

    public function __construct(private ActivityRecorder $activity) {}

    /**
     * @param  array{concept: string, amount: float, paid_at: string, method: PaymentMethod}  $data
     */
    public function recordProjectPayment(Project $project, array $data, UploadedFile $voucher, bool $byClient): ProjectPayment
    {
        $payment = $project->payments()->create([
            ...$data,
            'voucher_path' => $voucher->store('vouchers/proyectos/'.$project->id, self::DISK),
            'voucher_name' => $voucher->getClientOriginalName(),
            'uploaded_by_client' => $byClient,
        ]);

        $this->activity->client($project->client_id, 'pago', ($byClient ? 'El cliente subió un voucher de ' : 'Cobro registrado de ').Formato::money($payment->amount).' · '.$project->name);

        return $payment;
    }

    /**
     * @param  array{amount: float, paid_at: string, method: PaymentMethod}  $data
     */
    public function recordServicePayment(Service $service, array $data, UploadedFile $voucher, bool $byClient): ServicePayment
    {
        [$start, $end] = $this->nextPeriod($service);

        $payment = $service->payments()->create([
            ...$data,
            'period_start' => $start,
            'period_end' => $end,
            'voucher_path' => $voucher->store('vouchers/servicios/'.$service->id, self::DISK),
            'voucher_name' => $voucher->getClientOriginalName(),
            'uploaded_by_client' => $byClient,
        ]);

        $this->activity->client($service->client_id, 'pago', ($byClient ? 'El cliente subió el voucher de renovación de ' : 'Pago de renovación registrado · ').$service->domain);

        return $payment;
    }

    public function verifyProjectPayment(ProjectPayment $payment, User $verifier): void
    {
        if ($payment->verified_at !== null) {
            return;
        }

        $payment->update(['verified_at' => now(), 'verified_by' => $verifier->id]);
        $this->activity->client($payment->project->client_id, 'pago', 'Cobro verificado de '.Formato::money($payment->amount).' · '.$payment->project->name);
    }

    /**
     * Verifica el pago y mueve el vencimiento al fin del periodo pagado (nunca hacia atrás).
     */
    public function verifyServicePayment(ServicePayment $payment, User $verifier): CarbonImmutable
    {
        return DB::transaction(function () use ($payment, $verifier): CarbonImmutable {
            $service = $payment->service()->lockForUpdate()->firstOrFail();

            if ($payment->verified_at === null) {
                $payment->update(['verified_at' => now(), 'verified_by' => $verifier->id]);

                if ($payment->period_end->greaterThan($service->expires_on)) {
                    $service->update(['expires_on' => $payment->period_end]);
                }

                $this->activity->client($service->client_id, 'pago', 'Renovación de '.$service->domain.' verificada · vence el '.Formato::date($service->expires_on));
            }

            return $service->expires_on;
        });
    }

    /**
     * El periodo que cubre un pago nuevo: desde el vencimiento actual, un año.
     *
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    public function nextPeriod(Service $service): array
    {
        return [$service->expires_on, $service->expires_on->addYear()];
    }
}
