<?php

namespace App\Livewire\Admin\Projects;

use App\Models\Project;
use App\Models\User;
use App\ProjectStatus;
use App\Services\PaymentLedger;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('layouts::admin')]
class Show extends Component
{
    public Project $project;

    public string $status = '';

    public function mount(Project $project): void
    {
        $this->authorize('view', $project);

        $this->project = $project;
        $this->status = $project->status->value;
    }

    public function updatedStatus(): void
    {
        $this->authorize('update', $this->project);
        $this->validate(['status' => ['required', Rule::enum(ProjectStatus::class)]]);

        $this->project->update(['status' => ProjectStatus::from($this->status)]);
        $this->dispatch('toast', message: 'Proyecto marcado como '.mb_strtolower($this->project->status->label()));
    }

    public function registerPayment(): void
    {
        $this->authorize('registerPayment', $this->project);
        $this->dispatch('open-payment', kind: 'project', id: $this->project->id);
    }

    public function verify(int $paymentId, PaymentLedger $ledger): void
    {
        $this->authorize('verifyPayment', $this->project);

        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        $ledger->verifyProjectPayment($this->project->payments()->findOrFail($paymentId), $user);
        $this->dispatch('admin-counters-updated');
        $this->dispatch('toast', message: 'Cobro verificado');
    }

    public function sendWelcome(): void
    {
        $this->authorize('update', $this->project);
        $this->dispatch('open-message', kind: 'bienvenida', id: $this->project->id);
    }

    public function collectBalance(): void
    {
        $this->authorize('update', $this->project);
        $this->dispatch('open-message', kind: 'cobranza', id: $this->project->id);
    }

    #[On('payment-recorded')]
    public function refreshPayments(): void
    {
        $this->project->unsetRelation('payments');
    }

    public function render(): View
    {
        $this->project->load(['client', 'payments']);

        return view('livewire.admin.projects.show', [
            'statuses' => ProjectStatus::cases(),
        ])->title($this->project->name);
    }
}
