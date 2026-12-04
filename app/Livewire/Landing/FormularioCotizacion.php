<?php

namespace App\Livewire\Landing;

use App\LeadOrigen;
use App\Livewire\Concerns\LimitaIntentos;
use App\Mail\NuevoLead;
use App\Models\Lead;
use App\Services\NotificadorLanding;
use App\Services\Recaptcha;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;

class FormularioCotizacion extends Component
{
    use LimitaIntentos;

    public string $nombre = '';

    public string $empresa = '';

    public string $email = '';

    public string $telefono = '';

    public ?string $rubro = null;

    public string $mensaje = '';

    public ?string $plan = null;

    public string $captcha = '';

    public bool $enviado = false;

    /**
     * Al elegir un plan en la sección "Planes" se preselecciona su rubro.
     */
    #[On('plan-elegido')]
    public function elegirPlan(string $rubro, ?string $plan = null): void
    {
        $this->enviado = false;
        $this->rubro = in_array($rubro, $this->rubros(), true) ? $rubro : null;
        $this->plan = in_array($plan, $this->nombresDePlanes(), true) ? $plan : null;
    }

    public function updatedCaptcha(): void
    {
        $this->resetErrorBag('captcha');
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'empresa' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'rubro' => ['nullable', Rule::in($this->rubros())],
            'mensaje' => ['nullable', 'string', 'max:3000'],
            'plan' => ['nullable', Rule::in($this->nombresDePlanes())],
            'captcha' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'nombre.required' => 'Escribe tu nombre.',
            'email.required' => 'Escribe tu correo.',
            'email.email' => 'Revisa que el correo esté bien escrito.',
            'captcha.required' => 'Confirma que no eres un robot para enviar el formulario.',
        ];
    }

    public function enviar(Recaptcha $recaptcha, NotificadorLanding $notificador): void
    {
        $this->validate();

        if ($this->superoLimiteDeIntentos('cotizacion', 'captcha')) {
            return;
        }

        if (! $recaptcha->verificar($this->captcha, request()->ip())) {
            $this->captcha = '';
            $this->dispatch('recaptcha-reset');
            $this->addError('captcha', 'No pudimos verificar el captcha. Inténtalo de nuevo.');

            return;
        }

        $lead = Lead::create([
            'origen' => LeadOrigen::Cotizacion,
            'nombre' => $this->nombre,
            'empresa' => $this->empresa ?: null,
            'email' => $this->email,
            'telefono' => $this->telefono ?: null,
            'rubro' => $this->rubro,
            'mensaje' => $this->mensaje ?: null,
            'plan' => $this->plan,
            'ip' => request()->ip(),
        ]);

        $notificador->enviar(new NuevoLead($lead));

        $this->reset('nombre', 'empresa', 'email', 'telefono', 'rubro', 'mensaje', 'plan', 'captcha');
        $this->enviado = true;
    }

    public function nuevaSolicitud(): void
    {
        $this->enviado = false;
    }

    public function render(): View
    {
        return view('livewire.landing.formulario-cotizacion', [
            'rubros' => $this->rubros(),
            'recaptchaSiteKey' => config('services.recaptcha.site_key'),
        ]);
    }

    /**
     * @return list<string>
     */
    private function rubros(): array
    {
        return config('landing.rubros');
    }

    /**
     * @return list<string>
     */
    private function nombresDePlanes(): array
    {
        return array_column(config('landing.planes'), 'nombre');
    }
}
