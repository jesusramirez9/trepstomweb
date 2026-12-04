<?php

namespace App\Livewire\Admin;

use App\AdminPermission;
use App\InquiryStatus;
use App\Livewire\Concerns\RequiereMiembroDelEquipo;
use App\Models\ClientActivity;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\ProjectPayment;
use App\Models\Proposal;
use App\Models\Service;
use App\Models\ServicePayment;
use App\Models\User;
use App\ProposalStatus;
use App\Services\Formato;
use App\ServiceStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Inicio: cifras clave según los permisos del usuario, lo que requiere atención y la actividad reciente.
 *
 * @phpstan-type AttentionItem array{tag: string, title: string, sub: string, action: string, href?: string, event?: array{kind: string, id: int}}
 */
#[Layout('layouts::admin')]
#[Title('Inicio')]
class Dashboard extends Component
{
    use RequiereMiembroDelEquipo;

    private const array TAG_CLASSES = [
        'Propuesta' => 'bg-info-bg text-info',
        'Consulta' => 'bg-brand-red text-white',
        'Renovación' => 'bg-warning-bg text-warning',
        'Pago' => 'bg-success-bg text-success',
        'Accesos' => 'bg-neutral-bg text-neutral',
    ];

    public function remind(int $proposalId): void
    {
        $this->authorize('update', Proposal::query()->findOrFail($proposalId));
        $this->dispatch('open-message', kind: 'seguimiento', id: $proposalId);
    }

    public function alert(int $serviceId): void
    {
        $this->authorize('view', Service::query()->findOrFail($serviceId));
        $this->dispatch('open-message', kind: 'renovacion', id: $serviceId);
    }

    /**
     * Un recordatorio o alerta enviados actualizan "Requiere atención".
     */
    #[On('message-sent')]
    public function refreshAfterMessage(): void {}

    public function render(): View
    {
        $user = $this->teamMember();

        $services = $user->canAccess(AdminPermission::ClientesVer) || $user->canAccess(AdminPermission::FinanzasVer) || $user->canAccess(AdminPermission::ContrasenasVer)
            ? Service::query()->with(['client', 'payments', 'accessDeliveries'])->orderBy('expires_on')->get()
            : new Collection;

        return view('livewire.admin.dashboard', [
            'firstName' => str($user->name)->before(' ')->toString(),
            'today' => Formato::longDate(today()),
            'kpis' => $this->kpis($user, $services),
            'attention' => $this->attention($user, $services),
            'tagClasses' => self::TAG_CLASSES,
            'activity' => ClientActivity::query()->with('client')->latest('occurred_at')->latest('id')->limit(7)->get(),
        ]);
    }

    /**
     * @param  Collection<int, Service>  $services
     * @return list<array{label: string, value: string, sub: string}>
     */
    private function kpis(User $user, Collection $services): array
    {
        $kpis = [];

        if ($user->canAccess(AdminPermission::FinanzasVer)) {
            $since = today()->subDays(30);
            $collected = (float) ProjectPayment::query()->whereNotNull('verified_at')->where('paid_at', '>=', $since)->sum('amount')
                + (float) ServicePayment::query()->whereNotNull('verified_at')->where('paid_at', '>=', $since)->sum('amount');
            $receivable = Project::query()->with('payments')->get()->sum(fn (Project $project): float => $project->balance());

            $kpis[] = ['label' => 'Cobrado · últimos 30 días', 'value' => Formato::money($collected), 'sub' => 'Proyectos y renovaciones verificados'];
            $kpis[] = ['label' => 'Por cobrar', 'value' => Formato::money((float) $receivable), 'sub' => 'Saldos de proyectos'];
        }

        if ($user->canAccess(AdminPermission::PropuestasGestionar)) {
            $open = Proposal::query()->with('items')->where('status', ProposalStatus::Enviada)->get();
            $kpis[] = ['label' => 'Propuestas abiertas', 'value' => (string) $open->count(), 'sub' => Formato::money((float) $open->sum(fn (Proposal $proposal): float => $proposal->total())).' en juego'];
        }

        if ($user->canAccess(AdminPermission::ClientesVer)) {
            $unanswered = Inquiry::query()->whereIn('status', [InquiryStatus::Nueva, InquiryStatus::Leida])->count();
            $new = Inquiry::query()->where('status', InquiryStatus::Nueva)->count();
            $kpis[] = ['label' => 'Consultas sin responder', 'value' => (string) $unanswered, 'sub' => $new.' '.($new === 1 ? 'nueva' : 'nuevas')];
        }

        $kpis[] = [
            'label' => 'Renovaciones · 30 días',
            'value' => (string) $services->filter(fn (Service $service): bool => $service->status() !== ServiceStatus::Vigente)->count(),
            'sub' => 'Por vencer o vencidas',
        ];

        return $kpis;
    }

    /**
     * @param  Collection<int, Service>  $services
     * @return list<AttentionItem>
     */
    private function attention(User $user, Collection $services): array
    {
        $items = [];

        if ($user->canAccess(AdminPermission::PropuestasGestionar)) {
            $proposals = Proposal::query()->with(['client', 'followups'])->where('status', ProposalStatus::Enviada)->get();

            foreach ($proposals->filter(fn (Proposal $proposal): bool => $proposal->needsFollowup()) as $proposal) {
                $items[] = self::item('Propuesta', $proposal->number.' sin respuesta hace '.$proposal->daysWithoutResponse().' días', $proposal->client->business_name, 'Recordar', event: ['kind' => 'remind', 'id' => $proposal->id]);
            }
        }

        if ($user->canAccess(AdminPermission::ClientesVer)) {
            foreach (Inquiry::query()->where('status', InquiryStatus::Nueva)->latest('received_at')->get() as $inquiry) {
                $items[] = self::item('Consulta', 'Nueva consulta de '.$inquiry->name, $inquiry->source->label().' · '.($inquiry->rubro?->label() ?? 'Sin rubro'), 'Ver', href: route('admin.inquiries.index', ['consulta' => $inquiry->id]));
            }

            foreach ($services->filter(fn (Service $service): bool => $service->status() !== ServiceStatus::Vigente) as $service) {
                $days = $service->daysLeft();
                $items[] = self::item('Renovación', $service->domain.($days < 0 ? ' venció hace '.abs($days).' días' : ' vence en '.$days.' días'), $service->client->business_name, 'Alertar', event: ['kind' => 'alert', 'id' => $service->id]);
            }
        }

        if ($user->canAccess(AdminPermission::FinanzasVer)) {
            foreach ($services as $service) {
                foreach ($service->payments->filter(fn (ServicePayment $payment): bool => ! $payment->isVerified()) as $payment) {
                    $items[] = self::item('Pago', 'Voucher por verificar · '.Formato::money($payment->amount), $service->domain, 'Revisar', href: route('admin.services.show', $service));
                }
            }

            foreach (ProjectPayment::query()->with('project.client')->whereNull('verified_at')->get() as $payment) {
                $items[] = self::item('Pago', 'Voucher por verificar · '.Formato::money($payment->amount), $payment->project->name.' · '.$payment->project->client->business_name, 'Revisar', href: route('admin.projects.show', $payment->project));
            }
        }

        if ($user->canAccess(AdminPermission::ContrasenasVer)) {
            foreach ($services->filter(fn (Service $service): bool => $service->accessDeliveries->isEmpty()) as $service) {
                $items[] = self::item('Accesos', 'Accesos pendientes de enviar', $service->domain, 'Ver', href: route('admin.services.show', $service));
            }
        }

        return $items;
    }

    /**
     * @param  array{kind: string, id: int}|null  $event
     * @return AttentionItem
     */
    private static function item(string $tag, string $title, string $sub, string $action, ?string $href = null, ?array $event = null): array
    {
        $item = ['tag' => $tag, 'title' => $title, 'sub' => $sub, 'action' => $action];

        if ($href !== null) {
            $item['href'] = $href;
        }

        if ($event !== null) {
            $item['event'] = $event;
        }

        return $item;
    }
}
