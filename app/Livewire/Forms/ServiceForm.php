<?php

namespace App\Livewire\Forms;

use App\Models\Client;
use App\Models\Service;
use App\Models\Setting;
use App\ServiceType;
use Illuminate\Validation\Rule;
use Livewire\Form;

/**
 * Dominio y hosting que se asigna a un cliente (modal "Asignar dominio" y "Nuevo cliente").
 */
class ServiceForm extends Form
{
    public string $domain = '';

    public string $type = 'dominio_hosting';

    public string $expires_on = '';

    public string $annual_amount = '';

    /**
     * Valores iniciales: vence en un año y el monto anual del catálogo.
     */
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
    public static function serviceRules(string $prefix = ''): array
    {
        return [
            $prefix.'domain' => ['required', 'string', 'max:190', 'regex:/^(?!https?:\/\/)[a-z0-9-]+(\.[a-z0-9-]+)+$/i'],
            $prefix.'type' => ['required', Rule::enum(ServiceType::class)],
            $prefix.'expires_on' => ['required', 'date'],
            $prefix.'annual_amount' => ['required', 'numeric', 'min:0', 'max:100000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function serviceAttributes(string $prefix = ''): array
    {
        return [
            $prefix.'domain' => 'dominio',
            $prefix.'type' => 'servicio',
            $prefix.'expires_on' => 'vencimiento',
            $prefix.'annual_amount' => 'monto anual',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return self::serviceRules();
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return self::serviceAttributes();
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return ['domain.regex' => 'Escribe el dominio sin https://, por ejemplo minegocio.pe.'];
    }

    public function store(Client $client): Service
    {
        $this->validate();

        return $client->services()->create([
            'domain' => mb_strtolower(trim($this->domain)),
            'type' => $this->type,
            'expires_on' => $this->expires_on,
            'annual_amount' => (float) $this->annual_amount,
        ]);
    }
}
