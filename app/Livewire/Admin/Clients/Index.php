<?php

namespace App\Livewire\Admin\Clients;

use App\Livewire\Forms\ClientForm;
use App\Livewire\Forms\QuickProspectForm;
use App\Models\Client;
use App\Rubro;
use App\Services\ActivityRecorder;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::admin')]
#[Title('Clientes')]
class Index extends Component
{
    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $rubro = '';

    public bool $showCreateModal = false;

    public bool $showQuickModal = false;

    public ClientForm $form;

    public QuickProspectForm $quick;

    public function mount(): void
    {
        $this->authorize('viewAny', Client::class);
    }

    public function filterByRubro(string $rubro): void
    {
        $this->rubro = Rubro::tryFrom($rubro) instanceof Rubro ? $rubro : '';
    }

    public function openCreate(): void
    {
        $this->form->prefill();
        $this->showCreateModal = true;
    }

    public function openQuick(): void
    {
        $this->quick->reset();
        $this->quick->resetValidation();
        $this->showQuickModal = true;
    }

    public function save(ActivityRecorder $activity): void
    {
        $this->authorize('create', Client::class);

        $client = $this->form->store();
        $domain = $client->services()->value('domain');

        $activity->client($client, 'cliente', 'Cliente registrado');
        $activity->client($client, 'servicio', 'Dominio '.$domain.' asignado');

        $this->showCreateModal = false;
        $this->dispatch('admin-counters-updated');
        $this->dispatch('toast', message: 'Cliente creado con '.$domain);
    }

    /**
     * Crea el prospecto y abre el editor de propuesta.
     */
    public function saveQuick(ActivityRecorder $activity): void
    {
        $this->authorize('create', Client::class);

        $client = $this->quick->store();
        $activity->client($client, 'cliente', 'Prospecto registrado');

        $this->redirectRoute('admin.proposals.editor', ['client' => $client], navigate: true);
    }

    /**
     * @return Collection<int, Client>
     */
    #[Computed]
    public function clients(): Collection
    {
        $term = trim($this->search);

        return Client::query()
            ->with(['services' => fn ($query) => $query->orderBy('expires_on')])
            ->withCount('proposals')
            ->when(Rubro::tryFrom($this->rubro), fn (Builder $query, Rubro $rubro) => $query->where('rubro', $rubro))
            ->when($term !== '', fn (Builder $query) => $query->where(function (Builder $query) use ($term): void {
                $query->where('contact_name', 'like', "%{$term}%")
                    ->orWhere('business_name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%");
            }))
            ->latest()
            ->get();
    }

    public function render(): View
    {
        return view('livewire.admin.clients.index', [
            'totalClients' => Client::query()->count(),
            'rubros' => Rubro::cases(),
        ]);
    }
}
