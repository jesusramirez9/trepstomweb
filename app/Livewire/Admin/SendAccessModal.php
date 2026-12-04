<?php

namespace App\Livewire\Admin;

use App\Models\Manual;
use App\Models\MessageTemplate;
use App\Models\Service;
use App\Services\ActivityRecorder;
use App\Services\ClientMessenger;
use App\Services\PaymentLedger;
use App\Services\TemplateRenderer;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * "Enviar accesos": la plantilla de accesos con los datos de cPanel y webmail, más los manuales elegidos.
 * Por correo los manuales van adjuntos; por WhatsApp solo el texto.
 */
class SendAccessModal extends Component
{
    use WithFileUploads;

    public bool $open = false;

    #[Locked]
    public ?int $serviceId = null;

    public string $body = '';

    /**
     * @var list<int|string>
     */
    public array $manualIds = [];

    /**
     * @var list<string>
     */
    public array $channels = [];

    /**
     * @var UploadedFile|null
     */
    public $newManual = null;

    #[On('open-access')]
    public function openAccess(int $id): void
    {
        $service = Service::query()->with('client')->findOrFail($id);
        $this->authorize('sendAccess', $service);

        $template = MessageTemplate::query()->where('key', 'accesos')->firstOrFail();

        $this->resetValidation();
        $this->serviceId = $service->id;
        $this->body = app(TemplateRenderer::class)->render($template->body, [
            'nombre' => $service->client->firstName(),
            'negocio' => $service->client->business_name,
            'dominio' => $service->domain,
            'servicio' => mb_strtolower($service->type->label()),
            'accesos' => $this->accessBlock($service),
        ]);
        $this->manualIds = [];
        $this->channels = ClientMessenger::defaultChannels($service->client);
        $this->open = true;
    }

    /**
     * Sube un manual a la biblioteca y lo deja marcado.
     */
    public function updatedNewManual(): void
    {
        $this->authorize('sendAccess', $this->service());

        $this->validate(['newManual' => ['file', 'mimes:pdf,jpg,jpeg,png,webp,doc,docx', 'max:15360']], [], ['newManual' => 'manual']);

        /** @var UploadedFile $file */
        $file = $this->newManual;
        $manual = Manual::query()->create([
            'name' => $file->getClientOriginalName(),
            'file_path' => $file->store('manuales', PaymentLedger::DISK),
        ]);

        $this->manualIds[] = $manual->id;
        $this->newManual = null;
    }

    public function send(ClientMessenger $messenger, ActivityRecorder $activity): ?string
    {
        $service = $this->service();
        $this->authorize('sendAccess', $service);

        $this->validate([
            'body' => ['required', 'string', 'max:6000'],
            'manualIds' => ['array'],
            'manualIds.*' => ['integer', 'exists:manuals,id'],
        ], [], ['body' => 'mensaje']);

        $channels = array_values(array_intersect($this->channels, ['correo', 'whatsapp']));
        $messenger->ensureReachable($service->client, $channels);

        $manuals = Manual::query()->whereIn('id', $this->manualIds)->get();
        $files = array_values($manuals->map(fn (Manual $manual): array => ['path' => $manual->file_path, 'name' => $manual->name])->all());

        $whatsAppUrl = $messenger->send($service->client, 'Tus accesos de '.$service->domain.' · Trepstom', $this->body, $channels, $files);

        $service->accessDeliveries()->create([
            'user_id' => Auth::id(),
            'channels' => $channels,
            'manual_ids' => $manuals->pluck('id')->all(),
            'sent_at' => now(),
        ]);
        $activity->audit('contrasenas.enviar', $service, 'Envió los accesos de '.$service->domain.' '.ActivityRecorder::viaChannels($channels));
        $activity->client($service->client, 'accesos', 'Accesos de '.$service->domain.' enviados '.ActivityRecorder::viaChannels($channels));

        $this->open = false;
        $this->dispatch('access-sent');
        $this->dispatch('toast', message: 'Accesos enviados');

        return $whatsAppUrl;
    }

    public function render(): View
    {
        $service = $this->serviceId !== null ? $this->service() : null;

        /** @var Collection<int, Manual> $manuals */
        $manuals = Manual::query()->orderBy('name')->get();

        return view('livewire.admin.send-access-modal', [
            'service' => $service,
            'manuals' => $manuals,
            'recipient' => $service === null ? '' : (collect([$service->client->email, $service->client->phone])->filter()->join(' · ') ?: 'Sin correo ni WhatsApp registrado'),
        ]);
    }

    private function service(): Service
    {
        return Service::query()->with('client')->findOrFail($this->serviceId);
    }

    private function accessBlock(Service $service): string
    {
        $lines = [];

        if (filled($service->cpanel_url) || filled($service->cpanel_user)) {
            $lines[] = 'cPanel';
            $lines[] = '• URL: '.($service->cpanel_url ?? '—');
            $lines[] = '• Usuario: '.($service->cpanel_user ?? '—');
            $lines[] = '• Contraseña: '.($service->cpanel_password ?? '—');
        }

        if (filled($service->webmail_url) || filled($service->mail_user)) {
            $lines[] = $lines === [] ? 'Webmail' : "\nWebmail";
            $lines[] = '• URL: '.($service->webmail_url ?? '—');
            $lines[] = '• Correo: '.($service->mail_user ?? '—');
            $lines[] = '• Contraseña: '.($service->mail_password ?? '—');
        }

        return $lines === [] ? '(completa los accesos del servicio antes de enviarlos)' : implode("\n", $lines);
    }
}
