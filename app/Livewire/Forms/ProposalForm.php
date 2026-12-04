<?php

namespace App\Livewire\Forms;

use App\Models\CatalogPlan;
use App\Models\Client;
use App\Models\Proposal;
use App\Models\Setting;
use App\ProposalStatus;
use App\Rubro;
use App\Services\ProposalCalculator;
use App\Services\ProposalNumber;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Form;

/**
 * Editor de propuesta. El precio, nombre e ítems del plan se copian (snapshot)
 * al elegirlo, para que los cambios del catálogo no alteren propuestas guardadas.
 */
class ProposalForm extends Form
{
    public string $plan_key = '';

    public string $plan_name = '';

    public float $plan_price = 0;

    /**
     * @var list<string>
     */
    public array $plan_items = [];

    /**
     * @var list<array{description: string, amount: string}>
     */
    public array $items = [];

    public bool $include_hosting = true;

    public string $hosting_amount = '';

    public string $discount_percent = '0';

    public string $validity_days = '15';

    public string $notes = '';

    public function prefillFor(Client $client): void
    {
        $defaultPlan = $client->rubro === Rubro::Ecommerce ? 'tienda' : 'gestion';
        $this->selectPlan(CatalogPlan::query()->where('key', $defaultPlan)->first() ?? CatalogPlan::query()->firstOrFail());
        $this->hosting_amount = (string) (int) Setting::hostingDefaultPrice();
        $this->notes = '50% de adelanto para iniciar y 50% a la entrega.';
    }

    public function fillFrom(Proposal $proposal): void
    {
        $this->plan_key = $proposal->plan_key;
        $this->plan_name = $proposal->plan_name;
        $this->plan_price = $proposal->plan_price;
        $this->plan_items = $proposal->plan_items;
        $this->items = array_values($proposal->items->map(fn ($item): array => [
            'description' => $item->description,
            'amount' => (string) (int) $item->amount,
        ])->all());
        $this->include_hosting = $proposal->include_hosting;
        $this->hosting_amount = $proposal->hosting_amount !== null ? (string) (int) $proposal->hosting_amount : '';
        $this->discount_percent = (string) (float) $proposal->discount_percent;
        $this->validity_days = (string) $proposal->validity_days;
        $this->notes = (string) $proposal->notes;
    }

    public function selectPlan(CatalogPlan $plan): void
    {
        $this->plan_key = $plan->key;
        $this->plan_name = $plan->name;
        $this->plan_price = $plan->price;
        $this->plan_items = $plan->items;
    }

    public function addItem(string $description = '', string $amount = ''): void
    {
        $this->items[] = ['description' => $description, 'amount' => $amount];
    }

    public function removeItem(int $index): void
    {
        $this->items = array_values(array_filter($this->items, fn (int $key): bool => $key !== $index, ARRAY_FILTER_USE_KEY));
    }

    public function discount(): float
    {
        return ProposalCalculator::number($this->discount_percent);
    }

    public function hostingAmount(): ?float
    {
        return trim($this->hosting_amount) === '' ? null : ProposalCalculator::number($this->hosting_amount);
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'plan_key' => ['required', Rule::exists('catalog_plans', 'key')],
            'items' => ['array', 'max:30'],
            'items.*.description' => ['required', 'string', 'max:190'],
            'items.*.amount' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'include_hosting' => ['boolean'],
            'hosting_amount' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'discount_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'validity_days' => ['required', 'integer', 'min:1', 'max:365'],
            'notes' => ['nullable', 'string', 'max:3000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'plan_key' => 'plan',
            'items.*.description' => 'descripción',
            'items.*.amount' => 'monto',
            'hosting_amount' => 'monto anual',
            'discount_percent' => 'descuento',
            'validity_days' => 'validez',
            'notes' => 'notas',
        ];
    }

    /**
     * Guarda la propuesta (nueva o existente) con sus ítems.
     */
    public function store(Client $client, ?Proposal $proposal): Proposal
    {
        $this->validate();

        return DB::transaction(function () use ($client, $proposal): Proposal {
            $attributes = [
                'plan_key' => $this->plan_key,
                'plan_name' => $this->plan_name,
                'plan_price' => $this->plan_price,
                'plan_items' => $this->plan_items,
                'discount_percent' => $this->discount(),
                'validity_days' => (int) $this->validity_days,
                'include_hosting' => $this->include_hosting,
                'hosting_amount' => $this->include_hosting ? $this->hostingAmount() : null,
                'notes' => filled($this->notes) ? trim($this->notes) : null,
            ];

            if ($proposal === null) {
                $proposal = $client->proposals()->create($attributes + [
                    'number' => app(ProposalNumber::class)->next(),
                    'status' => ProposalStatus::Borrador,
                ]);
            } else {
                $proposal->update($attributes);
                $proposal->items()->delete();
            }

            foreach ($this->items as $sort => $item) {
                $proposal->items()->create([
                    'description' => trim($item['description']),
                    'amount' => (float) $item['amount'],
                    'sort' => $sort,
                ]);
            }

            return $proposal->load('items');
        });
    }
}
