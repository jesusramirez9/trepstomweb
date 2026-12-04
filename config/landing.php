<?php

/*
|--------------------------------------------------------------------------
| Landing page de Trepstom
|--------------------------------------------------------------------------
|
| Textos y datos editables de la landing (servicios, flujos del slider,
| planes, preguntas frecuentes, etc.).
|
*/

return [

    'mostrar_planes' => (bool) env('LANDING_MOSTRAR_PLANES', true),

    /*
    | SEO de la landing: título y descripción que muestran Google y Bing,
    | imagen al compartir el enlace (WhatsApp, Facebook, LinkedIn) y datos
    | de la empresa para los resultados enriquecidos.
    */
    'seo' => [
        'titulo' => 'Trepstom | Software a la medida y automatización para negocios en Perú',
        'descripcion' => 'Trepstom crea software a la medida y automatización para gimnasios, reposterías, veterinarias, tiendas en línea y pymes en Perú. Pide tu diagnóstico gratis.',
        'imagen' => 'images/og-trepstom.png',
        'logo' => 'images/icon-512.png',
        'pais' => 'PE',
        'idioma' => 'es-PE',

        /*
        | Perfiles oficiales separados por coma (Facebook, Instagram, LinkedIn...).
        | Google los usa para relacionarlos con Trepstom.
        */
        'redes' => array_values(array_filter(array_map('trim', explode(',', (string) env('SEO_REDES', ''))))),

        /*
        | Códigos de verificación de Google Search Console y Bing Webmaster Tools.
        */
        'google_verificacion' => env('SEO_GOOGLE_VERIFICACION'),
        'bing_verificacion' => env('SEO_BING_VERIFICACION'),
    ],

    'email_notificaciones' => env('LANDING_EMAIL_NOTIFICACIONES', 'atencion@trepstom.com'),

    'email_copia' => env('LANDING_EMAIL_COPIA', 'jramg1295@gmail.com'),

    'contacto' => [
        'email' => 'atencion@trepstom.com',
        'whatsapp' => '51998905385',
        'whatsapp_visible' => '+51 998 905 385',
        'whatsapp_mensaje' => 'Hola Trepstom, quiero automatizar mi negocio',
    ],

    /*
    | Foto "equipo con un cliente" de la sección Beneficios (ruta pública).
    | Mientras sea null se muestra un marcador de posición.
    */
    'imagen_beneficios' => null,

    'zona_horaria' => 'America/Lima',

    'agenda' => [
        'dias_habiles' => 10,
        'horas' => ['09:00', '10:00', '11:00', '15:00', '16:00', '17:00'],
    ],

    'rubros' => ['Gimnasio', 'Repostería', 'Veterinaria', 'Contabilidad', 'E-commerce', 'Otro'],

    'servicios' => [
        ['codigo' => '01', 'nombre' => 'Gimnasios', 'descripcion' => 'Membresías, asistencia y cobros recurrentes en un solo lugar, con avisos automáticos de vencimiento.', 'etiquetas' => ['Membresías', 'Control de acceso', 'Cobros']],
        ['codigo' => '02', 'nombre' => 'Reposterías', 'descripcion' => 'Pedidos por web o WhatsApp que llegan ordenados a producción, con inventario de insumos al día.', 'etiquetas' => ['Pedidos', 'Inventario', 'Entregas']],
        ['codigo' => '03', 'nombre' => 'Veterinarias', 'descripcion' => 'Agenda de citas, historial clínico por mascota y recordatorios de vacunas para los dueños.', 'etiquetas' => ['Citas', 'Historial', 'Recordatorios']],
        ['codigo' => '04', 'nombre' => 'Contabilidad', 'descripcion' => 'Software contable que registra ventas y gastos, genera reportes y te prepara para declarar.', 'etiquetas' => ['Facturación', 'Reportes', 'Gastos']],
        ['codigo' => '05', 'nombre' => 'E-commerce', 'descripcion' => 'Tu tienda en línea conectada a pagos, envíos e inventario para vender las 24 horas.', 'etiquetas' => ['Tienda', 'Pagos', 'Envíos']],
        ['codigo' => '06', 'nombre' => 'Tu negocio', 'descripcion' => '¿Tu rubro no está aquí? Si tiene un proceso que se repite, lo podemos automatizar.', 'etiquetas' => ['A la medida', 'Integraciones']],
    ],

    'slides' => [
        ['rubro' => 'Repostería', 'ahorro' => '11 h', 'flujo' => [
            ['n' => '1', 'titulo' => 'Pedido recibido por WhatsApp', 'detalle' => 'Torta 2 pisos · entrega sábado', 'hora' => '09:12'],
            ['n' => '2', 'titulo' => 'Cotización enviada al cliente', 'detalle' => 'Generada con precios vigentes', 'hora' => '09:12'],
            ['n' => '3', 'titulo' => 'Pago confirmado', 'detalle' => 'Anticipo del 50 %', 'hora' => '09:40'],
            ['n' => '4', 'titulo' => 'Orden en producción', 'detalle' => 'Insumos descontados del inventario', 'hora' => '09:40'],
        ]],
        ['rubro' => 'Gimnasio', 'ahorro' => '9 h', 'flujo' => [
            ['n' => '1', 'titulo' => 'Membresía por vencer', 'detalle' => '24 socios vencen en 3 días', 'hora' => '07:00'],
            ['n' => '2', 'titulo' => 'Recordatorio enviado', 'detalle' => 'Mensaje con enlace de pago', 'hora' => '07:01'],
            ['n' => '3', 'titulo' => 'Renovación pagada', 'detalle' => 'Plan trimestral · 18 socios', 'hora' => '10:25'],
            ['n' => '4', 'titulo' => 'Acceso actualizado', 'detalle' => 'Control de ingreso sincronizado', 'hora' => '10:25'],
        ]],
        ['rubro' => 'Veterinaria', 'ahorro' => '8 h', 'flujo' => [
            ['n' => '1', 'titulo' => 'Cita agendada en línea', 'detalle' => 'Luna · control anual', 'hora' => '08:30'],
            ['n' => '2', 'titulo' => 'Confirmación al dueño', 'detalle' => 'Recordatorio un día antes', 'hora' => '08:30'],
            ['n' => '3', 'titulo' => 'Historial clínico actualizado', 'detalle' => 'Peso, diagnóstico y receta', 'hora' => '16:10'],
            ['n' => '4', 'titulo' => 'Próxima vacuna programada', 'detalle' => 'Aviso automático en 11 meses', 'hora' => '16:11'],
        ]],
        ['rubro' => 'Contabilidad', 'ahorro' => '14 h', 'flujo' => [
            ['n' => '1', 'titulo' => 'Venta registrada', 'detalle' => 'Comprobante electrónico emitido', 'hora' => '11:02'],
            ['n' => '2', 'titulo' => 'Gasto clasificado', 'detalle' => 'Factura de proveedor leída', 'hora' => '12:15'],
            ['n' => '3', 'titulo' => 'Libros actualizados', 'detalle' => 'Ventas y compras del mes', 'hora' => '12:16'],
            ['n' => '4', 'titulo' => 'Reporte mensual listo', 'detalle' => 'IGV y resultados del periodo', 'hora' => '18:00'],
        ]],
        ['rubro' => 'E-commerce', 'ahorro' => '12 h', 'flujo' => [
            ['n' => '1', 'titulo' => 'Compra en la tienda', 'detalle' => '3 productos · pago con tarjeta', 'hora' => '21:47'],
            ['n' => '2', 'titulo' => 'Stock descontado', 'detalle' => 'Inventario sincronizado', 'hora' => '21:47'],
            ['n' => '3', 'titulo' => 'Guía de envío generada', 'detalle' => 'Courier asignado', 'hora' => '21:48'],
            ['n' => '4', 'titulo' => 'Cliente notificado', 'detalle' => 'Correo con número de seguimiento', 'hora' => '21:48'],
        ]],
    ],

    'consultoria' => [
        ['n' => '01', 'titulo' => 'Revisamos tus procesos', 'descripcion' => 'Vemos cómo trabaja tu equipo día a día y detectamos dónde se pierde tiempo.'],
        ['n' => '02', 'titulo' => 'Probamos tus sistemas', 'descripcion' => 'Evaluamos el software que ya usas: errores, lentitud y funciones que faltan.'],
        ['n' => '03', 'titulo' => 'Mejoramos lo que tienes', 'descripcion' => 'Corregimos y optimizamos tus herramientas actuales sin empezar de cero.'],
        ['n' => '04', 'titulo' => 'Proponemos nuevas soluciones', 'descripcion' => 'Te recomendamos alternativas más eficientes y te ayudamos a implementarlas.'],
    ],

    'hosting' => [
        ['titulo' => 'Dominio', 'descripcion' => 'Registro y renovación de tu .com o .pe a nombre de tu negocio.'],
        ['titulo' => 'Hosting', 'descripcion' => 'Servidor seguro con certificado SSL y copias de seguridad.'],
        ['titulo' => 'Monitoreo', 'descripcion' => 'Vigilamos que tu web y tu sistema estén siempre en línea.'],
        ['titulo' => 'Pago anual', 'descripcion' => 'Un solo pago al año, con IGV incluido. Sin sorpresas.'],
    ],

    'pasos' => [
        ['n' => '01', 'titulo' => 'Diagnóstico', 'descripcion' => 'Conversamos sobre tu operación y detectamos qué tareas consumen más tiempo.'],
        ['n' => '02', 'titulo' => 'Propuesta', 'descripcion' => 'Te presentamos la solución, el alcance, los plazos y el costo, sin letra chica.'],
        ['n' => '03', 'titulo' => 'Desarrollo', 'descripcion' => 'Construimos por etapas y te mostramos avances para que valides cada parte.'],
        ['n' => '04', 'titulo' => 'Lanzamiento y soporte', 'descripcion' => 'Capacitamos a tu equipo y seguimos contigo para ajustar y mejorar.'],
    ],

    'beneficios' => [
        ['n' => '01', 'titulo' => 'Ahorra horas cada semana', 'descripcion' => 'Las tareas manuales y repetitivas pasan a hacerse solas.'],
        ['n' => '02', 'titulo' => 'Menos errores', 'descripcion' => 'Los datos se registran una vez y se usan en todo el sistema, sin copiar y pegar.'],
        ['n' => '03', 'titulo' => 'Información en tiempo real', 'descripcion' => 'Ventas, clientes e inventario a la vista desde tu computador o celular.'],
        ['n' => '04', 'titulo' => 'Software que crece contigo', 'descripcion' => 'Empezamos por lo esencial y sumamos funciones a medida que tu negocio avanza.'],
        ['n' => '05', 'titulo' => 'Acompañamiento cercano', 'descripcion' => 'Hablas con las personas que construyen tu sistema, no con un call center.'],
    ],

    'planes' => [
        ['nombre' => 'Presencia web', 'descripcion' => 'Para negocios que necesitan aparecer en Google y recibir contactos.', 'precio' => 'S/ 500', 'nota' => 'pago único', 'items' => ['Web o landing page a medida', 'Formulario y botón de WhatsApp', 'Diseño adaptado a celulares', 'Configuración de dominio y hosting'], 'destacado' => false, 'rubro' => 'Otro'],
        ['nombre' => 'Sistema de gestión', 'descripcion' => 'Para gimnasios, veterinarias, reposterías y negocios con procesos diarios.', 'precio' => 'S/ 1,200', 'nota' => 'pago único', 'items' => ['Clientes, citas o membresías', 'Cobros y recordatorios automáticos', 'Inventario y reportes', 'Capacitación a tu equipo'], 'destacado' => true, 'rubro' => 'Gimnasio'],
        ['nombre' => 'Tienda en línea', 'descripcion' => 'Para vender tus productos las 24 horas con pagos y envíos integrados.', 'precio' => 'S/ 2,300', 'nota' => 'pago único', 'items' => ['Catálogo y carrito de compras', 'Pasarela de pagos', 'Inventario sincronizado', 'Notificaciones de pedido y envío'], 'destacado' => false, 'rubro' => 'E-commerce'],
    ],

    'faqs' => [
        ['pregunta' => '¿Cuánto cuesta un proyecto?', 'respuesta' => 'Depende del alcance. Después del diagnóstico gratuito te enviamos una propuesta con precio cerrado, para que sepas exactamente cuánto vas a invertir.'],
        ['pregunta' => '¿Cuánto tiempo toma el desarrollo?', 'respuesta' => 'Una automatización puntual puede estar lista en un par de semanas; un sistema completo, entre uno y tres meses. Siempre trabajamos por etapas para que veas resultados pronto.'],
        ['pregunta' => '¿Necesito saber de tecnología?', 'respuesta' => 'No. Nos encargamos de la parte técnica y te capacitamos para que tú y tu equipo usen el sistema con confianza.'],
        ['pregunta' => '¿Pueden conectarse con lo que ya uso?', 'respuesta' => 'Sí. Integramos herramientas como WhatsApp, pasarelas de pago, hojas de cálculo y sistemas de facturación.'],
        ['pregunta' => '¿Quién se encarga del dominio y el hosting?', 'respuesta' => 'Nosotros. Registramos y renovamos tu dominio y alojamos tu web o sistema. Se paga una vez al año, con IGV incluido, y te avisamos con anticipación antes de cada renovación.'],
        ['pregunta' => '¿Qué pasa después del lanzamiento?', 'respuesta' => 'Ofrecemos soporte y mantenimiento para resolver dudas, corregir detalles y agregar mejoras cuando las necesites.'],
        ['pregunta' => '¿Trabajan con negocios pequeños?', 'respuesta' => 'Sí. Gran parte de nuestros clientes son emprendimientos y pymes que quieren ordenar su operación para crecer.'],
    ],

];
