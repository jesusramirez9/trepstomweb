<?php

namespace App\Livewire\Admin;

use App\AdminPermission;
use App\InquiryStatus;
use App\Models\Inquiry;
use App\Models\Service;
use App\Models\User;
use App\ServiceStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Menú lateral del panel. Muestra solo los módulos permitidos y los contadores
 * de consultas nuevas y de servicios por vencer o vencidos.
 */
class Sidebar extends Component
{
    /**
     * Ruta activa, fijada al montar (las peticiones de Livewire no tienen la ruta de la página).
     */
    public string $currentRoute = '';

    public function mount(): void
    {
        $this->currentRoute = (string) Route::currentRouteName();
    }

    /**
     * Las pantallas despachan este evento cuando cambian los datos de los contadores.
     */
    #[On('admin-counters-updated')]
    public function refreshCounters(): void
    {
        // Volver a renderizar basta para recalcular los contadores.
    }

    /**
     * @return list<array{label: string, route: string, active: bool, badge: int|null}>
     */
    protected function items(User $user): array
    {
        $items = [
            ['Inicio', 'admin.dashboard', 'admin.dashboard', null],
            ['Clientes', 'admin.clients.index', 'admin.clients.*|admin.proposals.*', AdminPermission::ClientesVer],
            ['Consultas', 'admin.inquiries.index', 'admin.inquiries.*', AdminPermission::ClientesVer],
            ['Proyectos', 'admin.projects.index', 'admin.projects.*', AdminPermission::FinanzasVer],
            ['Dominio y hosting', 'admin.services.index', 'admin.services.*', AdminPermission::ClientesVer],
            ['Ingresos', 'admin.revenue', 'admin.revenue*', AdminPermission::FinanzasVer],
            ['Catálogo', 'admin.catalog', 'admin.catalog', AdminPermission::PropuestasGestionar],
            ['Plantillas', 'admin.templates', 'admin.templates', AdminPermission::PlantillasEditar],
            ['Usuarios', 'admin.users', 'admin.users', AdminPermission::UsuariosGestionar],
        ];

        $navigation = [];

        foreach ($items as [$label, $routeName, $activePatterns, $permission]) {
            if (! Route::has($routeName) || ($permission !== null && ! $user->canAccess($permission))) {
                continue;
            }

            $navigation[] = [
                'label' => $label,
                'route' => $routeName,
                'active' => collect(explode('|', $activePatterns))->contains(fn (string $pattern): bool => str($this->currentRoute)->is($pattern)),
                'badge' => match ($routeName) {
                    'admin.inquiries.index' => $this->newInquiriesCount(),
                    'admin.services.index' => $this->expiringServicesCount(),
                    default => null,
                },
            ];
        }

        return $navigation;
    }

    protected function newInquiriesCount(): ?int
    {
        return Inquiry::query()->where('status', InquiryStatus::Nueva)->count() ?: null;
    }

    /**
     * Servicios por vencer (30 días o menos) o ya vencidos.
     */
    protected function expiringServicesCount(): ?int
    {
        return Service::query()->whereDate('expires_on', '<=', today()->addDays(ServiceStatus::WARNING_DAYS))->count() ?: null;
    }

    public function render(): View
    {
        /** @var User $user */
        $user = Auth::user();

        return view('livewire.admin.sidebar', [
            'user' => $user,
            'navigation' => $this->items($user),
        ]);
    }
}
