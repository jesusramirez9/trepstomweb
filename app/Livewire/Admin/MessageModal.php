<?php

namespace App\Livewire\Admin;

use App\Models\Client;
use App\Models\MessageTemplate;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\ProposalFollowup;
use App\Models\Service;
use App\Models\ServiceAlert;
use App\Services\ActivityRecorder;
use App\Services\ClientMessenger;
use App\Services\Formato;
use App\Services\PortalInvitation;
use App\Services\TemplateRenderer;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;

/**
 * Modal de mensajería reutilizable. Se abre con:
 * $this->dispatch('open-message', kind: 'seguimiento', id: $proposal->id)
 *
 * kind = clave de la plantilla; id = el registro del que se habla
 * (cliente, propuesta, servicio o proyecto según la plantilla).
 */
class MessageModal extends Component
{
    /**
     * Plantilla => modelo al que apunta el id y permiso (habilidad de Policy) requerido.
     */
    private const array KINDS = [
        'portal' => [Client::class, 'managePortal'],
        'seguimiento' => [Proposal::class, 'update'],
        'renovacion' => [Service::class, 'view'],
        'bienvenida' => [Project::class, 'update'],
        'cobranza' => [Project::class, 'update'],
    ];

    public bool $open = false;

    public string $kind = '';

    public int $recordId = 0;

    public string $title = '';

    public string $recipient = '';

    #[Validate('required|string|max:5000', as: 'mensaje')]
    public string $body = '';

    /**
     * @var list<string>
     */
    public array $channels = [];

    public bool $hasEmail = false;

    public bool $hasPhone = false;

    #[On('open-message')]
    public function openMessage(string $kind, int $id): void
    {
        abort_unless(array_key_exists($kind, self::KINDS), 404);

        [$modelClass, $ability] = self::KINDS[$kind];
        $record = $modelClass::query()->findOrFail($id);
        $this->authorize($ability, $record);

        $client = $this->clientOf($record);
        $template = MessageTemplate::query()->where('key', $kind)->firstOrFail();

        $this->resetValidation();
        $this->kind = $kind;
        $this->recordId = $id;
        $this->title = $template->name;
        $this->recipient = 'Para: '.$client->contact_name.' · '.$client->business_name;
        $this->body = app(TemplateRenderer::class)->render($template->body, $this->variables($kind, $record, $client));
        $this->hasEmail = filled($client->email);
        $this->hasPhone = filled($client->phone);
        $this->channels = ClientMessenger::defaultChannels($client);
        $this->open = true;
    }

    /**
     * Envía el mensaje. Devuelve la URL de WhatsApp que el navegador abre en una pestaña nueva.
     */
    public function send(ClientMessenger $messenger, ActivityRecorder $activity): ?string
    {
        $this->validate();

        [$modelClass, $ability] = self::KINDS[$this->kind] ?? abort(404);
        $record = $modelClass::query()->findOrFail($this->recordId);
        $this->authorize($ability, $record);

        $client = $this->clientOf($record);
        $channels = array_values(array_intersect($this->channels, ['correo', 'whatsapp']));
        $messenger->ensureReachable($client, $channels);

        $body = $this->body;

        if ($this->kind === 'portal') {
            $body = app(TemplateRenderer::class)->render($body, ['enlace' => app(PortalInvitation::class)->prepare($client)]);
        }

        $whatsAppUrl = $messenger->send($client, $this->title.' · Trepstom', $body, $channels);

        $this->recordDelivery($record, $client, $channels, $activity);

        $this->open = false;
        $this->dispatch('message-sent');
        $this->dispatch('admin-counters-updated');
        $this->dispatch('toast', message: $this->title.' enviado');

        return $whatsAppUrl;
    }

    /**
     * @param  list<string>  $channels
     */
    private function recordDelivery(Client|Proposal|Service|Project $record, Client $client, array $channels, ActivityRecorder $activity): void
    {
        $via = ActivityRecorder::viaChannels($channels);
        $userId = Auth::id();

        match (true) {
            $record instanceof Proposal => ProposalFollowup::query()->create(['proposal_id' => $record->id, 'user_id' => $userId, 'channels' => $channels, 'sent_at' => now()]),
            $record instanceof Service => ServiceAlert::query()->create(['service_id' => $record->id, 'user_id' => $userId, 'channels' => $channels, 'sent_at' => now()]),
            default => null,
        };

        $description = match (true) {
            $record instanceof Proposal => 'Recordatorio de '.$record->number.' '.$via,
            $record instanceof Service => 'Alerta de renovación '.$record->domain.' '.$via,
            default => $this->title.' enviado '.$via,
        };

        $activity->client($client, $this->kind, $description);
    }

    private function clientOf(Client|Proposal|Service|Project $record): Client
    {
        return $record instanceof Client ? $record : $record->client;
    }

    /**
     * Variables de cada plantilla, calculadas en el servidor.
     *
     * @return array<string, string|null>
     */
    private function variables(string $kind, Client|Proposal|Service|Project $record, Client $client): array
    {
        $common = ['nombre' => $client->firstName(), 'negocio' => $client->business_name];

        return $common + match (true) {
            $record instanceof Proposal => ['propuesta' => $record->number],
            $record instanceof Service => [
                'dominio' => $record->domain,
                'vence' => Formato::date($record->expires_on).($record->daysLeft() < 0 ? ' (ya vencido)' : ''),
                'monto' => Formato::money($record->annual_amount),
            ],
            $record instanceof Project => [
                'proyecto' => $record->name,
                'saldo' => Formato::money($record->load('payments')->balance()),
            ],
            default => ['correo' => $client->email ?? '(registra su correo primero)'],
        };
    }

    public function render(): View
    {
        return view('livewire.admin.message-modal');
    }
}
