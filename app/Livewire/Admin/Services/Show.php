<?php

namespace App\Livewire\Admin\Services;

use App\Models\Service;
use App\Models\User;
use App\Services\ActivityRecorder;
use App\Services\Formato;
use App\Services\PaymentLedger;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Detalle de un dominio: vencimiento, alertas, accesos (cPanel y webmail) y pagos por año.
 * Las contraseñas no viajan al navegador hasta que se pulsa "Mostrar contraseñas" (queda en la auditoría).
 */
#[Layout('layouts::admin')]
class Show extends Component
{
    private const array ACCESS_FIELDS = ['cpanel_url', 'cpanel_user', 'cpanel_password', 'webmail_url', 'mail_user', 'mail_password'];

    private const array PASSWORD_FIELDS = ['cpanel_password', 'mail_password'];

    public Service $service;

    #[Locked]
    public bool $showPasswords = false;

    /**
     * @var array<string, string>
     */
    public array $access = [];

    public function mount(Service $service): void
    {
        $this->authorize('view', $service);

        $this->service = $service;

        foreach (self::ACCESS_FIELDS as $field) {
            $this->access[$field] = in_array($field, self::PASSWORD_FIELDS, true) ? '' : (string) $service->{$field};
        }
    }

    public function togglePasswords(ActivityRecorder $activity): void
    {
        $this->authorize('viewPasswords', $this->service);

        $this->showPasswords = ! $this->showPasswords;

        foreach (self::PASSWORD_FIELDS as $field) {
            $this->access[$field] = $this->showPasswords ? (string) $this->service->{$field} : '';
        }

        if ($this->showPasswords) {
            $activity->audit('contrasenas.ver', $this->service, 'Vio las contraseñas de '.$this->service->domain);
        }
    }

    /**
     * Guarda el campo de acceso al salir de él. Una contraseña oculta y vacía significa "sin cambios".
     */
    public function updatedAccess(mixed $value, string $field): void
    {
        $this->authorize('viewPasswords', $this->service);
        abort_unless(in_array($field, self::ACCESS_FIELDS, true), 404);

        $isPassword = in_array($field, self::PASSWORD_FIELDS, true);

        if ($isPassword && ! $this->showPasswords && blank($value)) {
            return;
        }

        $this->validate([
            "access.{$field}" => str_ends_with($field, '_url') ? ['nullable', 'url:http,https', 'max:255'] : ['nullable', 'string', 'max:255'],
        ], [], ["access.{$field}" => 'dato de acceso']);

        $this->service->update([$field => filled($value) ? trim((string) $value) : null]);

        if ($isPassword) {
            app(ActivityRecorder::class)->audit('contrasenas.editar', $this->service, 'Cambió una contraseña de '.$this->service->domain);

            if (! $this->showPasswords) {
                $this->access[$field] = '';
            }
        }

        $this->dispatch('toast', message: 'Accesos guardados');
    }

    public function alertClient(): void
    {
        $this->authorize('view', $this->service);
        $this->dispatch('open-message', kind: 'renovacion', id: $this->service->id);
    }

    public function registerPayment(): void
    {
        $this->authorize('registerPayment', $this->service);
        $this->dispatch('open-payment', kind: 'service', id: $this->service->id);
    }

    public function sendAccess(): void
    {
        $this->authorize('sendAccess', $this->service);
        $this->dispatch('open-access', id: $this->service->id);
    }

    public function verify(int $paymentId, PaymentLedger $ledger): void
    {
        $this->authorize('verifyPayment', $this->service);

        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        $expires = $ledger->verifyServicePayment($this->service->payments()->findOrFail($paymentId), $user);
        $this->service->refresh();

        $this->dispatch('admin-counters-updated');
        $this->dispatch('toast', message: 'Pago verificado · vence el '.Formato::date($expires));
    }

    #[On('payment-recorded')]
    #[On('message-sent')]
    #[On('access-sent')]
    public function refreshService(): void
    {
        $this->service->refresh();
    }

    public function render(): View
    {
        $this->service->load(['client', 'payments', 'alerts', 'accessDeliveries']);

        return view('livewire.admin.services.show', [
            'canPasswords' => auth()->user()?->can('viewPasswords', $this->service) ?? false,
            'canVerify' => auth()->user()?->can('verifyPayment', $this->service) ?? false,
            'lastDelivery' => $this->service->accessDeliveries->first(),
        ])->title($this->service->domain);
    }
}
