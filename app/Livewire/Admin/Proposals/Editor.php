<?php

namespace App\Livewire\Admin\Proposals;

use App\ClientStatus;
use App\Contracts\WhatsAppChannel;
use App\Livewire\Forms\ProposalForm;
use App\Mail\PropuestaEnviada;
use App\MessageChannel;
use App\Models\CatalogExtra;
use App\Models\CatalogPlan;
use App\Models\Client;
use App\Models\Proposal;
use App\ProposalStatus;
use App\Services\ActivityRecorder;
use App\Services\ProposalCalculator;
use App\Services\ProposalDocument;
use App\Services\ProposalNumber;
use App\Services\ProposalWorkflow;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts::admin')]
class Editor extends Component
{
    public Client $client;

    public ?Proposal $proposal = null;

    public ProposalForm $form;

    public function mount(Client $client, ?Proposal $proposal = null): void
    {
        $this->client = $client;

        if ($proposal !== null && $proposal->exists) {
            abort_unless($proposal->client_id === $client->id, 404);
            $this->authorize('update', $proposal);
            $this->proposal = $proposal;
            $this->form->fillFrom($proposal->load('items'));

            return;
        }

        $this->authorize('create', Proposal::class);
        $this->form->prefillFor($client);
    }

    public function selectPlan(string $key): void
    {
        $this->form->selectPlan(CatalogPlan::query()->where('key', $key)->firstOrFail());
    }

    public function addExtra(int $extraId): void
    {
        $extra = CatalogExtra::query()->findOrFail($extraId);
        $this->form->addItem($extra->name, (string) (int) $extra->price);
    }

    public function addItem(): void
    {
        $this->form->addItem();
    }

    public function removeItem(int $index): void
    {
        $this->form->removeItem($index);
    }

    public function saveDraft(ActivityRecorder $activity): void
    {
        $this->persist($activity);

        session()->flash('toast', 'Borrador guardado');
        $this->redirectRoute('admin.clients.show', $this->client, navigate: true);
    }

    /**
     * Guarda y descarga el PDF (mismo diseño de la vista previa).
     */
    public function downloadPdf(ActivityRecorder $activity): void
    {
        $proposal = $this->persist($activity);

        $this->redirectRoute('admin.proposals.pdf', $proposal);
    }

    /**
     * Correo con el PDF adjunto; si solo hay WhatsApp devuelve el enlace wa.me;
     * si no hay ninguno, avisa que se entregue el PDF.
     */
    public function send(ActivityRecorder $activity, ProposalWorkflow $workflow, WhatsAppChannel $whatsApp): ?string
    {
        $proposal = $this->persist($activity);
        $workflow->changeStatus($proposal, $proposal->status === ProposalStatus::Borrador ? ProposalStatus::Enviada : $proposal->status);

        if ($this->client->status === ClientStatus::Prospecto) {
            $this->client->update(['status' => ClientStatus::EnPropuesta]);
        }

        $whatsAppUrl = null;

        if (filled($this->client->email)) {
            Mail::to((string) $this->client->email, $this->client->contact_name)->queue(new PropuestaEnviada($proposal));
            $activity->client($this->client, 'propuesta', 'Propuesta '.$proposal->number.' enviada '.ActivityRecorder::viaChannels([MessageChannel::Correo->value]));
            session()->flash('toast', 'Propuesta enviada a '.$this->client->email);
        } elseif (filled($this->client->phone)) {
            $whatsAppUrl = $whatsApp->send((string) $this->client->phone, 'Hola '.$this->client->firstName().', te comparto la propuesta '.$proposal->number.' de Trepstom para '.$this->client->business_name.'.');
            $activity->client($this->client, 'propuesta', 'Propuesta '.$proposal->number.' enviada '.ActivityRecorder::viaChannels([MessageChannel::Whatsapp->value]));
            session()->flash('toast', 'Propuesta enviada por WhatsApp');
        } else {
            session()->flash('toast', 'Sin correo ni WhatsApp: usa Descargar PDF para entregarla');
        }

        $this->redirectRoute('admin.clients.show', $this->client, navigate: true);

        return $whatsAppUrl;
    }

    private function persist(ActivityRecorder $activity): Proposal
    {
        $this->proposal !== null
            ? $this->authorize('update', $this->proposal)
            : $this->authorize('create', Proposal::class);

        $isNew = $this->proposal === null;
        $this->proposal = $this->form->store($this->client, $this->proposal);

        if ($isNew) {
            $activity->client($this->client, 'propuesta', 'Propuesta '.$this->proposal->number.' creada · '.$this->proposal->plan_name);

            if ($this->client->status === ClientStatus::Prospecto) {
                $this->client->update(['status' => ClientStatus::EnPropuesta]);
            }
        }

        return $this->proposal;
    }

    public function render(): View
    {
        $proposal = $this->proposal;
        $number = $proposal instanceof Proposal ? $proposal->number : app(ProposalNumber::class)->next();

        $document = ProposalDocument::make(
            client: $this->client,
            number: $number,
            issuedAt: $proposal instanceof Proposal ? ($proposal->sent_at ?? $proposal->created_at ?? today()) : today(),
            validityDays: (int) ProposalCalculator::number($this->form->validity_days),
            planName: $this->form->plan_name,
            planItems: $this->form->plan_items,
            planPrice: $this->form->plan_price,
            items: $this->form->items,
            discountPercent: $this->form->discount(),
            includeHosting: $this->form->include_hosting,
            hostingAmount: $this->form->hostingAmount(),
            notes: $this->form->notes,
        );

        return view('livewire.admin.proposals.editor', [
            'number' => $number,
            'document' => $document,
            'plans' => CatalogPlan::query()->orderBy('price')->get(),
            'extras' => CatalogExtra::query()->orderBy('sort')->get(),
            'opensWhatsApp' => blank($this->client->email) && filled($this->client->phone),
        ])->title('Propuesta '.$number);
    }
}
