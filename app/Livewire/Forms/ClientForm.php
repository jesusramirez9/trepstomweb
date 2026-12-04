<?php

namespace App\Livewire\Forms;

use App\ClientStatus;
use App\Models\Client;
use App\Models\Setting;
use App\Rubro;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Form;

/**
 * Modal "Nuevo cliente": contacto (correo y WhatsApp opcionales) y, obligatoriamente, su dominio y hosting.
 */
class ClientForm extends Form
{
    public string $contact_name = '';

    public string $business_name = '';

    public string $email = '';

    public string $phone = '';

    public string $rubro = 'gimnasio';

    public string $domain = '';

    public string $type = 'dominio_hosting';

    public string $expires_on = '';

    public string $annual_amount = '';

    public function prefill(): void
    {
        $this->reset();
        $this->resetValidation();
        $this->expires_on = today()->addYear()->toDateString();
        $this->annual_amount = (string) (int) Setting::hostingDefaultPrice();
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'contact_name' => ['required', 'string', 'max:120'],
            'business_name' => ['required', 'string', 'max:160'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\s-]{6,}$/'],
            'rubro' => ['required', Rule::enum(Rubro::class)],
            ...ServiceForm::serviceRules(),
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'contact_name' => 'nombre',
            'business_name' => 'negocio',
            'email' => 'correo',
            'phone' => 'WhatsApp',
            ...ServiceForm::serviceAttributes(),
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return ['domain.regex' => 'Escribe el dominio sin https://, por ejemplo minegocio.pe.'];
    }

    public function store(): Client
    {
        $this->validate();

        return DB::transaction(function (): Client {
            $client = Client::query()->create([
                'contact_name' => trim($this->contact_name),
                'business_name' => trim($this->business_name),
                'email' => filled($this->email) ? mb_strtolower(trim($this->email)) : null,
                'phone' => filled($this->phone) ? trim($this->phone) : null,
                'rubro' => $this->rubro,
                'status' => ClientStatus::Activo,
            ]);

            $client->services()->create([
                'domain' => mb_strtolower(trim($this->domain)),
                'type' => $this->type,
                'expires_on' => $this->expires_on,
                'annual_amount' => (float) $this->annual_amount,
            ]);

            return $client;
        });
    }
}
