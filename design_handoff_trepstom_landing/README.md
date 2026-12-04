# Handoff: Landing page Trepstom

## Resumen
Landing page de captación de clientes para **Trepstom**, consultora de software que automatiza procesos para negocios (gimnasios, reposterías, veterinarias, contabilidad, e-commerce y otros rubros). Objetivo: conseguir leads mediante tres conversiones: **agendar diagnóstico gratuito**, **formulario de cotización** y **calculadora de ahorro con captura de correo**, más un botón flotante de WhatsApp.

## Sobre los archivos de diseño
`Trepstom Landing.dc.html` es una **referencia de diseño hecha en HTML** (prototipo con estilos inline y lógica en una clase JS), no código de producción. La tarea es **recrearla en el proyecto existente con Laravel + Livewire 3 + Tailwind CSS**, siguiendo los patrones del proyecto. Para abrir el prototipo: servir la carpeta con un servidor local (p. ej. `php -S localhost:8000`) y abrir el `.dc.html` (necesita `support.js` al lado).

Toda la copia exacta (textos) y los datos (servicios, flujos del slider, planes, FAQ) están en la clase `Component` dentro del `<script>` del archivo. Usarlos tal cual.

## Fidelidad
**Alta fidelidad.** Colores, tipografías, espaciados, textos e interacciones son finales. Recrear lo más fiel posible con utilidades de Tailwind.

## Implementación sugerida (Laravel / Livewire / Tailwind)
- Ruta `/` → vista `resources/views/landing.blade.php` con layout propio.
- Secciones estáticas como componentes Blade anónimos: `x-landing.header`, `hero`, `servicios`, `como-funciona`, `beneficios`, `faq`, `footer`, `whatsapp-flotante`.
- Componentes **Livewire** para lo que tiene estado o envía datos:
  - `HeroSlider` (o Alpine.js puro, es solo UI)
  - `CalculadoraAhorro` (guarda lead con correo)
  - `Planes` (opcional Livewire: al elegir plan emite evento `plan-elegido` con el rubro)
  - `Contacto` con pestañas: `AgendarDiagnostico` y `FormularioCotizacion`
- FAQ, pestañas y slider se pueden resolver con **Alpine.js** (incluido con Livewire 3).
- Datos (servicios, planes, FAQ, slides) en `config/landing.php` o en una clase/array para editarlos fácilmente.
- Modelos/tablas sugeridas: `leads` (nombre, empresa, email, telefono, rubro, mensaje, origen: `cotizacion|calculadora|agenda`, plan, meta JSON), `citas` (nombre, contacto, fecha, hora, estado). Enviar notificación por correo a `atencion@trepstom.com` en cada lead/cita.
- reCAPTCHA v2 (checkbox) en el formulario de cotización: clave pública en `.env` (`RECAPTCHA_SITE_KEY`, `RECAPTCHA_SECRET_KEY`) y **verificación en el servidor** (`https://www.google.com/recaptcha/api/siteverify`) dentro de la acción Livewire. Usar `wire:ignore` en el contenedor del widget y pasar el token con `@this.set('captcha', token)` en el callback. Recomendado también en agenda y calculadora (o reCAPTCHA v3 invisible).
- Precios mostrados en **soles (S/) con IGV incluido**.

## Design tokens

### Colores
| Token | Hex | Uso |
|---|---|---|
| brand-red | `#B61C32` | Primario: botones, acentos, eyebrows, números |
| brand-wine | `#5E0D20` | Secundario: hover de botones, fondos oscuros (tarjeta hero, Beneficios, calculadora, éxito) |
| bg | `#FBF8F7` | Fondo de página |
| surface | `#FFFFFF` | Secciones alternas y tarjetas |
| tint | `#F6E9EA` | Fondos suaves (chips, bloque hosting, tabs) |
| ink | `#1F1416` | Texto principal y footer |
| text-2 | `#5B4A4D` | Párrafos |
| muted | `#6B5A5D` | Texto secundario/ayudas |
| line | `#EADFDF` | Bordes y divisores |
| line-strong | `#D9C9CB` | Bordes de inputs y botones secundarios |
| on-dark | `#F3DADD` | Texto secundario sobre vino |
| on-red | `#FBE9EB` | Texto secundario sobre rojo (plan destacado) |
| footer-text | `#CDBFC1` | Texto del footer |
| whatsapp | `#1FA855` / hover `#178C46` | Botón flotante |
| status-ok | `#5BD08A` | Punto "Activo" |

Extender `tailwind.config.js` → `theme.extend.colors` con estos nombres.

### Tipografía (Google Fonts)
- **Outfit** 400/500/600/700 — títulos, números, logotipo de tarjetas.
- **DM Sans** 400/500/600 — cuerpo, botones, formularios.
- H1: `clamp(40px, 5.6vw, 68px)`, 600, line-height 1.04, letter-spacing -0.02em, `text-wrap: balance`.
- H2 de sección: `clamp(32px, 4vw, 48px)`, 600, lh 1.08, ls -0.02em.
- H3 bloque: `clamp(26px, 3vw, 34px)`, 600, lh 1.12. H3 tarjeta: 21–23px, 600.
- Eyebrow: 14px, 600, uppercase, letter-spacing 0.08em, color brand-red.
- Párrafo lead: 17–19px, lh 1.6. Cuerpo tarjeta: 15px, lh 1.6. Chips: 12.5–14px.

### Radios, sombras, espaciado
- Radios: 999px (botones/chips), 24px (bloques y formularios), 20px (tarjetas de servicio), 16px (subtarjetas), 12px (inputs, días/horas), 28px (tarjeta hero).
- Sombras: casi nulas. Header con `backdrop-filter: blur(10px)` y fondo `rgba(251,248,247,0.92)`. Botón WhatsApp: `0 10px 30px rgba(31,20,22,0.25)`. Tab activa: `0 2px 8px rgba(94,13,32,0.12)`.
- Contenedor: `max-width: 1200px`, padding lateral 24px. Secciones: padding vertical 96px (hero 88/96px).
- Gaps habituales: 8, 12, 14, 16, 20, 24, 32, 48, 56, 64px.
- Focus de inputs: borde brand-red + `box-shadow: 0 0 0 3px #F6E9EA`.

## Secciones (en orden)

1. **Header** sticky, borde inferior `line`. Izquierda: logo horizontal (30px alto). Derecha (escritorio): links Servicios, Cómo funciona, Beneficios, Calcula tu ahorro, Planes, Preguntas (15px, 500, color ink) + botón pill rojo "Cotizar proyecto". Hover del botón → wine. En móvil/tablet ver sección Responsive.

2. **Hero** (variante "Claro" por defecto; existe variante "Vino" centrada con fondo wine, ver archivo). Grid 2 columnas `auto-fit minmax(460px,1fr)`, gap 64px.
   - Izq.: pill "Consultora de software y automatización" (fondo tint, punto rojo), H1 "Automatizamos lo que hoy te quita **horas** en tu negocio." ("horas" en rojo), párrafo, 2 botones (primario rojo "Solicitar cotización gratis" → #contacto; secundario borde "Ver cómo trabajamos" → #como-funciona), chips de rubros.
   - Der.: **Slider** de tarjeta vino (padding 36px, radio 28px, círculo decorativo de borde en esquina sup. derecha). Encabezado "FLUJO AUTOMÁTICO · {rubro}" + "● Activo". 4 pasos en tarjetas blancas (número en cuadro tint 36px, título 15px 600, detalle 13px, hora a la derecha). Pie: "Tiempo manual ahorrado esta semana" + horas en Outfit 30px. Controles: puntos (activo 24×8px blanco, inactivos 8×8px blanco 35%) y flechas circulares 38px ‹ ›. 5 slides: Repostería, Gimnasio, Veterinaria, Contabilidad, E-commerce. **Autoavance cada 5 s**; al usar controles se reinicia el temporizador.

3. **Servicios** (fondo blanco).
   - Encabezado 2 columnas (título + párrafo).
   - Grid `auto-fill minmax(340px,1fr)` de 6 tarjetas por rubro (código 01–06, título, descripción, chips de etiquetas). Hover: borde rojo, fondo blanco.
   - Bloque **Consultoría y mejora continua** (fondo bg, borde line, radio 24): título "¿Ya tienes un sistema? Lo revisamos y lo hacemos mejor", 4 subtarjetas (Revisamos tus procesos / Probamos tus sistemas / Mejoramos lo que tienes / Proponemos nuevas soluciones) y link subrayado "Solicitar una revisión de mis procesos" → #contacto.
   - Bloque **Dominio y hosting** (fondo tint): "Nosotros administramos tu dominio y hosting" + 4 subtarjetas blancas (Dominio, Hosting, Monitoreo, Pago anual con IGV incluido).

4. **Cómo funciona**: borde superior 2px ink; 4 columnas (Diagnóstico, Propuesta, Desarrollo, Lanzamiento y soporte) con número grande Outfit 56px rojo.

5. **Beneficios** (fondo wine, texto blanco). Izq. sticky (top 110px): título, párrafo y **imagen** 16:10 radio 20 (foto del equipo con un cliente; provisional generada con IA, sustituir por foto real). Der.: 5 filas con círculo numerado de borde blanco 44px, título 21px y descripción.

6. **Calculadora de ahorro** (fondo blanco). Dos paneles:
   - Controles (fondo bg): 3 sliders `accent-color: #B61C32` → Personas (1–20, def. 3), Horas por persona a la semana (1–40, def. 10), Costo por hora S/ (5–80, def. 15). Valor actual a la derecha en Outfit 24px rojo.
   - Resultado (fondo wine): horas/mes = `round(personas × horas × 4.33 × 0.6)` (60% automatizable), visible siempre. Ahorro/año = `horasMes × 12 × costo` en S/ formato `es-PE`, **borroso (`blur(10px)`) hasta que el usuario deja su correo**. Formulario email + botón blanco "Ver mi ahorro". Al enviar: guardar lead (origen `calculadora` con los 3 valores) y mostrar el monto + texto de confirmación.

7. **Planes** (ocultable por configuración). 3 tarjetas:
   - Presencia web — desde **S/ 500** — pago único.
   - Sistema de gestión — desde **S/ 1,200** — **destacado** (fondo rojo, texto blanco, badge "Más pedido", botón blanco).
   - Tienda en línea — desde **S/ 2,300** — pago único.
   Cada una con lista de 4 ítems (punto 7px) y botón "Cotizar este plan" que hace scroll a #contacto, abre la pestaña "Enviar mensaje" y preselecciona el rubro. Nota al pie: "Precios en soles, incluyen IGV. Dominio y hosting se renuevan con un pago anual."

8. **Preguntas frecuentes**: acordeón (max-width 880px), una abierta a la vez, la primera abierta por defecto. Botón circular 32px con "+" / "−". 7 preguntas (incluye dominio/hosting).

9. **Contacto** (fondo blanco). Izq.: título, texto, `atencion@trepstom.com` (mailto) y "WhatsApp: +51 998 905 385" (https://wa.me/51998905385). Der.: control segmentado de 2 pestañas (fondo tint, activa blanca con texto rojo): **Agendar diagnóstico** (por defecto) / **Enviar mensaje**.
   - *Agendar*: "Diagnóstico gratuito · 30 min", hora de Lima (GMT-5). Selector de los próximos 10 días hábiles (L–V, desde mañana) en grid de botones (día abreviado, número, mes). Horas: 09:00, 10:00, 11:00, 15:00, 16:00, 17:00. Campos Nombre y "WhatsApp o correo". El botón muestra "Reservar {día largo} · {hora}". Error si falta día u hora. Éxito: tarjeta wine con ✓ "Reunión reservada" y "Cambiar fecha". En producción: consultar disponibilidad real (o integrar Google Calendar/Calendly) y bloquear horarios ocupados.
   - *Enviar mensaje*: Nombre*, Empresa, Correo*, Teléfono/WhatsApp, chips de rubro (Gimnasio, Repostería, Veterinaria, Contabilidad, E-commerce, Otro; selección única, activo rojo), textarea "¿Qué proceso te gustaría automatizar?", **reCAPTCHA**, botón "Enviar solicitud". Si no hay captcha: "Confirma que no eres un robot para enviar el formulario." Éxito: tarjeta wine "¡Gracias! Recibimos tu solicitud." + "Enviar otra solicitud".

10. **Footer** (fondo ink): logo en blanco (`filter: brightness(0) invert(1)` o usar versión blanca), links, "© 2026 Trepstom".

11. **Botón flotante WhatsApp**: fijo abajo-derecha (24px), pill verde, círculo blanco + "¿Hablamos?". Enlace `https://wa.me/51998905385?text=Hola%20Trepstom%2C%20quiero%20automatizar%20mi%20negocio`, nueva pestaña.

## Estado (equivalente Livewire/Alpine)
- Hero: `slide` (0–4), temporizador 5 s.
- FAQ: `openFaq` (índice o -1).
- Calculadora: `people`, `hours`, `rate`, `email`, `unlocked`.
- Contacto: `tab` (`agendar|mensaje`), `day`, `time`, `booked`, `bookingError`; `rubro`, `sent`, `captchaError` y campos del formulario.
- Planes → al elegir: `tab = 'mensaje'`, `rubro = plan.rubro`.

## Validación (servidor)
- Cotización: nombre requerido, email requerido/válido, captcha válido.
- Agenda: día y hora requeridos, nombre y contacto requeridos; impedir reservas duplicadas.
- Calculadora: email requerido/válido.
- Rate limiting en todas las acciones.

## Responsive (obligatorio, mobile-first)
Ver `Trepstom Responsive.dc.html` (landing real en iframes de 390px y 820px). Breakpoints Tailwind: base = móvil, `md` = 768px (tablet), `lg` = 1024px (escritorio).

**Header**
- `< lg` (móvil y tablet): una sola fila → logo (30px) + botón pill rojo "Cotizar" (14px, padding 10×16) + botón hamburguesa circular 44px (borde `#D9C9CB`, 3 barras 18×2px que se animan a una X: rotate ±45° / la del medio opacity 0, transición 0.2s). Al abrir: panel debajo del header con links en columna (Outfit 22px 500, padding 14px 0, borde inferior `line`): Servicios, Cómo funciona, Beneficios, Calcula tu ahorro, Planes, Preguntas, Contacto. Al tocar un link se cierra. Con Alpine: `x-data="{open:false}"`.
- `lg+`: nav completa en línea (como desktop).

**Espaciados fluidos** (equivalentes a los `clamp()` del prototipo)
- Secciones: `py-14 md:py-20 lg:py-24`, `px-[18px] md:px-6`. Hero: `pt-10 md:pt-16 lg:pt-[88px] pb-14 lg:pb-24`.
- Tarjetas/paneles grandes (calculadora, formularios, bloques de servicios, tarjeta del slider): `p-[22px] md:p-8 lg:p-9/10`.
- Gap del hero: `gap-9 lg:gap-16`.
- Preguntas del FAQ: `text-[17px] md:text-xl`; respuesta sin padding derecho en móvil.

**Hero**: 1 columna `< lg` (texto arriba, slider abajo), 2 columnas en `lg+`. Botones: en móvil ocupan el ancho completo (`w-full sm:w-auto`, texto centrado).

**Servicios (6 tarjetas)**: en móvil (`< md`) carrusel horizontal: `flex overflow-x-auto snap-x snap-mandatory gap-3 -mx-[18px] px-[18px] pb-2`, cada tarjeta `snap-start shrink-0 basis-[84%]`, scrollbar oculta. En `md+` grid `md:grid-cols-2 xl:grid-cols-3 gap-5`.

**Subtarjetas** (consultoría 4, hosting 4, cómo funciona 4): `grid-cols-1 sm:grid-cols-2 lg:grid-cols-4` (hosting `sm:grid-cols-2`).

**Beneficios**: 1 columna `< lg`; la columna izquierda (título + foto) es `lg:sticky lg:top-[110px]` solo en escritorio.

**Calculadora, Contacto**: 2 columnas en `lg+`, apiladas debajo. Selector de días: grid `repeat(auto-fill,minmax(64px,1fr))`; horas: `minmax(84px,1fr)`.

**Planes**: 1 columna en móvil, `md:grid-cols-2 lg:grid-cols-3` (o 3 columnas desde `md` si caben).

**CTA fijo**
- `< md`: barra inferior fija a todo el ancho (fondo `rgba(251,248,247,0.96)` + blur, borde superior `line`, padding `10px 12px` + `env(safe-area-inset-bottom)`), grid 2 columnas gap 8px: botón verde "WhatsApp" (wa.me) y botón rojo "Agendar gratis" (→ #contacto y activa pestaña Agendar). Alto mínimo 48px, pill.
- `md+`: botón flotante WhatsApp abajo a la derecha (como desktop).
- El footer lleva `pb-[120px]` para que la barra/botón no tape su contenido.

**Anclas**: al navegar a `#seccion` compensar el header sticky (`scroll-margin-top: 70px` en cada `section`).

**Tamaños táctiles**: todos los botones e inputs ≥ 44px de alto en móvil; inputs con `font-size: 16px` (evita zoom en iOS).

## Assets
- `assets/trepstom-horizontal.svg` — logo horizontal (viewBox recortado al contenido).
- `assets/trepstom-vertical.svg` — logo vertical.
- `assets/original/` — SVG originales del cliente.
- Foto "equipo con un cliente" — pendiente (provisional IA).
- No hay íconos externos; números y círculos se hacen con CSS.

## Archivos
- `Trepstom Landing.dc.html` — diseño completo (plantilla + lógica + textos). Abrirlo y redimensionar la ventana para ver el comportamiento responsive.
- `Trepstom Responsive.dc.html` — vista de la landing en celular (390×844) y tablet (820×1180).
- `support.js` — runtime necesario solo para abrir el prototipo.
- `image-slot.js` — componente de imagen del prototipo (no portar; usar `<img>`).
