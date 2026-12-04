<?php

namespace App\Services;

use App\Models\ProjectPayment;
use App\Models\ServicePayment;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Ingresos de un año: cobros de proyectos y pagos de renovación.
 * Solo suman los verificados; los pendientes se informan aparte.
 *
 * @phpstan-type RevenueEntry array{date: CarbonImmutable, kind: string, client: string, detail: string, method: string, amount: float, verified: bool}
 * @phpstan-type RevenueMonth array{month: int, label: string, projects: float, renewals: float, total: float}
 */
class RevenueReport
{
    public const string KIND_PROJECT = 'Proyecto';

    public const string KIND_RENEWAL = 'Renovación';

    /**
     * Todos los pagos del año (verificados o no), ordenados por fecha.
     *
     * @return Collection<int, RevenueEntry>
     */
    public function entries(int $year): Collection
    {
        $projects = ProjectPayment::query()
            ->with('project.client')
            ->whereYear('paid_at', $year)
            ->get()
            ->map(fn (ProjectPayment $payment): array => [
                'date' => $payment->paid_at,
                'kind' => self::KIND_PROJECT,
                'client' => $payment->project->client->business_name,
                'detail' => $payment->project->name.' · '.$payment->concept,
                'method' => $payment->method->label(),
                'amount' => $payment->amount,
                'verified' => $payment->isVerified(),
            ]);

        $renewals = ServicePayment::query()
            ->with('service.client')
            ->whereYear('paid_at', $year)
            ->get()
            ->map(fn (ServicePayment $payment): array => [
                'date' => $payment->paid_at,
                'kind' => self::KIND_RENEWAL,
                'client' => $payment->service->client->business_name,
                'detail' => $payment->service->domain,
                'method' => $payment->method->label(),
                'amount' => $payment->amount,
                'verified' => $payment->isVerified(),
            ]);

        return $projects->concat($renewals)->sortBy(fn (array $entry): string => $entry['date']->toDateString())->values();
    }

    /**
     * @param  Collection<int, RevenueEntry>  $entries
     * @return list<RevenueMonth>
     */
    public function months(Collection $entries): array
    {
        $verified = $entries->where('verified', true);
        $months = [];

        foreach (range(1, 12) as $month) {
            $inMonth = $verified->filter(fn (array $entry): bool => $entry['date']->month === $month);
            $projects = (float) $inMonth->where('kind', self::KIND_PROJECT)->sum('amount');
            $renewals = (float) $inMonth->where('kind', self::KIND_RENEWAL)->sum('amount');

            $months[] = [
                'month' => $month,
                'label' => Formato::monthShort($month),
                'projects' => $projects,
                'renewals' => $renewals,
                'total' => $projects + $renewals,
            ];
        }

        return $months;
    }

    /**
     * Años con pagos registrados, más el actual.
     *
     * @return list<int>
     */
    public function years(): array
    {
        $years = ProjectPayment::query()->pluck('paid_at')
            ->concat(ServicePayment::query()->pluck('paid_at'))
            ->map(fn (mixed $date): int => CarbonImmutable::parse($date)->year)
            ->push(today()->year)
            ->unique()
            ->sort()
            ->values()
            ->all();

        return array_values($years);
    }

    /**
     * CSV para Excel: UTF-8 con BOM y separador ";".
     *
     * @param  Collection<int, RevenueEntry>  $entries
     */
    public function csv(Collection $entries): string
    {
        $rows = [['Fecha', 'Tipo', 'Cliente', 'Detalle', 'Método', 'Monto (S/)', 'Estado']];

        foreach ($entries as $entry) {
            $rows[] = [
                $entry['date']->toDateString(),
                $entry['kind'],
                $entry['client'],
                $entry['detail'],
                $entry['method'],
                number_format($entry['amount'], 2, ',', ''),
                $entry['verified'] ? 'Verificado' : 'Por verificar',
            ];
        }

        $lines = array_map(
            fn (array $row): string => implode(';', array_map(fn (string $value): string => '"'.str_replace('"', '""', $this->neutralizeFormula($value)).'"', $row)),
            $rows,
        );

        return "\u{FEFF}".implode("\r\n", $lines)."\r\n";
    }

    /**
     * Evita que Excel interprete como fórmula un texto que empieza con =, +, - o @.
     */
    private function neutralizeFormula(string $value): string
    {
        return preg_match('/^[=+\-@]/', $value) === 1 && ! is_numeric(str_replace(',', '.', $value)) ? "'".$value : $value;
    }
}
