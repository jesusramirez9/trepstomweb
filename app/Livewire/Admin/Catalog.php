<?php

namespace App\Livewire\Admin;

use App\AdminPermission;
use App\Livewire\Concerns\RequiereMiembroDelEquipo;
use App\Models\CatalogExtra;
use App\Models\CatalogPlan;
use App\Models\Setting;
use App\ProposalIgvNote;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Precios base de las propuestas. Cada campo se guarda al salir de él;
 * las propuestas ya guardadas conservan su snapshot.
 */
#[Layout('layouts::admin')]
#[Title('Catálogo')]
class Catalog extends Component
{
    use RequiereMiembroDelEquipo;

    /**
     * @var array<int, array{name: string, description: string, price: string, items: string}>
     */
    public array $plans = [];

    /**
     * @var array<int, array{name: string, price: string}>
     */
    public array $extras = [];

    public string $hostingPrice = '';

    /**
     * Ajustes del documento de propuesta (PDF).
     *
     * @var array{showLetter: bool, igvNote: string, signerName: string, signerRole: string, yapeText: string, bankText: string}
     */
    public array $document = ['showLetter' => true, 'igvNote' => '', 'signerName' => '', 'signerRole' => '', 'yapeText' => '', 'bankText' => ''];

    public function mount(): void
    {
        $this->ensureCanManage();

        foreach (CatalogPlan::query()->orderBy('price')->get() as $plan) {
            $this->plans[$plan->id] = [
                'name' => $plan->name,
                'description' => (string) $plan->description,
                'price' => (string) (int) $plan->price,
                'items' => implode("\n", $plan->items),
            ];
        }

        $this->loadExtras();
        $this->hostingPrice = (string) (int) Setting::hostingDefaultPrice();

        $settings = Setting::proposalDocument();
        $this->document = [...$settings, 'igvNote' => $settings['igvNote']->value];
    }

    public function updated(string $property): void
    {
        $this->ensureCanManage();

        $parts = explode('.', $property);

        match ($parts[0]) {
            'plans' => $this->savePlan((int) ($parts[1] ?? 0)),
            'extras' => $this->saveExtra((int) ($parts[1] ?? 0)),
            'hostingPrice' => $this->saveHostingPrice(),
            'document' => $this->saveDocumentSetting($parts[1] ?? ''),
            default => null,
        };
    }

    public function addExtra(): void
    {
        $this->ensureCanManage();

        CatalogExtra::query()->create([
            'name' => 'Nuevo adicional',
            'price' => 0,
            'sort' => (int) CatalogExtra::query()->max('sort') + 1,
        ]);

        $this->loadExtras();
    }

    public function removeExtra(int $id): void
    {
        $this->ensureCanManage();

        CatalogExtra::query()->whereKey($id)->delete();
        $this->loadExtras();
        $this->dispatch('toast', message: 'Adicional eliminado');
    }

    public function render(): View
    {
        return view('livewire.admin.catalog');
    }

    private function savePlan(int $id): void
    {
        $plan = CatalogPlan::query()->findOrFail($id);

        $this->validate([
            "plans.{$id}.price" => ['required', 'numeric', 'min:0', 'max:1000000'],
            "plans.{$id}.description" => ['nullable', 'string', 'max:500'],
            "plans.{$id}.items" => ['required', 'string', 'max:3000'],
        ], [], [
            "plans.{$id}.description" => 'descripción',
            "plans.{$id}.price" => 'precio',
            "plans.{$id}.items" => 'incluye',
        ]);

        $plan->update([
            'description' => trim($this->plans[$id]['description']) ?: null,
            'price' => (float) $this->plans[$id]['price'],
            'items' => $this->linesOf($this->plans[$id]['items']),
        ]);

        $this->dispatch('toast', message: 'Catálogo guardado');
    }

    private function saveExtra(int $id): void
    {
        $extra = CatalogExtra::query()->findOrFail($id);

        $this->validate([
            "extras.{$id}.name" => ['required', 'string', 'max:120'],
            "extras.{$id}.price" => ['required', 'numeric', 'min:0', 'max:1000000'],
        ], [], [
            "extras.{$id}.name" => 'nombre',
            "extras.{$id}.price" => 'precio',
        ]);

        $extra->update([
            'name' => trim($this->extras[$id]['name']),
            'price' => (float) $this->extras[$id]['price'],
        ]);

        $this->dispatch('toast', message: 'Catálogo guardado');
    }

    private function saveHostingPrice(): void
    {
        $this->validate(['hostingPrice' => ['required', 'numeric', 'min:0', 'max:100000']], [], ['hostingPrice' => 'renovación anual']);

        Setting::write(Setting::HOSTING_DEFAULT_PRICE, (string) (float) $this->hostingPrice);
        $this->dispatch('toast', message: 'Catálogo guardado');
    }

    private function saveDocumentSetting(string $field): void
    {
        $rules = [
            'showLetter' => ['boolean'],
            'igvNote' => [Rule::enum(ProposalIgvNote::class)],
            'signerName' => ['required', 'string', 'max:80'],
            'signerRole' => ['required', 'string', 'max:80'],
            'yapeText' => ['required', 'string', 'max:200'],
            'bankText' => ['required', 'string', 'max:500'],
        ];

        if (! array_key_exists($field, $rules)) {
            return;
        }

        $labels = ['showLetter' => 'carta', 'igvNote' => 'nota de IGV', 'signerName' => 'firmante', 'signerRole' => 'cargo', 'yapeText' => 'Yape / Plin', 'bankText' => 'transferencia bancaria'];
        $this->validate(["document.{$field}" => $rules[$field]], [], ["document.{$field}" => $labels[$field]]);

        $keys = [
            'showLetter' => Setting::PROPOSAL_SHOW_LETTER,
            'igvNote' => Setting::PROPOSAL_IGV_NOTE,
            'signerName' => Setting::PROPOSAL_SIGNER_NAME,
            'signerRole' => Setting::PROPOSAL_SIGNER_ROLE,
            'yapeText' => Setting::PROPOSAL_YAPE_TEXT,
            'bankText' => Setting::PROPOSAL_BANK_TEXT,
        ];

        $value = $this->document[$field];
        Setting::write($keys[$field], is_bool($value) ? ($value ? '1' : '0') : trim((string) $value));

        $this->dispatch('toast', message: 'Catálogo guardado');
    }

    private function loadExtras(): void
    {
        $this->extras = [];

        foreach (CatalogExtra::query()->orderBy('sort')->get() as $extra) {
            $this->extras[$extra->id] = ['name' => $extra->name, 'price' => (string) (int) $extra->price];
        }
    }

    /**
     * @return list<string>
     */
    private function linesOf(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', $text) ?: []), fn (string $line): bool => $line !== ''));
    }

    private function ensureCanManage(): void
    {
        $this->ensurePermission(AdminPermission::PropuestasGestionar);
    }
}
