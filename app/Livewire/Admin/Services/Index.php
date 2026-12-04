<?php

namespace App\Livewire\Admin\Services;

use App\Models\Service;
use App\ServiceStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::admin')]
#[Title('Dominio y hosting')]
class Index extends Component
{
    public const TABS = ['por-vencer' => 'Por vencer', 'vencidos' => 'Vencidos', 'todos' => 'Todos'];

    #[Url(except: 'por-vencer')]
    public string $tab = 'por-vencer';

    public function mount(): void
    {
        $this->authorize('viewAny', Service::class);

        if (! array_key_exists($this->tab, self::TABS)) {
            $this->tab = 'por-vencer';
        }
    }

    public function setTab(string $tab): void
    {
        $this->tab = array_key_exists($tab, self::TABS) ? $tab : 'por-vencer';
    }

    public function alert(int $serviceId): void
    {
        $service = Service::query()->findOrFail($serviceId);
        $this->authorize('view', $service);

        $this->dispatch('open-message', kind: 'renovacion', id: $service->id);
    }

    #[On('message-sent')]
    public function refreshAfterMessage(): void
    {
        // Vuelve a pintar la fecha de la última alerta.
    }

    public function render(): View
    {
        /** @var Collection<int, Service> $services */
        $services = Service::query()
            ->with(['client', 'payments', 'alerts'])
            ->orderBy('expires_on')
            ->get();

        $counts = [
            'por-vencer' => $services->filter(fn (Service $service): bool => $service->status() === ServiceStatus::PorVencer)->count(),
            'vencidos' => $services->filter(fn (Service $service): bool => $service->status() === ServiceStatus::Vencido)->count(),
            'todos' => $services->count(),
        ];

        return view('livewire.admin.services.index', [
            'tabs' => self::TABS,
            'counts' => $counts,
            'services' => $services->filter(fn (Service $service): bool => match ($this->tab) {
                'por-vencer' => $service->status() === ServiceStatus::PorVencer,
                'vencidos' => $service->status() === ServiceStatus::Vencido,
                default => true,
            }),
        ]);
    }
}
