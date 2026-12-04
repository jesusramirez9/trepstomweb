<?php

namespace App\Livewire\Portal;

use App\Models\Client;
use App\Models\ClientUser;
use App\Models\Manual;
use App\Models\ServiceAccessDelivery;
use App\ProposalStatus;
use App\Services\ProposalWorkflow;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Portal del cliente. En la ruta del panel "Ver como cliente" se abre en modo vista previa (solo lectura).
 */
#[Layout('layouts::portal')]
class Dashboard extends Component
{
    #[Locked]
    public int $clientId;

    #[Locked]
    public bool $preview = false;

    public bool $showPasswords = false;

    public function mount(?Client $client = null): void
    {
        if ($client !== null && $client->exists) {
            Gate::authorize('view', $client);
            $this->clientId = $client->id;
            $this->preview = true;

            return;
        }

        $this->clientId = $this->clientUser()->client_id;
    }

    public function togglePasswords(): void
    {
        $this->showPasswords = ! $this->showPasswords;
    }

    public function uploadServiceVoucher(int $serviceId): void
    {
        $service = $this->client()->services()->findOrFail($serviceId);
        $this->ensureCanAct();

        $this->dispatch('open-payment', kind: 'service', id: $service->id);
    }

    public function uploadProjectVoucher(int $projectId): void
    {
        $project = $this->client()->projects()->findOrFail($projectId);
        $this->ensureCanAct();

        $this->dispatch('open-payment', kind: 'project', id: $project->id);
    }

    public function acceptProposal(int $proposalId, ProposalWorkflow $workflow): void
    {
        $proposal = $this->client()->proposals()->findOrFail($proposalId);
        $this->ensureCanAct();
        Gate::forUser($this->clientUser())->authorize('accept', $proposal);

        $workflow->changeStatus($proposal, ProposalStatus::Aceptada, 'desde el portal');

        $this->dispatch('toast', message: '¡Gracias! Aceptaste la propuesta '.$proposal->number);
    }

    #[On('payment-recorded')]
    public function refreshAfterPayment(): void
    {
        // Vuelve a pintar el aviso "en revisión".
    }

    public function logout(): void
    {
        Auth::guard('client')->logout();
        session()->invalidate();
        session()->regenerateToken();

        $this->redirectRoute('portal.login');
    }

    public function render(): View
    {
        $client = $this->client()->load([
            'services' => fn ($query) => $query->with('payments')->orderBy('expires_on'),
            'projects' => fn ($query) => $query->with('payments')->latest('started_at'),
            'proposals' => fn ($query) => $query->with('items')->where('status', '!=', ProposalStatus::Borrador)->latest(),
        ]);

        return view('livewire.portal.dashboard', [
            'client' => $client,
            'manuals' => $this->manualsFor($client),
            'whatsApp' => (string) config('trepstom.whatsapp'),
            'whatsAppVisible' => (string) config('trepstom.whatsapp_visible'),
        ])->title($this->preview ? 'Vista previa · '.$client->business_name : 'Tu portal');
    }

    /**
     * Los manuales que Trepstom le envió con sus accesos.
     *
     * @return Collection<int, Manual>
     */
    private function manualsFor(Client $client): Collection
    {
        $ids = ServiceAccessDelivery::query()
            ->whereIn('service_id', $client->services->modelKeys())
            ->pluck('manual_ids')
            ->flatten()
            ->unique()
            ->all();

        return Manual::query()->whereIn('id', $ids)->orderBy('name')->get();
    }

    private function client(): Client
    {
        return Client::query()->findOrFail($this->clientId);
    }

    private function clientUser(): ClientUser
    {
        $user = Auth::guard('client')->user();
        abort_unless($user instanceof ClientUser, 403);

        return $user;
    }

    /**
     * La vista previa del panel es solo lectura.
     */
    private function ensureCanAct(): void
    {
        abort_if($this->preview, 403, 'Vista previa: solo lectura.');
        abort_unless($this->clientUser()->client_id === $this->clientId, 403);
    }
}
