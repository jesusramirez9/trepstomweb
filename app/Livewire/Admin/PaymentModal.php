<?php

namespace App\Livewire\Admin;

use App\Models\ClientUser;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use App\PaymentMethod;
use App\Services\Formato;
use App\Services\PaymentLedger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * "Registrar cobro del proyecto", "Registrar pago de renovación" y, desde el portal, "Subir voucher de pago".
 * Se abre con el evento open-payment (kind: project|service, id).
 */
class PaymentModal extends Component
{
    use WithFileUploads;

    #[Locked]
    public bool $fromPortal = false;

    public bool $open = false;

    #[Locked]
    public ?string $kind = null;

    #[Locked]
    public ?int $targetId = null;

    public string $concept = '';

    public string $amount = '';

    public string $paidAt = '';

    public string $method = 'yape';

    /**
     * @var UploadedFile|null
     */
    public $voucher = null;

    public function mount(bool $fromPortal = false): void
    {
        $this->fromPortal = $fromPortal;
    }

    #[On('open-payment')]
    public function openPayment(string $kind, int $id): void
    {
        abort_unless(in_array($kind, ['project', 'service'], true), 404);

        $target = $kind === 'project' ? Project::query()->findOrFail($id) : Service::query()->findOrFail($id);
        Gate::forUser($this->actor())->authorize('registerPayment', $target);

        $this->resetValidation();
        $this->reset('concept', 'voucher');
        $this->kind = $kind;
        $this->targetId = $id;
        $this->paidAt = today()->toDateString();
        $this->method = PaymentMethod::Yape->value;
        $this->amount = match (true) {
            $target instanceof Project => $target->balance() > 0 ? (string) (int) $target->balance() : '',
            default => (string) (int) $target->annual_amount,
        };
        $this->open = true;
    }

    public function save(PaymentLedger $ledger): void
    {
        $target = $this->target();
        Gate::forUser($this->actor())->authorize('registerPayment', $target);

        $this->validate([
            'concept' => [$target instanceof Project ? 'required' : 'nullable', 'string', 'max:120'],
            'amount' => ['required', 'numeric', 'min:1', 'max:1000000'],
            'paidAt' => ['required', 'date', 'before_or_equal:today'],
            'method' => ['required', Rule::enum(PaymentMethod::class)],
            'voucher' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,heic,pdf', 'max:8192'],
        ], [
            'voucher.required' => 'Adjunta el voucher del pago.',
        ], [
            'concept' => 'concepto',
            'amount' => 'monto',
            'paidAt' => 'fecha de pago',
            'method' => 'método',
            'voucher' => 'voucher',
        ]);

        /** @var UploadedFile $voucher */
        $voucher = $this->voucher;
        $data = [
            'amount' => (float) $this->amount,
            'paid_at' => $this->paidAt,
            'method' => PaymentMethod::from($this->method),
        ];

        if ($target instanceof Project) {
            $ledger->recordProjectPayment($target, ['concept' => trim($this->concept), ...$data], $voucher, $this->fromPortal);
            $message = $this->fromPortal ? 'Voucher enviado · Trepstom lo verificará' : 'Cobro registrado · pendiente de verificar';
        } else {
            $ledger->recordServicePayment($target, $data, $voucher, $this->fromPortal);
            $message = $this->fromPortal ? 'Voucher enviado · Trepstom lo verificará' : 'Pago registrado · pendiente de verificar';
        }

        $this->open = false;
        $this->reset('voucher');
        $this->dispatch('payment-recorded');
        $this->dispatch('admin-counters-updated');
        $this->dispatch('toast', message: $message);
    }

    public function render(): View
    {
        $target = $this->targetId !== null ? $this->target() : null;

        return view('livewire.admin.payment-modal', [
            'title' => match (true) {
                $this->fromPortal => 'Subir voucher de pago',
                $target instanceof Project => 'Registrar cobro del proyecto',
                default => 'Registrar pago de renovación',
            },
            'subtitle' => match (true) {
                $target instanceof Project => $target->name.' · '.$target->client->business_name,
                $target instanceof Service => 'Periodo: '.Formato::date($target->expires_on).' – '.Formato::date($target->expires_on->addYear()),
                default => null,
            },
            'isProject' => $target instanceof Project,
            'methods' => PaymentMethod::cases(),
        ]);
    }

    private function target(): Project|Service
    {
        return $this->kind === 'project'
            ? Project::query()->with('client')->findOrFail($this->targetId)
            : Service::query()->findOrFail($this->targetId);
    }

    private function actor(): User|ClientUser
    {
        $user = $this->fromPortal ? auth('client')->user() : auth('web')->user();
        abort_unless($user instanceof User || $user instanceof ClientUser, 403);

        return $user;
    }
}
