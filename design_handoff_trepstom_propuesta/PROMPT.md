# Prompt para Claude Code: Documento de propuesta Trepstom (PDF)

Copia todo lo que está debajo de la línea y pégalo en Claude Code, dentro del proyecto Laravel de Trepstom. Pon esta carpeta (`design_handoff_trepstom_propuesta/`) en la raíz del repositorio.

---

## Contexto

En el panel administrativo de Trepstom (Laravel + Livewire + Tailwind, paquetes ya instalados) ya existe, o se está construyendo, el **editor de propuestas** en `/admin/clientes/{client}/propuestas/{proposal?}`, con las tablas `proposals`, `proposal_items`, `catalog_plans` y `clients`. Ahora hay que agregar el **documento formal de la propuesta**: un PDF A4 de varias páginas con cabecera, cuerpo y pie fijo, que se descarga desde el editor y se adjunta al correo de "Enviar al cliente".

**Diseño de referencia:** `design_handoff_trepstom_propuesta/Propuesta Trepstom.dc.html`. Ábrelo en el navegador para ver las 5 páginas. Es un prototipo: **recrea el diseño en Blade, no copies su código**. Los textos del prototipo son los definitivos salvo los marcados como configurables.

Antes de empezar, revisa `composer.json`:
- Si existe `spatie/laravel-pdf` o `spatie/browsershot`, úsalo: respeta flexbox y fuentes web, y es la mejor opción para este diseño.
- Si solo existe `barryvdh/laravel-dompdf`, úsalo, pero ten en cuenta que dompdf **no soporta flexbox ni grid**. Arma la maquetación con tablas y posicionamiento absoluto, y registra las fuentes Outfit y DM Sans como TTF locales en `storage/fonts`.
- Si no hay ninguno, pregúntame antes de instalar algo.

## Estructura de cada página (obligatoria)

Hoja A4 vertical (210 × 297 mm), sin márgenes de impresora (`@page { size: A4; margin: 0 }`). Cada página tiene tres zonas:

1. **Cabecera:** margen superior de 11 mm y márgenes laterales de 16 mm.
   - Logo `trepstom-horizontal.svg` de 8 mm de alto a la izquierda. En dompdf, usa la versión PNG del logo.
   - A la derecha, en dos líneas sin cortar: "Propuesta {número}" (600) y el nombre del negocio.
   - Debajo, una línea de 0.6 mm color `#B61C32`.
2. **Cuerpo:** con 12 mm de espacio superior y márgenes laterales de 16 mm.
3. **Pie fijo:** franja `#5E0D20` a todo el ancho, **siempre pegada al borde inferior de la hoja**, aunque la página tenga poco contenido.
   - Padding de 5 mm × 16 mm, texto blanco de 10 pt y una sola línea (`white-space: nowrap`).
   - Contenido: `atencion@trepstom.com` · `+51 998 905 385` · `trepstom.com` · número de página "02 / 05" (600).
   - Implementación: con Browsershot, cada página es un `div` de 297 mm de alto con flex en columna y `margin-top: auto` en el pie. Con dompdf, usa `position: fixed; bottom: 0` para el pie y la cabecera, y deja espacio en el cuerpo para que el contenido no quede debajo de ellos.

Ningún texto corto (montos, fechas, etiquetas, teléfono) debe partirse en dos líneas: aplica `white-space: nowrap` a esos elementos.

## Sistema visual

- Colores:
  - Primario `#B61C32`, oscuro `#5E0D20`, suave `#F6E9EA`.
  - Texto principal `#1F1416`, texto secundario `#5B4A4D`.
  - Bordes `#EADFDF`.
- Tipografía:
  - **Outfit 600** para títulos (24 pt en H1, 15–16 pt en H2) y cifras grandes.
  - **DM Sans** para el texto: 12 pt el cuerpo, 11 pt el texto secundario y 10 pt las etiquetas en mayúsculas con espaciado 0.08em.
- Tarjetas con borde de 0.3 mm y radio de 3 mm. Separadores de 0.3 mm.

## Páginas

1. **Carta de presentación** (opcional, ver configuración).
   - "Lima, {fecha de emisión}".
   - Etiqueta "SEÑORES", el negocio en Outfit de 18 pt y "Atención: {contacto}".
   - 3 párrafos y 3 viñetas, con el texto exacto del prototipo.
   - Al final: "Atentamente,", una línea de firma, el nombre del firmante, su cargo y el contacto de Trepstom.
2. **¿Quiénes somos?**
   - Párrafo de presentación.
   - "Rubros con los que trabajamos": grilla 2×2 de tarjetas (Gimnasios, Reposterías, Veterinarias, E-commerce).
   - "Cómo trabajamos": 4 pasos numerados del 01 al 04, con el número en Outfit color primario.
3. **Solución propuesta**
   - Etiqueta "SOLUCIÓN PROPUESTA", el nombre del plan como H1 y la descripción del plan.
   - "Qué incluye": los ítems del plan (`catalog_plans.items`), cada uno con un punto color primario.
   - "Adicionales": los `proposal_items` (solo la descripción, sin monto), con punto color oscuro. Si no hay adicionales, la sección no se muestra.
   - Dos recuadros: "Incluye" con fondo suave y "No incluye" solo con borde.
   - Nota final sobre mejoras menores y desarrollos adicionales.
4. **Propuesta de inversión**
   - H1 y, a la derecha, "Emitida: {fecha}".
   - Tabla con encabezado oscuro `#1F1416` (Concepto / Monto). Filas: el plan con `plan_price` y cada adicional con su monto.
   - Bloque de totales alineado a la derecha, de 88 mm de ancho: Subtotal, "Descuento N%" (solo si hay descuento) y "Total inversión" en Outfit de 20 pt color oscuro. Debajo, la nota de IGV si está configurada.
   - Recuadro `#5E0D20` con "INVERSIÓN ÚNICA" y el total a la izquierda, y "PROPUESTA VÁLIDA HASTA" con la fecha (emisión + `validity_days`) a la derecha.
   - "Forma de pago": primer pago de 50% al aceptar y segundo pago de 50% a la entrega. Redondea el primero y calcula el segundo como el total menos el primero, para que sumen exacto.
   - `proposals.notes` al final, si existen.
5. **Renovación anual y condiciones**
   - Si `include_hosting` es verdadero: texto de renovación, un recuadro suave con "Administración de dominio y hosting" y el monto ("S/ 300 / año", o "Por definir" si `hosting_amount` es null) y 3 viñetas de lo que incluye.
   - "Medios de pago": dos tarjetas (Yape / Plin, Transferencia bancaria) con los datos configurables, y una línea sobre cómo enviar el voucher.
   - "Condiciones": 3 viñetas.
   - Al final de la página, dos firmas lado a lado: la aceptación del cliente (nombre de contacto y "{negocio} · Aceptación") y la de Trepstom.

La numeración del pie es dinámica: con la carta son 5 páginas, sin la carta son 4.

## Configuración

Agrega a la pantalla **Catálogo** (o a `settings`) una sección "Documento de propuesta" con estos campos:
- `proposal_show_letter` (bool, por defecto true).
- `proposal_igv_note`: "Sin nota" (por defecto), "Precios incluyen IGV" o "Precios no incluyen IGV".
- `proposal_signer_name` (por defecto "Equipo Trepstom") y `proposal_signer_role` (por defecto "Asesoría comercial").
- `proposal_yape_text` y `proposal_bank_text`. El texto bancario es multilínea; respeta los saltos de línea.

Agrega una descripción por plan (`catalog_plans.description`) con estos textos iniciales:
- **Presencia web:** "Una web profesional para que sus clientes lo encuentren, conozcan sus servicios y le escriban directamente por WhatsApp."
- **Sistema de gestión:** "Un sistema a la medida para ordenar clientes, pedidos y cobros, con recordatorios automáticos y reportes para tomar decisiones."
- **Tienda en línea:** "Una tienda en línea propia para vender las 24 horas, con pagos seguros e inventario sincronizado."

## Integración

- Crea una clase `App\Services\ProposalDocument` con:
  - `render(Proposal $p): string`, que devuelve el HTML;
  - `pdf(Proposal $p)`, que genera el PDF;
  - `filename()`, que devuelve `Propuesta-{numero}-{negocio-slug}.pdf`.
- Usa la vista `resources/views/pdf/proposal.blade.php` con un parcial por página y parciales reutilizables `header` y `footer`.
- Agrega la ruta `GET /admin/propuestas/{proposal}/pdf` (Policy: `propuestas.gestionar`), que descarga el archivo. En el editor, el botón **"Descargar PDF"** guarda primero el borrador y luego abre esta ruta.
- Agrega la ruta `GET /admin/propuestas/{proposal}/vista`, que muestra el mismo HTML en el navegador, útil para ajustar el diseño.
- El Mailable de "Enviar al cliente" adjunta este PDF.
- En el portal del cliente, cada propuesta enviada o aceptada tiene un enlace "Descargar PDF" en `/portal/propuestas/{proposal}/pdf`, protegido por Policy.
- Formato de moneda: `S/ 1,450`, sin decimales. Fechas en español: "4 de diciembre de 2026". Usa Carbon con el locale `es`.

## Pruebas

- La propuesta con carta tiene 5 páginas y la propuesta sin carta tiene 4. El pie aparece en todas las páginas.
- Los totales del documento coinciden con los del editor, con descuento y con el precio guardado en la propuesta (`plan_price`).
- La sección de adicionales y la de hosting se ocultan cuando no corresponden.
- Un cliente del portal no puede descargar la propuesta de otro cliente.

Muéstrame el resultado de `/admin/propuestas/{id}/vista` con los datos de ejemplo antes de conectar el correo.
