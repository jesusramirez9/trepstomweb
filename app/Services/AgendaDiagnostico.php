<?php

namespace App\Services;

use App\Models\Cita;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class AgendaDiagnostico
{
    /**
     * Próximos días hábiles (lunes a viernes) a partir de mañana, en hora de Lima.
     *
     * @return Collection<int, CarbonImmutable>
     */
    public function dias(): Collection
    {
        $dias = collect();
        $dia = CarbonImmutable::now(config('landing.zona_horaria'))->settings(['locale' => 'es'])->startOfDay();

        while ($dias->count() < config('landing.agenda.dias_habiles')) {
            $dia = $dia->addDay();

            if ($dia->isWeekday()) {
                $dias->push($dia);
            }
        }

        return $dias;
    }

    /**
     * Días para el selector, con sus etiquetas en español.
     *
     * @return list<array{fecha: string, dia_semana: string, numero: string, mes: string}>
     */
    public function opcionesDeDias(): array
    {
        return array_values($this->dias()
            ->map(fn (CarbonImmutable $dia): array => [
                'fecha' => $dia->toDateString(),
                'dia_semana' => rtrim($dia->isoFormat('ddd'), '.'),
                'numero' => $dia->format('j'),
                'mes' => rtrim($dia->isoFormat('MMM'), '.'),
            ])
            ->all());
    }

    /**
     * @return list<string>
     */
    public function horas(): array
    {
        return config('landing.agenda.horas');
    }

    /**
     * Horas ya reservadas en una fecha.
     *
     * @return list<string>
     */
    public function horasOcupadas(string $fecha, ?int $exceptoCitaId = null): array
    {
        return array_values(Cita::query()
            ->activas()
            ->whereDate('fecha', $fecha)
            ->when($exceptoCitaId, fn ($query) => $query->whereKeyNot($exceptoCitaId))
            ->get(['hora'])
            ->map(fn (Cita $cita): string => $cita->hora)
            ->all());
    }

    public function estaDisponible(string $fecha, string $hora, ?int $exceptoCitaId = null): bool
    {
        return in_array($fecha, $this->dias()->map->toDateString()->all(), true)
            && in_array($hora, $this->horas(), true)
            && ! in_array($hora, $this->horasOcupadas($fecha, $exceptoCitaId), true);
    }

    /**
     * Fecha larga en español, p. ej. "lunes, 7 de diciembre".
     */
    public function fechaLarga(string $fecha): string
    {
        return CarbonImmutable::parse($fecha, config('landing.zona_horaria'))
            ->settings(['locale' => 'es'])
            ->isoFormat('dddd, D [de] MMMM');
    }
}
