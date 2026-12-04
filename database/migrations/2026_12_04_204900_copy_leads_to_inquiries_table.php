<?php

use App\Rubro;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * La landing ahora escribe en `inquiries`; los leads existentes se copian para que aparezcan en Consultas.
 * La tabla `leads` se conserva sin uso.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('leads')->orderBy('id')->each(function (object $lead): void {
            $meta = json_decode((string) ($lead->meta ?? 'null'), true);

            DB::table('inquiries')->insert([
                'name' => $lead->nombre ?: $lead->email,
                'business_name' => $lead->empresa,
                'email' => $lead->email,
                'phone' => $lead->telefono !== null ? mb_substr($lead->telefono, 0, 30) : null,
                'rubro' => Rubro::fromLabel($lead->rubro)?->value,
                'source' => $lead->origen === 'calculadora' ? 'calculadora' : 'formulario',
                'message' => $lead->mensaje,
                'meta' => json_encode(array_filter([
                    ...(is_array($meta) ? $meta : []),
                    'plan' => $lead->plan,
                    'rubro_indicado' => $lead->rubro,
                    'ip' => $lead->ip,
                    'lead_id' => $lead->id,
                ])),
                'status' => 'nueva',
                'received_at' => $lead->created_at ?? now(),
                'created_at' => $lead->created_at ?? now(),
                'updated_at' => now(),
            ]);
        });
    }

    public function down(): void
    {
        DB::table('inquiries')->whereNotNull('meta->lead_id')->delete();
    }
};
