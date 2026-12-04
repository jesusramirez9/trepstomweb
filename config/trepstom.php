<?php

/*
|--------------------------------------------------------------------------
| Panel de administración y portal de Trepstom
|--------------------------------------------------------------------------
*/

return [

    /*
    | Remitente de los correos del panel (propuestas, alertas, accesos, invitaciones).
    */
    'remitente' => [
        'address' => env('TREPSTOM_MAIL_FROM', 'atencion@trepstom.com'),
        'name' => env('TREPSTOM_MAIL_FROM_NAME', 'Trepstom'),
    ],

    /*
    | Buzón que recibe los avisos internos (resumen diario de renovaciones).
    */
    'email_avisos' => env('TREPSTOM_EMAIL_AVISOS', 'atencion@trepstom.com'),

    'whatsapp' => '51998905385',

    'whatsapp_visible' => '+51 998 905 385',

];
