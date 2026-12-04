<?php

namespace App\Services;

use App\InquirySource;
use App\InquiryStatus;
use App\Models\Cita;
use App\Models\Inquiry;
use App\Rubro;

/**
 * Registra en la bandeja de Consultas lo que llega desde los formularios de la landing.
 */
class InquiryIntake
{
    /**
     * @param  array{nombre: string, empresa: ?string, email: string, telefono: ?string, rubro: ?string, mensaje: ?string, plan: ?string}  $data
     */
    public function fromQuote(array $data, ?string $ip): Inquiry
    {
        return Inquiry::query()->create([
            'source' => InquirySource::Formulario,
            'name' => $data['nombre'],
            'business_name' => $data['empresa'] ?: null,
            'email' => $data['email'],
            'phone' => $this->phone($data['telefono']),
            'rubro' => Rubro::fromLabel($data['rubro']),
            'message' => $data['mensaje'] ?: null,
            'meta' => array_filter([
                'plan' => $data['plan'],
                'rubro_indicado' => $data['rubro'],
                'ip' => $ip,
            ]),
            'status' => InquiryStatus::Nueva,
            'received_at' => now(),
        ]);
    }

    /**
     * @param  array{personas: int, horas_por_semana: int, costo_hora: int, horas_al_mes: int, ahorro_anual: int}  $savings
     */
    public function fromCalculator(string $email, array $savings, ?string $ip): Inquiry
    {
        return Inquiry::query()->create([
            'source' => InquirySource::Calculadora,
            'name' => $email,
            'email' => $email,
            'message' => sprintf(
                'Calculó su ahorro: %d personas, %d horas por semana a S/ %d la hora. Podría ahorrar %d horas al mes, unos %s al año.',
                $savings['personas'],
                $savings['horas_por_semana'],
                $savings['costo_hora'],
                $savings['horas_al_mes'],
                Formato::money($savings['ahorro_anual']),
            ),
            'meta' => [...$savings, 'ip' => $ip],
            'status' => InquiryStatus::Nueva,
            'received_at' => now(),
        ]);
    }

    /**
     * Una reprogramación actualiza la consulta de esa cita en vez de crear otra.
     */
    public function fromBooking(Cita $cita, string $fechaLarga): Inquiry
    {
        $isEmail = filter_var($cita->contacto, FILTER_VALIDATE_EMAIL) !== false;

        $inquiry = Inquiry::query()->where('source', InquirySource::Agenda)->where('meta->cita_id', $cita->id)->first()
            ?? new Inquiry(['source' => InquirySource::Agenda, 'status' => InquiryStatus::Nueva, 'received_at' => now()]);

        $inquiry->fill([
            'name' => $cita->nombre,
            'email' => $isEmail ? $cita->contacto : null,
            'phone' => $isEmail ? null : $this->phone($cita->contacto),
            'message' => 'Reservó un diagnóstico gratuito para el '.$fechaLarga.' a las '.$cita->hora.'.',
            'meta' => ['cita_id' => $cita->id, 'fecha' => $cita->fecha->toDateString(), 'hora' => $cita->hora],
        ])->save();

        return $inquiry;
    }

    private function phone(?string $phone): ?string
    {
        return filled($phone) ? mb_substr(trim((string) $phone), 0, 30) : null;
    }
}
