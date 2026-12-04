<?php

namespace App\Livewire\Forms;

use App\ClientStatus;
use App\Models\Client;
use App\Rubro;
use Illuminate\Validation\Rule;
use Livewire\Form;

/**
 * Modal "Propuesta rápida": prospecto solo con nombre, negocio y rubro.
 */
class QuickProspectForm extends Form
{
    public string $contact_name = '';

    public string $business_name = '';

    public string $rubro = 'gimnasio';

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'contact_name' => ['required', 'string', 'max:120'],
            'business_name' => ['required', 'string', 'max:160'],
            'rubro' => ['required', Rule::enum(Rubro::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return ['contact_name' => 'nombre', 'business_name' => 'negocio'];
    }

    public function store(): Client
    {
        $this->validate();

        return Client::query()->create([
            'contact_name' => trim($this->contact_name),
            'business_name' => trim($this->business_name),
            'rubro' => $this->rubro,
            'status' => ClientStatus::Prospecto,
        ]);
    }
}
