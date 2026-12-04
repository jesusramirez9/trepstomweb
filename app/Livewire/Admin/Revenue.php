<?php

namespace App\Livewire\Admin;

use App\AdminPermission;
use App\Livewire\Concerns\RequiereMiembroDelEquipo;
use App\Services\RevenueReport;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::admin')]
#[Title('Ingresos')]
class Revenue extends Component
{
    use RequiereMiembroDelEquipo;

    #[Url(as: 'anio')]
    public int $year = 0;

    public function mount(): void
    {
        $this->ensurePermission(AdminPermission::FinanzasVer);

        if ($this->year < 2000 || $this->year > 2100) {
            $this->year = today()->year;
        }
    }

    public function setYear(int $year): void
    {
        $this->year = in_array($year, app(RevenueReport::class)->years(), true) ? $year : today()->year;
    }

    public function render(RevenueReport $report): View
    {
        $entries = $report->entries($this->year);
        $months = $report->months($entries);
        $verified = $entries->where('verified', true);
        $pending = $entries->where('verified', false);
        $activeMonths = collect($months)->filter(fn (array $month): bool => $month['total'] > 0);

        return view('livewire.admin.revenue', [
            'years' => $report->years(),
            'months' => $months,
            'activeMonths' => $activeMonths,
            'max' => max(1.0, ...array_column($months, 'total')),
            'kpis' => [
                ['label' => 'Total '.$this->year, 'value' => (float) $verified->sum('amount'), 'sub' => 'Cobros verificados'],
                ['label' => 'Proyectos', 'value' => (float) $verified->where('kind', RevenueReport::KIND_PROJECT)->sum('amount'), 'sub' => $verified->where('kind', RevenueReport::KIND_PROJECT)->count().' cobros'],
                ['label' => 'Renovaciones', 'value' => (float) $verified->where('kind', RevenueReport::KIND_RENEWAL)->sum('amount'), 'sub' => $verified->where('kind', RevenueReport::KIND_RENEWAL)->count().' pagos'],
                ['label' => 'Por verificar', 'value' => (float) $pending->sum('amount'), 'sub' => $pending->count().' vouchers pendientes'],
            ],
            'average' => $activeMonths->isEmpty() ? 0.0 : (float) $activeMonths->avg('total'),
        ]);
    }
}
