<?php

namespace Database\Seeders;

use App\Models\MessageTemplate;
use Illuminate\Database\Seeder;

class MessageTemplateSeeder extends Seeder
{
    /**
     * Textos de las plantillas tal como aparecen en el prototipo.
     * Solo crea las que faltan para no pisar las editadas.
     */
    public function run(): void
    {
        $templates = [
            'renovacion' => [
                'Alerta de renovación',
                'Dominio y hosting › Alertar',
                ['nombre', 'negocio', 'dominio', 'vence', 'monto'],
                "Hola {nombre}, te saluda Trepstom. Te recordamos que el servicio de dominio y hosting de {dominio} vence el {vence}. El monto de renovación anual es {monto}.\n\nUna vez realizado el pago, envíanos tu voucher por este medio o a atencion@trepstom.com para registrar tu renovación.\n\nGracias.",
            ],
            'accesos' => [
                'Envío de accesos',
                'Dominio y hosting › Enviar accesos',
                ['nombre', 'negocio', 'dominio', 'servicio', 'accesos'],
                "Hola {nombre}, tu servicio de {servicio} para {dominio} ya está activo. Estos son tus accesos de administración:\n\n{accesos}\n\nTe recomendamos cambiar las contraseñas en tu primer ingreso. Te enviamos los manuales de uso adjuntos.\n\nCualquier duda, escríbenos al +51 998 905 385 o a atencion@trepstom.com.\nTrepstom",
            ],
            'seguimiento' => [
                'Recordatorio de propuesta',
                'Propuestas sin respuesta en 5 días',
                ['nombre', 'negocio', 'propuesta'],
                "Hola {nombre}, ¿pudiste revisar la propuesta {propuesta} que preparamos para {negocio}? Si tienes dudas o quieres ajustar algo, coordinamos una llamada corta.\n\nTrepstom",
            ],
            'bienvenida' => [
                'Bienvenida al proyecto',
                'Proyectos › Enviar bienvenida',
                ['nombre', 'negocio', 'proyecto'],
                "Hola {nombre}, gracias por confiar en Trepstom. Ya iniciamos el proyecto {proyecto} para {negocio} y te mantendremos al tanto de cada avance.\n\nTrepstom",
            ],
            'cobranza' => [
                'Cobranza de saldo',
                'Proyectos › Cobrar saldo',
                ['nombre', 'negocio', 'proyecto', 'saldo'],
                "Hola {nombre}, te escribimos por el proyecto {proyecto} de {negocio}. El saldo pendiente es {saldo}. Cuando realices el pago, envíanos tu voucher por este medio para registrarlo.\n\nGracias, Trepstom",
            ],
            'portal' => [
                'Invitación al portal',
                'Ficha del cliente › Invitar al portal',
                ['nombre', 'negocio', 'enlace', 'correo'],
                "Hola {nombre}, ya puedes revisar las propuestas, pagos, accesos y fechas de renovación de {negocio} en tu portal de Trepstom: {enlace}\n\nIngresa con tu correo {correo}. Desde ahí también puedes subir tus vouchers de pago.\n\nTrepstom",
            ],
        ];

        foreach ($templates as $key => [$name, $usedIn, $variables, $body]) {
            MessageTemplate::query()->firstOrCreate(
                ['key' => $key],
                ['name' => $name, 'used_in' => $usedIn, 'variables' => $variables, 'body' => $body],
            );
        }
    }
}
