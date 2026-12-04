<?php

namespace App\Livewire\Landing;

use App\LeadOrigen;
use App\Livewire\Concerns\LimitaIntentos;
use App\Mail\NuevoLead;
use App\Models\Lead;
use App\Services\NotificadorLanding;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class CalculadoraAhorro extends Component
{
    use LimitaIntentos;

    /** Porcentaje del trabajo manual que se asume automatizable. */
    public const PORCENTAJE_AUTOMATIZABLE = 0.6;

    public const SEMANAS_POR_MES = 4.33;

    public int $personas = 3;

    public int $horas = 10;

    public int $costoHora = 15;

    public string $email = '';

    public bool $desbloqueado = false;

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'personas' => ['required', 'integer', 'between:1,20'],
            'horas' => ['required', 'integer', 'between:1,40'],
            'costoHora' => ['required', 'integer', 'between:5,80'],
            'email' => ['required', 'email', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'email.required' => 'Escribe tu correo para ver tu ahorro.',
            'email.email' => 'Revisa que el correo esté bien escrito.',
        ];
    }

    public function horasAlMes(): int
    {
        return (int) round($this->personas * $this->horas * self::SEMANAS_POR_MES * self::PORCENTAJE_AUTOMATIZABLE);
    }

    public function ahorroAnual(): int
    {
        return $this->horasAlMes() * 12 * $this->costoHora;
    }

    public function desbloquear(NotificadorLanding $notificador): void
    {
        $this->validate();

        if ($this->superoLimiteDeIntentos('calculadora', 'email')) {
            return;
        }

        $lead = Lead::create([
            'origen' => LeadOrigen::Calculadora,
            'email' => $this->email,
            'ip' => request()->ip(),
            'meta' => [
                'personas' => $this->personas,
                'horas_por_semana' => $this->horas,
                'costo_hora' => $this->costoHora,
                'horas_al_mes' => $this->horasAlMes(),
                'ahorro_anual' => $this->ahorroAnual(),
            ],
        ]);

        $notificador->enviar(new NuevoLead($lead));

        $this->desbloqueado = true;
    }

    public function render(): View
    {
        return view('livewire.landing.calculadora-ahorro', [
            'semanasPorMes' => self::SEMANAS_POR_MES,
            'porcentajeAutomatizable' => self::PORCENTAJE_AUTOMATIZABLE,
            'horasAlMes' => number_format($this->horasAlMes()),
            'ahorroAnual' => number_format($this->ahorroAnual()),
        ]);
    }
}
