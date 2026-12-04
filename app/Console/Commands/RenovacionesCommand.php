<?php

namespace App\Console\Commands;

use App\Mail\ResumenRenovaciones;
use App\Models\Service;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * Resumen diario para el equipo: dominios que vencen en 30, 15, 7 o 1 día, y los vencidos.
 * Nunca escribe a los clientes; el aviso al cliente se envía a mano con "Alertar".
 */
#[Signature('trepstom:renovaciones')]
#[Description('Envía al equipo el resumen de renovaciones de dominio y hosting')]
class RenovacionesCommand extends Command
{
    public const array MILESTONES = [30, 15, 7, 1];

    public function handle(): int
    {
        $services = Service::query()->with('client')->orderBy('expires_on')->get();

        $upcoming = $services->filter(fn (Service $service): bool => in_array($service->daysLeft(), self::MILESTONES, true))->values();
        $expired = $services->filter(fn (Service $service): bool => $service->daysLeft() < 0)->values();

        if ($upcoming->isEmpty() && $expired->isEmpty()) {
            $this->info('Sin renovaciones que avisar hoy.');

            return self::SUCCESS;
        }

        Mail::to((string) config('trepstom.email_avisos'))->send(new ResumenRenovaciones($upcoming, $expired));

        $this->info("Resumen enviado: {$upcoming->count()} por vencer y {$expired->count()} vencidos.");

        return self::SUCCESS;
    }
}
