<?php

namespace App\Livewire\Admin\Clients;

use App\Livewire\Forms\ServiceForm;
use App\Models\Client;
use App\Models\Proposal;
use App\ProposalStatus;
use App\Services\ActivityRecorder;
use App\Services\ProposalWorkflow;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('layouts::admin')]
class Show extends Component
{
    public Client $client;

    public string $notes = '';

    public bool $showServiceModal = false;

    public ServiceForm $serviceForm;

    public function mount(Client $client): void
    {
        $this->authorize('view', $client);

        $this->client = $client;
        $this->notes = (string) $client->notes;
    }

    /**
     * Las notas se guardan al salir del campo.
     */
    public function updatedNotes(): void
    {
        $this->authorize('update', $this->client);
        $this->validateOnly('notes', ['notes' => ['nullable', 'string', 'max:5000']], [], ['notes' => 'notas']);

        $this->client->update(['notes' => filled($this->notes) ? $this->notes : null]);
        $this->dispatch('toast', message: 'Notas guardadas');
    }

    public function updateProposalStatus(int $proposalId, string $status, ProposalWorkflow $workflow): void
    {
        $proposal = $this->client->proposals()->findOrFail($proposalId);
        $this->authorize('update', $proposal);

        validator(['status' => $status], ['status' => ['required', Rule::enum(ProposalStatus::class)]])->validate();

        $newStatus = ProposalStatus::from($status);
        $workflow->changeStatus($proposal, $newStatus);
        $this->client->refresh();

        $this->dispatch('toast', message: $newStatus === ProposalStatus::Aceptada
            ? 'Propuesta aceptada · proyecto creado'
            : 'Propuesta marcada como '.mb_strtolower($newStatus->label()));
    }

    public function remind(int $proposalId): void
    {
        $proposal = $this->client->proposals()->findOrFail($proposalId);
        $this->authorize('update', $proposal);

        $this->dispatch('open-message', kind: 'seguimiento', id: $proposal->id);
    }

    public function invitePortal(): void
    {
        $this->authorize('managePortal', $this->client);

        $this->dispatch('open-message', kind: 'portal', id: $this->client->id);
    }

    public function openServiceModal(): void
    {
        $this->authorize('update', $this->client);

        $this->serviceForm->prefill();
        $this->showServiceModal = true;
    }

    public function saveService(ActivityRecorder $activity): void
    {
        $this->authorize('update', $this->client);

        $service = $this->serviceForm->store($this->client);
        $activity->client($this->client, 'servicio', 'Dominio '.$service->domain.' asignado');

        $this->showServiceModal = false;
        $this->dispatch('admin-counters-updated');
        $this->dispatch('toast', message: 'Dominio asignado');
    }

    /**
     * Tras enviar un mensaje desde el modal se vuelve a pintar (seguimientos, historial).
     */
    #[On('message-sent')]
    public function refreshAfterMessage(): void
    {
        $this->client->refresh();
    }

    public function render(): View
    {
        $this->client->load([
            'proposals' => fn ($query) => $query->with(['items', 'followups'])->latest(),
            'services' => fn ($query) => $query->orderBy('expires_on'),
            'activities' => fn ($query) => $query->latest('occurred_at')->latest('id'),
            'portalUser',
        ]);

        return view('livewire.admin.clients.show', [
            'canManageProposals' => auth()->user()?->can('create', Proposal::class) ?? false,
            'proposalStatuses' => ProposalStatus::cases(),
        ])->title($this->client->business_name);
    }
}
