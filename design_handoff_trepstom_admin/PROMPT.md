# Prompt para Claude Code: Panel administrativo Trepstom

Copia todo lo que está debajo de la línea y pégalo en Claude Code, dentro del proyecto Laravel de Trepstom. Pon esta carpeta (`design_handoff_trepstom_admin/`) en la raíz del repositorio para que pueda abrir el diseño de referencia.

---

## Contexto

Estás trabajando en el proyecto Laravel de **Trepstom**, una consultora peruana que automatiza procesos de negocios como gimnasios, reposterías, veterinarias y tiendas en línea. La landing page pública ya existe. Ahora hay que construir el **panel administrativo interno** y un **portal para clientes**.

**Stack (ya instalado, no reinstales nada):** Laravel, Livewire 3, Tailwind CSS y Laravel Fortify (login del equipo). Antes de empezar, revisa `composer.json` y `package.json` para confirmar las versiones y los paquetes disponibles:
- Si existe `spatie/laravel-permission`, úsalo para roles y permisos. Si no existe, implementa roles con Gates y Policies propias.
- Si existe `barryvdh/laravel-dompdf`, úsalo para el PDF de las propuestas. Si no existe, genera una vista imprimible y avísame.
- No agregues paquetes nuevos sin preguntarme primero.

**Diseño de referencia:** `design_handoff_trepstom_admin/Trepstom Admin.dc.html`. Es un prototipo HTML interactivo; ábrelo en el navegador para ver cada pantalla y su comportamiento. Recrea el diseño con Blade, Livewire y Tailwind. **No copies el código del prototipo**: está escrito con un runtime de prototipado y solo sirve como referencia visual y de comportamiento. Los datos del prototipo son de ejemplo.

**Idioma:** toda la interfaz, mensajes, validaciones y correos en español (Perú). Moneda en soles con formato `S/ 1,200`. Zona horaria `America/Lima`.

## Sistema visual

Usa estos valores en `tailwind.config` (como colores con nombre) y respétalos en todas las pantallas:

- Fondo general `#FBF8F7`, superficies `#FFFFFF`
- Texto principal `#1F1416`, secundario `#5B4A4D`, terciario `#6B5A5D`
- Bordes `#EADFDF` (separadores internos `#F3ECEC`), bordes de inputs `#D9C9CB`
- Primario `#B61C32` (hover `#5E0D20`), primario suave `#F6E9EA`, oscuro de marca `#5E0D20`
- Estados (fondo / texto):
  - Éxito `#E5F2EA` / `#1E6B3F`
  - Advertencia `#FBF0DC` / `#8A5A0B`
  - Info `#E6EEF8` / `#2B4F80`
  - Neutro `#F0EBEB` / `#5B4A4D`
- Tipografías: **Outfit** (títulos, cifras grandes; 600) y **DM Sans** (texto; 400/500/600), desde Google Fonts.
- Botones y etiquetas de estado tipo píldora (`rounded-full`), tarjetas con `rounded-2xl` y borde de 1px, sin sombras salvo en modales y en la vista previa de la propuesta.
- Logo: `public/assets/trepstom-horizontal.svg` (cópialo desde `design_handoff_trepstom_admin/assets/`).
- Layout: menú lateral fijo de 236px a la izquierda y contenido con `max-w` según pantalla. Las listas se reacomodan en pantallas angostas (flex-wrap), sin scroll horizontal en las acciones principales.

## Modelo de datos

Crea migraciones, modelos (con relaciones, casts y factories) y seeders con datos de ejemplo parecidos a los del prototipo.

- **users** (equipo, Fortify): name, email, password, role (`administrador`, `ventas`, `soporte`), status (`activo`, `invitado`), invited_at.
- **clients**: contact_name, business_name, rubro (`gimnasio`, `reposteria`, `veterinaria`, `ecommerce`, `otro`), email (nullable), phone (nullable, WhatsApp), status (`prospecto`, `en_propuesta`, `activo`, `inactivo`), notes, portal_invited_at, timestamps. El correo y el teléfono son opcionales: debe poder crearse un prospecto solo con nombre y negocio.
- **client_users** (acceso al portal; guard separado `client`): client_id, email, password, remember_token. Sin relación con `users`.
- **inquiries** (consultas de la landing): name, business_name, email, phone, rubro, source (`formulario`, `calculadora`, `agenda`), message, status (`nueva`, `leida`, `respondida`, `archivada`), client_id (nullable, cuando se convierte en cliente), received_at.
- **inquiry_replies**: inquiry_id, user_id, body, channels, sent_at.
- **catalog_plans**: key (`web`, `gestion`, `tienda`), name, price, items (json).
  - Valores iniciales: Presencia web S/ 500, Sistema de gestión S/ 1,200, Tienda en línea S/ 2,300, con sus ítems del prototipo.
- **catalog_extras**: name, price, sort.
- **settings** (clave/valor): `hosting_default_price` (300 por defecto) y lo que haga falta.
- **proposals**: client_id, number (correlativo `P-2026-014`), plan_key, plan_price (snapshot del precio al guardar), discount_percent, validity_days, include_hosting (bool), hosting_amount (nullable = "Por definir"), notes, status (`borrador`, `enviada`, `aceptada`, `rechazada`), sent_at, accepted_at, timestamps.
- **proposal_items**: proposal_id, description, amount.
- **proposal_followups**: proposal_id, user_id, channels, sent_at.
- **projects**: client_id, proposal_id, name, total, status (`en_curso`, `entregado`), started_at. El estado "Pagado" se calcula cuando el saldo llega a 0.
- **project_payments**: project_id, concept, amount, paid_at, method (`yape`, `plin`, `transferencia_bcp`, `transferencia_interbank`, `efectivo`), voucher_path, verified_at, verified_by, uploaded_by_client (bool).
- **services** (dominio/hosting): client_id, domain, type (`dominio_hosting`, `solo_dominio`, `solo_hosting`), expires_on, annual_amount.
  - Accesos: cpanel_url, cpanel_user, **cpanel_password (cast `encrypted`)**, webmail_url, mail_user, **mail_password (cast `encrypted`)**.
  - Cada cliente tiene asociado al menos un servicio. Un cliente puede tener varios.
- **service_payments**: service_id, period_start, period_end, amount, paid_at, method, voucher_path, verified_at, verified_by, uploaded_by_client.
- **service_alerts**: service_id, user_id, channels, sent_at.
- **service_access_deliveries**: service_id, user_id, channels, manual_ids (json), sent_at.
- **manuals**: name, file_path.
- **message_templates**: key (`renovacion`, `accesos`, `seguimiento`, `bienvenida`, `cobranza`, `portal`), name, used_in, variables (json), body. Siembra los textos del prototipo.
- **client_activity** (para el historial): client_id, user_id (nullable), type, description, occurred_at.
- **activity_log** (opcional, si es simple): quién vio contraseñas o verificó pagos.

Los vouchers y manuales se guardan en el disco **privado** (`storage/app/private`) y se sirven con rutas firmadas o protegidas por Policy, nunca públicas.

## Roles y permisos

Hay seis permisos:
- `clientes.ver`: clientes y consultas
- `propuestas.gestionar`: crear y enviar propuestas, editar el catálogo
- `finanzas.ver`: proyectos, cobros, verificar pagos, ingresos
- `contrasenas.ver`: ver y enviar accesos
- `plantillas.editar`
- `usuarios.gestionar`

Matriz inicial:
- **Administrador**: todos los permisos, siempre. No se pueden quitar.
- **Ventas**: `clientes`, `propuestas` y `plantillas`.
- **Soporte**: `clientes` y `contrasenas`.

La matriz es editable desde la pantalla Usuarios. El menú lateral muestra solo los módulos permitidos, y las rutas y acciones también se protegen en el backend (middleware y Policies), no solo ocultando botones.

## Pantallas (componentes Livewire de página completa)

Todas bajo `/admin`, con middleware `auth` (Fortify) y layout `layouts/admin.blade.php` con el menú lateral. El menú lleva contadores en Consultas (nuevas) y Dominio y hosting (por vencer o vencidos). Abajo del menú va el usuario actual y el botón "Cerrar sesión" (POST `/logout`). La "Vista previa como" del prototipo es solo para la demo: **no la implementes**.

1. **Inicio** (`/admin`)
   - Saludo y fecha.
   - Tarjetas de cifras, cada una visible solo con su permiso: cobrado en los últimos 30 días (solo verificados), por cobrar (saldos de proyectos), propuestas abiertas (cantidad y monto), consultas sin responder, renovaciones en 30 días.
   - Lista **"Requiere atención"** con botón de acción:
     - propuestas enviadas sin respuesta hace 5 días o más (contando desde el último recordatorio);
     - consultas nuevas;
     - servicios por vencer o vencidos;
     - vouchers por verificar;
     - servicios con accesos sin enviar.
   - Lista "Actividad reciente" con las últimas 7 entradas del historial global.

2. **Clientes** (`/admin/clientes`)
   - Buscador por nombre, negocio o correo, y filtro por rubro.
   - Tabla con: cliente, rubro, contacto, n.º de propuestas, estado, y dominio (tipo y vencimiento coloreado según estado).
   - Modal **"Nuevo cliente"**: datos de contacto (correo y WhatsApp opcionales) y, obligatoriamente, dominio, tipo de servicio, vencimiento y monto anual (por defecto el valor del catálogo).
   - Modal **"Propuesta rápida"**: solo nombre, negocio y rubro. Crea un prospecto y abre el editor de propuesta.

3. **Detalle de cliente** (`/admin/clientes/{client}`), con estas tarjetas:
   - Contacto y notas editables.
   - Propuestas: estado editable con un select. Si una propuesta enviada lleva 5 días o más sin respuesta, muestra "Sin respuesta hace N días" y el botón **"Recordar"** (abre el modal de mensaje con la plantilla `seguimiento`).
   - Dominio y hosting: lista de sus servicios y botón "+ Asignar dominio".
   - Portal del cliente: estado de la invitación, botón "Invitar al portal" (plantilla `portal`, que crea o actualiza `client_users` y envía el enlace para definir contraseña) y botón "Ver como cliente".
   - **Historial**: línea de tiempo con todo lo ocurrido con el cliente, alimentada por `client_activity`. Registra un evento en cada acción relevante del sistema.

4. **Editor de propuesta** (`/admin/clientes/{client}/propuestas/{proposal?}`)
   - A la izquierda:
     - selección de plan desde el catálogo;
     - adicionales: botones de `catalog_extras` para agregarlos con un clic, más ítems libres;
     - casilla de dominio y hosting con su monto anual (vacío = "Por definir");
     - descuento, validez en días y notas.
   - A la derecha, una **vista previa en vivo** del documento, igual al prototipo.
   - Acciones:
     - **"Guardar borrador"**.
     - **"Descargar PDF"** (mismo diseño de la vista previa).
     - **"Enviar al cliente"**: si el cliente tiene correo, envía un Mailable con el PDF adjunto; si solo tiene WhatsApp, abre `wa.me`; si no tiene ninguno, avisa que descargue el PDF.
   - Al marcar una propuesta como **aceptada** (desde el admin o el portal), se crea automáticamente su proyecto con el total de la propuesta y el cliente pasa a "activo".

5. **Consultas** (`/admin/consultas`)
   - Bandeja con pestañas Todas, Nuevas, Respondidas y Archivadas, con la lista a la izquierda y el detalle a la derecha (se apilan en pantallas angostas).
   - Al abrir una consulta, se marca como leída.
   - Acciones: responder por correo (redacción en línea), WhatsApp, "Convertir en cliente" (crea el cliente sin servicio) o "Ver cliente", y archivar o restaurar.
   - El formulario de la landing debe guardar en `inquiries`. Revisa cómo está hoy y conéctalo.

6. **Proyectos** (`/admin/proyectos` y `/admin/proyectos/{project}`)
   - Lista con barra de avance de lo cobrado, saldo y estado.
   - Detalle con total, cobrado (y monto por verificar), saldo y estado editable.
   - Lista de cobros con su voucher y el botón "Verificar".
   - Acciones: "Registrar cobro" (concepto, monto, fecha, método y voucher obligatorio), "Cobrar saldo" (plantilla `cobranza`) y "Enviar bienvenida" (plantilla `bienvenida`).

7. **Dominio y hosting** (`/admin/dominios` y `/admin/dominios/{service}`)
   - Lista con pestañas Por vencer (30 días o menos), Vencidos y Todos, ordenada por vencimiento, con el botón **"Alertar"** en cada fila.
   - Detalle:
     - Tarjetas de vencimiento, monto anual y alertas enviadas.
     - **Accesos y manuales**: campos de cPanel y webmail con contraseñas ocultas y el botón "Mostrar contraseñas" (solo con `contrasenas.ver`). Registra en el log cada vez que alguien ve o envía contraseñas.
     - **"Enviar accesos"**: modal con el texto de la plantilla `accesos`, casillas para elegir manuales (y subir uno nuevo a la biblioteca) y los canales.
     - **Pagos por año**: periodo, monto, fecha, método, voucher (con visor de imagen o PDF) y estado. Con "Registrar pago" el pago queda por verificar; al **verificarlo**, `expires_on` avanza un año.
   - Modal **"Alertar al cliente"** con la plantilla `renovacion`, editable, para enviar por correo, WhatsApp o ambos. Queda registrado en `service_alerts`.

8. **Ingresos** (`/admin/ingresos`)
   - Selector de año.
   - Tarjetas: total, proyectos, renovaciones y monto por verificar.
   - Gráfico de barras apiladas por mes (proyectos y renovaciones; puede ser HTML con Tailwind, sin librerías) y tabla mensual.
   - **"Exportar a Excel"**: descarga un CSV en UTF-8 con BOM y separador `;` (fecha, tipo, cliente, detalle, método, monto, estado).
   - Solo suman los pagos verificados.

9. **Catálogo** (`/admin/catalogo`)
   - Precio y lista de lo que incluye cada plan (uno por línea).
   - Adicionales: agregar, editar y quitar.
   - Precio por defecto de la renovación anual.
   - Los cambios no alteran las propuestas ya guardadas (por el snapshot `plan_price`).

10. **Plantillas** (`/admin/plantillas`)
    - Lista y editor, con chips de variables que se insertan al hacer clic. Se guarda automáticamente (debounce).
    - Variables:
      - `renovacion`: `{nombre}`, `{negocio}`, `{dominio}`, `{vence}`, `{monto}`
      - `accesos`: `{nombre}`, `{negocio}`, `{dominio}`, `{servicio}`, `{accesos}`
      - `seguimiento`: `{nombre}`, `{negocio}`, `{propuesta}`
      - `bienvenida`: `{nombre}`, `{negocio}`, `{proyecto}`
      - `cobranza`: `{nombre}`, `{negocio}`, `{proyecto}`, `{saldo}`
      - `portal`: `{nombre}`, `{negocio}`, `{enlace}`, `{correo}`
    - Crea un servicio `TemplateRenderer` que reemplace las variables y deje intactas las desconocidas.

11. **Usuarios** (`/admin/usuarios`)
    - Lista del equipo con cambio de rol. El administrador titular no se puede editar.
    - **"Invitar usuario"**: crea el usuario en estado invitado y le envía un correo para definir su contraseña, usando el flujo de restablecimiento de contraseña de Fortify.
    - Matriz de permisos por rol editable (la columna Administrador está bloqueada).

## Portal del cliente

- Rutas bajo `/portal`, con un guard `client` propio y el proveedor `client_users`. Tiene su propio login (correo y contraseña), su recuperación de contraseña y su layout sin menú lateral.
- Muestra solo datos del cliente autenticado; protégelo con Policies.
  - Por cada servicio: dominio, vencimiento, días restantes, monto y accesos (contraseñas ocultas con botón para mostrar), más **"Subir voucher de renovación"**.
  - Proyecto: avance de pago y **"Subir voucher"**.
  - Propuestas no borrador, con **"Aceptar propuesta"** si está enviada.
  - Manuales para descargar.
  - Botón de WhatsApp a +51 998 905 385.
- Los vouchers subidos desde el portal se guardan con `uploaded_by_client = true`, aparecen en el panel como "Por verificar" y en "Requiere atención". Mientras un voucher está en revisión, el portal lo indica y oculta el botón de subir.

## Mensajería

- Todos los envíos pasan por un **modal reutilizable** (componente Livewire): destinatario, texto editable generado desde la plantilla y casillas Correo / WhatsApp (marcadas solo si el cliente tiene ese dato).
  - **Correo**: Mailables en cola (`ShouldQueue`), con remitente `atencion@trepstom.com`. En el envío de accesos se adjuntan los manuales elegidos.
  - **WhatsApp**: abre `https://wa.me/51XXXXXXXXX?text=...` en una pestaña nueva (sin API por ahora). Deja la lógica en una interfaz `WhatsAppChannel` para cambiarla luego por la API de WhatsApp Business.
  - Cada envío queda registrado en su tabla y en `client_activity`.

## Tareas programadas

- Comando `trepstom:renovaciones` diario a las 08:00 en el scheduler. Detecta servicios que vencen en 30, 15, 7 y 1 días y los vencidos.
  - Envía un resumen por correo a `atencion@trepstom.com`.
  - **No** escribe a los clientes automáticamente: el envío al cliente queda manual desde el botón "Alertar".

## Calidad

- Validación con Form Objects de Livewire y mensajes en español.
- Policies para Client, Proposal, Project, Service y los pagos. Middleware de permiso en cada ruta.
- Tests con Pest o PHPUnit, según lo que ya use el proyecto, para:
  - cálculo de totales de propuesta (descuento, snapshot de precio);
  - creación de proyecto al aceptar;
  - extensión del vencimiento al verificar un pago;
  - permisos por rol;
  - aislamiento del portal (un cliente no puede ver datos de otro);
  - `TemplateRenderer`.
- Seeders de ejemplo para revisar todo en local.

## Orden de trabajo

Trabaja por etapas. Al terminar cada una, ejecuta las migraciones y los tests y dame un resumen antes de seguir:

1. Migraciones, modelos, seeders, roles y permisos, layout admin con menú lateral.
2. Clientes, detalle con historial, consultas (y conexión con el formulario de la landing).
3. Catálogo, editor de propuesta, PDF, envío y seguimiento.
4. Proyectos y cobros, dominio y hosting (accesos, alertas, pagos y vouchers).
5. Plantillas, modal de mensajes, Mailables, comando programado.
6. Inicio, ingresos con exportación, usuarios e invitaciones.
7. Portal del cliente.

Si algo del diseño no es claro o choca con el código existente, pregúntame antes de decidir.
