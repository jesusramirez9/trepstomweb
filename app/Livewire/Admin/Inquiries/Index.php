<?php

namespace App\Livewire\Admin\Inquiries;

use App\ClientStatus;
use App\InquiryStatus;
use App\Mail\MensajeCliente;
use App\MessageChannel;
use App\Models\Client;
use App\Models\Inquiry;
use App\Rubro;
use App\Services\ActivityRecorder;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Bandeja de consultas de la landing.
 *
 * @property-read Collection<int, Inquiry> $inquiries
 * @property-read array<string, int> $counts
 * @property-read Inquiry|null $selected
 */
#[Layout('layouts::admin')]
#[Title('Consultas')]
class Index extends Component
{
    public const TABS = ['todas' => 'Todas', 'nuevas' => 'Nuevas', 'respondidas' => 'Respondidas', 'archivadas' => 'Archivadas'];

    #[Url(except: 'todas')]
    public string $tab = 'todas';

    #[Url(as: 'consulta')]
    public ?int $selectedId = null;

    public bool $replyOpen = false;

    public string $replyText = '';

    public function mount(): void
    {
        $this->authorize('viewAny', Inquiry::class);

        if (! array_key_exists($this->tab, self::TABS)) {
            $this->tab = 'todas';
        }

        if ($this->selectedId !== null) {
            $this->markSelectedAsRead();
        }
    }

    public function setTab(string $tab): void
    {
        $this->tab = array_key_exists($tab, self::TABS) ? $tab : 'todas';
        $this->selectedId = null;
        $this->closeReply();
    }

    public function select(int $id): void
    {
        $this->selectedId = $id;
        $this->closeReply();
        $this->markSelectedAsRead();
    }

    public function openReply(): void
    {
        $this->replyOpen = true;
    }

    public function closeReply(): void
    {
        $this->replyOpen = false;
        $this->replyText = '';
        $this->resetValidation();
    }

    public function sendReply(ActivityRecorder $activity): void
    {
        $inquiry = $this->requireSelected();
        $this->authorize('update', $inquiry);

        $this->validate(['replyText' => ['required', 'string', 'max:5000']], [], ['replyText' => 'respuesta']);

        if (blank($inquiry->email)) {
            $this->addError('replyText', 'Esta consulta no tiene correo. Responde por WhatsApp.');

            return;
        }

        Mail::to((string) $inquiry->email, $inquiry->name)->queue(new MensajeCliente('Respuesta a tu consulta en Trepstom', $this->replyText));

        $inquiry->replies()->create([
            'user_id' => auth()->id(),
            'body' => $this->replyText,
            'channels' => [MessageChannel::Correo->value],
            'sent_at' => now(),
        ]);
        $inquiry->update(['status' => InquiryStatus::Respondida]);

        if ($inquiry->client_id !== null) {
            $activity->client($inquiry->client_id, 'consulta', 'Consulta respondida por correo');
        }

        $this->closeReply();
        $this->dispatch('admin-counters-updated');
        $this->dispatch('toast', message: 'Respuesta enviada a '.$inquiry->email);
    }

    public function convert(ActivityRecorder $activity): void
    {
        $inquiry = $this->requireSelected();
        $this->authorize('update', $inquiry);
        $this->authorize('create', Client::class);

        if ($inquiry->client_id !== null) {
            return;
        }

        $client = DB::transaction(function () use ($inquiry): Client {
            $client = Client::query()->create([
                'business_name' => filled($inquiry->business_name) ? $inquiry->business_name : $inquiry->name,
                'contact_name' => $inquiry->name,
                'rubro' => $inquiry->rubro ?? Rubro::Otro,
                'email' => $inquiry->email,
                'phone' => $inquiry->phone,
                'status' => ClientStatus::Prospecto,
                'notes' => $inquiry->message,
            ]);

            $inquiry->update(['client_id' => $client->id]);

            return $client;
        });

        $activity->client($client, 'cliente', 'Cliente creado desde una consulta ('.mb_strtolower($inquiry->source->label()).')');
        $this->dispatch('toast', message: $inquiry->name.' agregado a clientes');
    }

    public function toggleArchive(): void
    {
        $inquiry = $this->requireSelected();
        $this->authorize('update', $inquiry);

        $restoring = $inquiry->status === InquiryStatus::Archivada;
        $inquiry->update([
            'status' => $restoring
                ? ($inquiry->replies()->exists() ? InquiryStatus::Respondida : InquiryStatus::Leida)
                : InquiryStatus::Archivada,
        ]);

        $this->dispatch('admin-counters-updated');
        $this->dispatch('toast', message: $restoring ? 'Consulta restaurada' : 'Consulta archivada');
    }

    /**
     * @return Collection<int, Inquiry>
     */
    #[Computed]
    public function inquiries(): Collection
    {
        return $this->scopeForTab(Inquiry::query(), $this->tab)->latest('received_at')->latest('id')->get();
    }

    /**
     * @return array<string, int>
     */
    #[Computed]
    public function counts(): array
    {
        return collect(self::TABS)
            ->map(fn (string $label, string $tab): int => $this->scopeForTab(Inquiry::query(), $tab)->count())
            ->all();
    }

    #[Computed]
    public function selected(): ?Inquiry
    {
        $inquiries = $this->inquiries;

        $selected = $inquiries->firstWhere('id', $this->selectedId) ?? $inquiries->first();
        $selected?->load(['replies' => fn ($query) => $query->oldest('sent_at'), 'client']);

        return $selected;
    }

    public function render(): View
    {
        return view('livewire.admin.inquiries.index', [
            'tabs' => self::TABS,
            'canCreateClients' => auth()->user()?->can('create', Client::class) ?? false,
        ]);
    }

    /**
     * @param  Builder<Inquiry>  $query
     * @return Builder<Inquiry>
     */
    private function scopeForTab(Builder $query, string $tab): Builder
    {
        return match ($tab) {
            'nuevas' => $query->where('status', InquiryStatus::Nueva),
            'respondidas' => $query->where('status', InquiryStatus::Respondida),
            'archivadas' => $query->where('status', InquiryStatus::Archivada),
            default => $query->where('status', '!=', InquiryStatus::Archivada),
        };
    }

    /**
     * Abrir una consulta nueva (clic o enlace del aviso) la marca como leída.
     */
    private function markSelectedAsRead(): void
    {
        $inquiry = Inquiry::query()->find($this->selectedId);

        if ($inquiry !== null && $inquiry->status === InquiryStatus::Nueva) {
            $inquiry->update(['status' => InquiryStatus::Leida]);
            unset($this->inquiries, $this->counts, $this->selected);
            $this->dispatch('admin-counters-updated');
        }
    }

    private function requireSelected(): Inquiry
    {
        $inquiry = $this->selected;
        abort_if($inquiry === null, 404);

        return $inquiry;
    }
}
