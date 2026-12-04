<?php

namespace App\Livewire\Landing;

use App\CitaEstado;
use App\Livewire\Concerns\LimitaIntentos;
use App\Mail\NuevaCita;
use App\Models\Cita;
use App\Services\AgendaDiagnostico;
use App\Services\InquiryIntake;
use App\Services\NotificadorLanding;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * @property-read list<array{fecha: string, dia_semana: string, numero: string, mes: string}> $dias
 * @property-read list<string> $horas
 * @property-read list<string> $horasOcupadas
 * @property-read list<array{hora: string, ocupada: bool}> $opcionesDeHora
 */
class AgendarDiagnostico extends Component
{
    use LimitaIntentos;

    public ?string $fecha = null;

    public ?string $hora = null;

    public string $nombre = '';

    public string $contacto = '';

    public bool $reservado = false;

    /** Cita creada en esta sesión: al "Cambiar fecha" se reprograma en lugar de duplicarla. */
    #[Locked]
    public ?int $citaId = null;

    /**
     * @return list<array{fecha: string, dia_semana: string, numero: string, mes: string}>
     */
    #[Computed]
    public function dias(): array
    {
        return app(AgendaDiagnostico::class)->opcionesDeDias();
    }

    /**
     * @return list<string>
     */
    #[Computed]
    public function horas(): array
    {
        return app(AgendaDiagnostico::class)->horas();
    }

    /**
     * @return list<string>
     */
    #[Computed]
    public function horasOcupadas(): array
    {
        if ($this->fecha === null) {
            return [];
        }

        return app(AgendaDiagnostico::class)->horasOcupadas($this->fecha, $this->citaId);
    }

    /**
     * Horas para el selector, marcando las que ya están reservadas en la fecha elegida.
     *
     * @return list<array{hora: string, ocupada: bool}>
     */
    #[Computed]
    public function opcionesDeHora(): array
    {
        return array_map(fn (string $hora): array => [
            'hora' => $hora,
            'ocupada' => in_array($hora, $this->horasOcupadas, true),
        ], $this->horas);
    }

    public function updatedFecha(): void
    {
        $this->resetErrorBag(['fecha', 'hora']);

        if (in_array($this->hora, $this->horasOcupadas, true)) {
            $this->hora = null;
        }
    }

    public function updatedHora(): void
    {
        $this->resetErrorBag(['fecha', 'hora']);
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'fecha' => ['required', Rule::in(array_column($this->dias, 'fecha'))],
            'hora' => ['required', Rule::in($this->horas)],
            'nombre' => ['required', 'string', 'max:120'],
            'contacto' => ['required', 'string', 'max:160'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'fecha.required' => 'Elige un día y una hora para reservar.',
            'fecha.in' => 'Elige un día y una hora para reservar.',
            'hora.required' => 'Elige un día y una hora para reservar.',
            'hora.in' => 'Elige un día y una hora para reservar.',
            'nombre.required' => 'Escribe tu nombre.',
            'contacto.required' => 'Déjanos tu WhatsApp o correo para enviarte el enlace.',
        ];
    }

    public function reservar(AgendaDiagnostico $agenda, NotificadorLanding $notificador, InquiryIntake $intake): void
    {
        $this->validate();

        if ($this->superoLimiteDeIntentos('agenda', 'hora')) {
            return;
        }

        $cita = DB::transaction(function () use ($agenda): ?Cita {
            if (! $agenda->estaDisponible($this->fecha, $this->hora, $this->citaId)) {
                return null;
            }

            $datos = [
                'nombre' => $this->nombre,
                'contacto' => $this->contacto,
                'fecha' => $this->fecha,
                'hora' => $this->hora,
                'ip' => request()->ip(),
            ];

            $cita = $this->citaId ? Cita::find($this->citaId) : null;

            if ($cita) {
                $cita->update($datos);

                return $cita;
            }

            return Cita::create([...$datos, 'estado' => CitaEstado::Pendiente]);
        });

        if ($cita === null) {
            unset($this->horasOcupadas, $this->opcionesDeHora);
            $this->hora = null;
            $this->addError('hora', 'Ese horario acaba de ser reservado. Elige otra hora.');

            return;
        }

        $intake->fromBooking($cita, $agenda->fechaLarga($cita->fecha->toDateString()));

        $notificador->enviar(new NuevaCita($cita, esReprogramacion: $this->citaId !== null));

        $this->citaId = $cita->id;
        $this->reservado = true;
    }

    public function cambiarFecha(): void
    {
        $this->reservado = false;
    }

    public function render(AgendaDiagnostico $agenda): View
    {
        $fechaLarga = $this->fecha !== null ? $agenda->fechaLarga($this->fecha) : null;

        return view('livewire.landing.agendar-diagnostico', [
            'dias' => $this->dias,
            'opcionesDeHora' => $this->opcionesDeHora,
            'fechaLarga' => $fechaLarga,
            'etiquetaBoton' => $fechaLarga !== null && $this->hora !== null
                ? "Reservar {$fechaLarga} · {$this->hora}"
                : 'Reservar reunión',
            'errorDeHorario' => $this->getErrorBag()->first('hora') ?: $this->getErrorBag()->first('fecha'),
        ]);
    }
}
