# CLAUDE_PCR.md: fuente de verdad para el sitio de Pacific Coastline Roofing

> **Para Claude Code.** Este documento es la referencia de marca, copy y diseño del sitio de **Pacific Coastline Roofing (PCR)**, antes **J.O. Roofing Inc.**, una empresa de techos residenciales y comerciales en el Área de la Bahía de San Francisco cuyo dueño es Juan Osorio. El sitio ya está en construcción en este repo. **Tu trabajo es elevarlo**, no rehacerlo desde cero: audita, conserva lo que funciona y corrige lo que no cumple con este documento.
>
> **Antes de tocar código:** abre y mira todas las imágenes de `brand-reference/`. La más importante es `19_MOCKUP_WEB_HERO.png`, el mockup del website que diseñó Ana (828) en la presentación de marca. El sitio debe sentirse como esa presentación aplicada a web.
>
> **Estándar:** se presenta al cliente mañana. Tiene que verse a la altura de una constructora nacional (DPR, Baker Roofing), no de una plantilla de roofer.

---

## 0. Plan de trabajo (sigue este orden)

1. **Auditoría (no edites todavía).** Recorre el repo y genera `PCR_Claude_Code/AUDIT.md` con una tabla: `Archivo/sección | Qué hay | Qué pide CLAUDE_PCR.md | Cambio | Impacto (alto/medio/bajo)`. Ordénala por impacto visual.
2. **Fundaciones.** Importa `tokens.css` o traslada sus variables al sistema que use el repo (Tailwind config, CSS modules, etc.). Fuentes, colores y radio 0. Coloca el logo, el favicon y el print desde `assets/`.
3. **Home**, sección por sección, según §5, con el copy exacto de §6.
4. **Elemento firma: "What's really up there?"** (§5.4).
5. **Páginas internas** (§7): ajusta su copy y sus componentes al mismo sistema.
6. **Limpieza de lo prohibido** (§8): búscalo con grep en todo el repo.
7. **QA** (§11) y lista final de placeholders en `AUDIT.md`.

Haz commits pequeños por paso. Si algo de este documento choca con lo que ya está construido y no es obvio cuál conviene, deja una nota en `AUDIT.md` en vez de decidir en silencio.

---

## 1. La marca en una página

- **Territorio:** *Custodia a la vista.* El cliente entrega la obra completa y no tiene que vigilarla, porque todo se ve y se explica. PCR no compite por precio ni por urgencia, sino por **certeza**.
- **Concepto:** *La línea que resiste.* El techo es la línea entre lo que importa (familia, trabajo, patrimonio) y lo que amenaza (lluvia, niebla, fuego, tiempo). La costa del Pacífico es la misma idea en el paisaje.
- **Tagline:** `Holding the line.`
- **Mantra (los tres momentos de cada obra):** `Protect it. Explain it. Leave it better.`
- **Insight:** cuando contratas un techo no compras un techo; compras la tranquilidad de no tener que vigilar a quien lo hace.
- **Personalidad:** guardián profesional. Segura sin presumir, técnica sin ser fría y siempre del lado del cliente. Arquetipos: el Cuidador y el Sabio.

| Audiencia | Mensaje | Prueba |
|---|---|---|
| Dueño de casa de alto valor | Never think about your roof again. Every layer documented, every decision explained. | Propuesta con lo que el techo necesita y lo que no |
| Property managers y HOA | Fewer surprises for the people you answer to. | Reporte diario con fotos y un responsable por edificio |
| Contratistas y desarrolladores | Written scope, schedule and cost before we start. | Alcance, calendario y permisos por escrito |
| Vecinos de la obra | A note from the crew working next door. | Aviso con horario, duración y teléfono del responsable |
| Clientes actuales | Same family. Same crew. A new name. | Carta de Juan sobre el cambio de nombre |

---

## 2. Sistema visual

Los tokens están en `tokens.css`. Las reglas:

- **Colores:** Deep Pacific `#1C2527` (40 %), Coastal Fog `#E4E2DD` (24 %), Slate `#545C5F` (12 %), Marine Layer `#9DA6A8` (10 %), Iron Oxide `#963722` (8 %), Bridge Orange `#D86C4D` (6 %). Los dos acentos van **solo** en CTA, numeración y detalles, nunca como fondo grande. Nada de rojo con negro de contratista, nada del azul "de confianza", nada de blanco puro `#fff` como fondo: usa Coastal Fog.
- **Tipografía:**
  - **Archivo Expanded Bold** en MAYÚSCULAS para titulares cortos.
  - **Archivo** Light, Regular o Bold para párrafos.
  - **IBM Plex Mono** para etiquetas, datos, números, eyebrows, botones y campos de formulario. Es la "bitácora de obra" y aparece en todas las secciones.
- **Radio de borde 0** en todo: botones, tarjetas, inputs e imágenes. Cortes limpios.
- **Retícula en tercios horizontales**, nunca mitades. Con poca información, la foto ocupa 2/3 y el texto 1/3; con mucha, al revés (`11_reticula_tercios.png`). El corte entre foto e información es un borde limpio contra fondo sólido, sin línea.
- **Línea con muescas** (`.notched-line` en tokens.css; ver `04_linea_con_muescas_reglas.png` y `10_recursos_graficos_bitacora.png`): barra sólida con cortes pequeños y regulares en el borde inferior.
  - Va **debajo** del logo o de un titular de marca, nunca suelta como divisor decorativo.
  - Mide lo mismo que el texto, llega a la orilla o termina con margen simétrico.
  - Las muescas se repiten, nunca se estiran.
- **Print del Bay Area** (`assets/print_bay_area_vector.svg`, `07_print_bay_area_uso.png`): textura de fondo en bloques horizontales grandes.
  - Siempre anclado a la derecha, tocando los bordes derecho, superior e inferior del bloque.
  - Una sola tinta: líneas en Coastal Fog al 15–25 % sobre Deep Pacific, o líneas Deep Pacific sobre Fog.
  - Nunca en bloques verticales o angostos (en móvil, ocúltalo o recórtalo a lo ancho).
- **Ilustración con líneas** (Golden Gate, Bay Bridge, colinas): masas con líneas horizontales y cables punteados, en una sola tinta. Se usa en el CTA final y en el 404. Nunca íconos de casitas o techos.
- **Anotación técnica:** `no. 2026-0142 · project lead · juan o.` en Plex Mono y en Iron Oxide o Bridge Orange.
- **Tablas de bitácora** (`.log-table`): solo líneas horizontales, etiqueta a la izquierda y dato a la derecha.
- **Fotografía** (`12_estilo_fotografico.png`):
  - Luz gris y difusa (niebla, lluvia, nublado). Nunca cielo azul de postal ni HDR.
  - El borde del techo arriba del encuadre, con solo una franja de cielo.
  - Obra real con dignidad: lonas, imán para clavos, arneses.
  - Capas de cerca: madera, membrana, flashing y clavos.
  - Si una foto del cliente es demasiado saturada o azul, aplica un tratamiento sutil y consistente (desaturar entre 15 y 25 % y un overlay Deep Pacific entre 10 y 20 %), sin que parezca filtro.
- **Logo:**
  - En el header va la **versión de un renglón**: "PACIFIC COASTLINE" en Archivo Expanded, la línea con muescas debajo y "ROOFING" en Plex Mono pequeño y espaciado, alineado a la derecha bajo la línea (`03_logo_un_renglon.png`).
  - El descriptor `Formerly J.O. Roofing` va en Plex Mono en el espacio libre de la izquierda, bajo la línea.
  - El logo principal de tres renglones (`assets/logo_principal_vector.svg`) va en el footer y en About.
  - El monograma PCR (`assets/monograma_PCR_sobre_deep_pacific.svg`) es el favicon y el apple-touch-icon.
  - Si el vector del logo pesa demasiado o trae basura, recrea el wordmark con texto en vivo (Archivo Expanded y Plex Mono) más `.notched-line`, igual al PNG de referencia.

**Movimiento** (discreto, como la marca, que es serena):

- La línea con muescas se "dibuja" de izquierda a derecha al entrar en vista (scaleX 0→1, 600 ms, `--ease`).
- Las fotos entran con fade y un desplazamiento de 12 px.
- El print del Bay Area tiene un parallax leve (máximo 20 px).
- El corte del techo (§5.4) es la única animación protagonista.
- Nada de carruseles automáticos, cintas o marquees en movimiento, video de fondo obligatorio ni contadores animados.
- Todo respeta `prefers-reduced-motion`.

---

## 3. Voz y copy (todo el contenido público va en INGLÉS)

- Habla como un responsable de obra que explica: calma, datos concretos y siempre qué sigue.
- Frases cortas con ritmo de bitácora. Primero el hecho, luego la acción y después lo que significa para el cliente.
- Primera persona del plural. **Sin signos de exclamación ni superlativos.**
- Verbos: *inspect, explain, protect, document, finish, clean up*.
- Los titulares de valor pueden cerrar con punto, como DPR (*Holding the line.*).

**Frases aprobadas.** Úsalas antes de inventar:
Holding the line. · The line between your home and the weather. · Nothing hidden overhead. · Every layer, documented. Every decision, explained. · One project lead. From first visit to final walkthrough. · Judge us by what we leave. · Your property gets covered before your roof gets opened. · We'll tell you what your roof needs. And what it doesn't. · We don't leave until the site is cleaner than we found it. · Never think about your roof again. · Clear answers. Clean sites. Solid roofs.

---

## 4. Datos del negocio

| Dato | Valor | Estado |
|---|---|---|
| Nombre | Pacific Coastline Roofing | Aprobado por 828 |
| Descriptor de transición | Formerly J.O. Roofing | Usar de 6 a 12 meses en header, footer y schema |
| Teléfono principal | **(415) 629-8604**, `tel:+14156298604` | Del sitio actual. Va en header, CTA, botón de llamada en móvil, schema y Google |
| Teléfonos secundarios | (415) 715-4042 (oficina) y (415) 368-8942 | Del sitio actual. Solo en Contact |
| Correo | `[CONFIRMAR]` | El actual es info@joroofinginc.com; el de Yahoo no se publica |
| Dirección | `[CONFIRMAR]` | El sitio viejo muestra SF (197 Desmond St) y Alameda (1059 Santa Clara Ave). Hay que publicar solo una |
| Dominio | `[CONFIRMAR]` | Los mockups usan pcroofing.com |
| Licencia CSLB | `CSLB Lic. #[CONFIRMAR]` | Los mockups dicen #000000; no publicar ese número |
| Historia | Juan está en el oficio desde 2006 y fundó la empresa en 2022; empezó con la cocina como oficina; hoy la planta baja de su casa es bodega y oficina | Confirmado |
| Servicios | Instalación, reemplazo, reparación y mantenimiento; residencial y comercial | Confirmado |
| Sistemas | Shingle, metal, teja, TPO, techos planos y canaletas | Confirmado |
| Zona | Área de la Bahía de San Francisco | Ciudades exactas `[CONFIRMAR]` |
| Reputación | Diamond Certified: calificación 5.0 con base en 35 encuestas a clientes verificados | Real, pero está a nombre de J.O Roofing; confirmar el uso con el nombre nuevo |

**Nunca inventes:** años de empresa, número de proyectos, porcentajes, reseñas, testimonios, garantías, precios, financiamiento ni certificaciones. Lo que falte va como placeholder visible: `[CONFIRMAR: …]`. Los teléfonos 555 de los mockups no van en el sitio.

---

## 5. Home: estructura

Referencia visual del hero: `19_MOCKUP_WEB_HERO.png`. Referencia de piezas: `18_redes.png`, `14_yard_sign.png` y `15_door_hanger_vecinos.png`.

**5.0 Header** (fijo y compacto al hacer scroll)
- Logo de un renglón con `Formerly J.O. Roofing` debajo.
- Navegación en Plex Mono minúsculas: `services · how we work · projects · commercial · about`.
- A la derecha, `(415) 629-8604` y el botón `Schedule an inspection`.
- Fondo transparente sobre el hero; Deep Pacific sólido al hacer scroll.

**5.1 Hero** (alto completo, fondo Deep Pacific con foto de techo de metal con niebla y colinas, overlay Deep Pacific del 55 al 70 %)
- Columna izquierda (2/3):
  - Eyebrow en Plex Mono.
  - H1 en Archivo Expanded.
  - Subtítulo en Archivo Light.
  - Dos botones.
  - Tres promesas numeradas en Plex Mono, cada una con su número en Bridge Orange y una línea fina arriba.
  - `CSLB Lic. #` pequeño.
- Columna derecha (1/3): tarjeta Coastal Fog con el formulario.
  - Título en Archivo Expanded y una barra Iron Oxide corta encima.
  - Subtítulo en Plex Mono.
  - Campos con solo línea inferior y etiqueta en Plex Mono.
  - Botón Deep Pacific a todo el ancho.
- En móvil, el formulario baja debajo del hero y en el hero queda un botón que hace scroll a él.

**5.2 Barra de confianza** (Coastal Fog, una línea, Plex Mono)
- Sello de Diamond Certified con "5.0 · 35 verified customer surveys", el número de licencia CSLB y los logos de fabricantes **solo si están confirmados** (ver §9).
- Sin carrusel.

**5.3 Dos puertas: Residential / Commercial** (dos bloques lado a lado en desktop)
- Cada uno lleva foto real, eyebrow, titular, el mensaje de su audiencia y un link.
- Al hacer hover, la foto se acerca un 3 % y la línea con muescas se extiende.

**5.4 ELEMENTO FIRMA: "WHAT'S REALLY UP THERE?"** (fondo Deep Pacific)
- Una sección fija (sticky) que, con el scroll, arma un **corte del techo capa por capa**. Es la versión web del diagrama de la papelería (`16_papeleria_corte_techo.png`) y del post `18_redes.png`.
- Capas, de abajo hacia arriba: `01 rafters` → `02 decking` → `03 underlayment` → `04 flashing` → `05 roofing`.
- Cada capa entra con su etiqueta en Plex Mono (número en Bridge Orange), una línea explicativa y, si existe, una foto real de esa capa en un recuadro al lado.
- Al final aparece `Nothing hidden overhead.` y el link `See how we work`.
- Implementación: SVG con capas como `<g>` y transform/opacity controlados por scroll (scroll-driven animations con fallback de IntersectionObserver).
- Con `prefers-reduced-motion` o en móvil angosto: lista estática numerada con el diagrama completo.

**5.5 How we work** (fondo Coastal Fog, tres columnas)
- `PROTECT IT.` / `EXPLAIN IT.` / `LEAVE IT BETTER.`, cada columna con foto real (lonas en el jardín / Juan explicando / imán para clavos).
- Debajo, la tabla de bitácora (`.log-table`) estilo yard sign.

**5.6 Projects**
- De 3 a 6 fichas tipo Baker Roofing, con foto, etiqueta (`residential` / `commercial`), ciudad, sistema y `no. 2026-0XXX` en Plex Mono.
- A diferencia de Fidelity Roof, cada ficha dice **qué se hizo**: alcance en una línea.
- Si no hay proyectos confirmados, usa la galería real (§9) en una cuadrícula 3×2 con pie en Plex Mono, sin inventar ciudades.

**5.7 Patrimonio** (fondo Deep Pacific con el print del Bay Area anclado a la derecha)
- Bloque editorial sobre seguros, incendio y valor de reventa, con 3 links a Resources.

**5.8 Historia** (foto de Juan: 1/3 o 2/3 según el texto)
- Narrativa corta, firma de Juan en Plex Mono y `Same family. Same crew. A new name.`

**5.9 Reseñas / Diamond Certified**
- Una cita real tomada del reporte de Diamond Certified, con link al reporte. **No** pongas widgets de estrellas falsas ni cifras que no estén verificadas.

**5.10 CTA final** (Coastal Fog con la ilustración del Golden Gate en líneas)
- Titular, subtítulo, botón y teléfono.

**5.11 Footer** (Deep Pacific)
- Logo de tres renglones, `Formerly J.O. Roofing`, teléfono, correo, dirección, `CSLB Lic. #`, columnas de links (Services, Systems, Company, Resources), redes activas y `© 2026 Pacific Coastline Roofing`.

---

## 6. Home: copy exacto (inglés)

```
[HEADER]
Pacific Coastline / ROOFING
Formerly J.O. Roofing
nav: services · how we work · projects · commercial · about
(415) 629-8604   [Schedule an inspection]

[HERO]
eyebrow:  residential and commercial roofing / san francisco bay area
H1:       THE LINE BETWEEN YOUR HOME AND THE WEATHER.
sub:      Clear answers, protected properties and one project lead,
          from the first visit to the final walkthrough.
btn 1:    Schedule an inspection
btn 2:    See how we work
01  we tell you what your roof doesn't need
02  your property is covered before we start
03  one project lead, start to finish
CSLB Lic. #[CONFIRMAR]

[FORM CARD]
SCHEDULE AN INSPECTION
no pressure, just a clear answer.
full name · email · phone · property address ·
project type (residential / commercial / not sure) · tell us about your roof
[REQUEST INSPECTION]
success: Thank you. We received your request. Juan's team will review it and call you to schedule.
error:   We couldn't send your request. Please try again or call (415) 629-8604.

[TRUST BAR]
Diamond Certified · 5.0 · 35 verified customer surveys
CSLB Lic. #[CONFIRMAR] · Formerly J.O. Roofing

[TWO DOORS]
eyebrow: residential
H3: YOUR HOME, COVERED.
Never think about your roof again. Every layer documented, every decision explained.
→ Residential roofing

eyebrow: commercial
H3: YOUR BUILDING, ON SCHEDULE.
Written scope, schedule and cost before we start. Fewer surprises for the people you answer to.
→ Commercial roofing

[SIGNATURE: WHAT'S REALLY UP THERE?]
eyebrow: what's really up there
H2: WHAT'S REALLY UP THERE?
intro: Most people never see their roof. We show you every layer before we close it.
01 rafters       The structure that carries everything above it.
02 decking       The surface every other layer depends on. We replace damaged boards before we build on them.
03 underlayment  The water barrier beneath the roofing. You never see it. We photograph it.
04 flashing      Where most leaks begin: walls, chimneys, vents and valleys.
05 roofing       Shingle, metal, tile or membrane. The layer you see, installed over a sound system.
close: Nothing hidden overhead.
→ See how we work

[HOW WE WORK]
eyebrow: how we work
H2: PROTECT IT. EXPLAIN IT. LEAVE IT BETTER.
PROTECT IT.        Your property gets covered before your roof gets opened. Gardens, walkways and facades first. Neighbors get a note.
EXPLAIN IT.        We'll tell you what your roof needs. And what it doesn't. Every decision in writing, every layer photographed.
LEAVE IT BETTER.   We don't leave until the site is cleaner than we found it. Magnetic sweep every afternoon. Final walkthrough with you.
log table:
  project lead   on site every day
  site           cleaned every afternoon
  nails          magnetic sweep every afternoon
  records        every layer photographed before it's closed
→ Learn how we work

[PROJECTS]
eyebrow: projects
H2: JUDGE US BY WHAT WE LEAVE.
card: no. 2026-0XXX · [residential|commercial] · [city] · [system]
      one line of scope  [CONFIRMAR con fotos/proyectos reales]
→ View all projects

[PATRIMONIO]
eyebrow: your roof and your property
H2: YOUR ROOF DECIDES MORE THAN YOU THINK.
In California, your roof shapes whether your home can be insured, what it's worth when you sell,
and how it stands up to wildfire season. We help you understand where yours stands.
links: Your insurer flagged your roof. What now? · Roofs, embers and Zone 0 · When a reroof must be a cool roof

[STORY]
eyebrow: our story
H2: SAME FAMILY. SAME CREW. A NEW NAME.
Juan Osorio started roofing in 2006. In 2022 he opened his own company, with the kitchen
table as the first office and every job coming from a referral. He wanted to build something
his family would be proud to carry on. J.O. Roofing is now Pacific Coastline Roofing.
The people on your roof are the same.
signature (mono): juan osorio · founder, project lead
→ Read our story

[REVIEW]
"[cita real del reporte Diamond Certified]"
Verified customer · Diamond Certified
→ Read the Diamond Certified report

[FINAL CTA]
H2: NEVER THINK ABOUT YOUR ROOF AGAIN.
Tell us about your property. We'll give you a clear answer, including what your roof doesn't need.
[Schedule an inspection]   or call (415) 629-8604

[FOOTER]
Holding the line.
```

---

## 7. Páginas internas (mantén la arquitectura existente y aplica el sistema)

Arquitectura base: Home · Residential · Commercial · Services (Installation, Replacement, Repair, Maintenance, Gutters) · Roofing Systems (Asphalt Shingle, Metal, Tile, TPO, Flat) · How We Work · Projects · About · Service Areas · Resources · Contact.

- **How We Work** (fusiona Process y Quality): mantra, proceso en 5 pasos (`01 listen & assess · 02 explain the options · 03 coordinate · 04 protect & execute · 05 complete & clean up`), tabla de bitácora, muestra del **Roof Record** (la carpeta de cierre con fotos por capa, materiales y documentos; ver `16_papeleria_corte_techo.png`) y el aviso para vecinos (`15_door_hanger_vecinos.png`).
- **Residential:** H1 `YOUR HOME, COVERED.` Incluye la sección *A note from the crew working next door.* con un door hanger maquetado en HTML (hours / duration / cleanup / nails / questions).
- **Commercial:** H1 `COMMERCIAL ROOFING BUILT AROUND YOUR BUILDING.` Mensajes para property managers y GCs. Formulario B2B: company, role, property type, timeline y adjunto opcional de specs. Línea: *We specify CRRC-rated products when the California Energy Code requires a cool roof.* `[CONFIRMAR con Juan]`.
- **Sistemas:** cada página abre con un mini corte de capas propio de ese sistema (reutiliza el componente de §5.4 en versión estática). Aclara que TPO es una membrana y flat roofing es una configuración del techo.
- **About:** logo de tres renglones grande, historia en tres momentos (2006 oficio · 2022 empresa propia · hoy PCR), foto de Juan y equipo, misión y visión:
  - Mission: *Protect Bay Area homes and buildings with roofs done right, caring for the whole property and explaining every decision, from the first visit to the final walkthrough.*
  - Vision: *Become the Bay Area roofing company people can hire without having to watch, and build a family legacy the next generation can carry on.*
- **Resources:** artículos con autor real y fecha. Los prioritarios están en §10.
- **404:** ilustración del Golden Gate en líneas + `This page didn't hold the line.` + link al home.

---

## 8. Prohibido (búscalo con grep en todo el repo y elimínalo)

- Las palabras: `best`, `#1`, `number one`, `unbeatable`, `luxury`, `exclusive`, `premium` como adjetivo de venta, `call now`, `before it's too late`, `quality you can trust`, `don't wait`, `limited time` y signos `!`.
- `FREE inspection` o `free estimate` como gancho. El CTA es *Schedule an inspection*.
- `Financing available` (no está confirmado).
- `Licensed, bonded & insured` como titular. Solo va como dato en el footer junto a la licencia.
- Cintas o marquees, contadores animados (`0+`, `257+`, `20+ years`), carruseles automáticos y video de fondo pesado.
- Fotos de stock presentadas como proyectos propios. Si usas stock de ambiente (niebla, colinas), que nunca muestre "obra de PCR".
- Formularios duplicados en la misma página y anclas que no existen.
- Cualquier rastro de la página `/geo` del sitio viejo ("Resource Control Room / AI visibility"). Era una herramienta interna expuesta.
- Teléfonos `555`, `#000000` y `pcroofing.com` mientras el dominio no esté confirmado (usa la variable del dominio o un placeholder).
- Guiones largos (—) en el copy. Es regla de estilo de 828.

---

## 9. Qué rescatar del sitio actual (joroofinginc.com)

| Activo | Dónde está | Uso en el sitio nuevo |
|---|---|---|
| **Fotos reales de obra** (cientos) | `https://joroofinginc.com/gallery`. Las imágenes están en Firebase Storage, bajo la ruta `clientesimages.appspot.com/o/Paginas/63349051b29794d6fd799dc6/gallery/`. Categorías: *Slate roof repair*, *Waterproofing system Deck*, *Roof repair* | Descarga y cura entre 30 y 50 con el estilo fotográfico de §2. Prioriza capas abiertas, protección del jardín, cuadrilla trabajando y techos terminados con luz gris. Pásalas a WebP/AVIF con alt descriptivo. Lista las elegidas en `AUDIT.md` para que 828 confirme los derechos de uso |
| Diamond Certified | https://www.diamondcertified.org/report/jo-roofing-inc/ | Barra de confianza, cita real y link |
| Fabricantes | El sitio viejo enlaza GAF, Brava Roof Tile, Mule-Hide y NRCA. En su video, Juan menciona GAF, Brava, Mule-Hide TPO y CertainTeed | Logos **solo** cuando 828 confirme la certificación. Mientras tanto, `[CONFIRMAR]` |
| Reseñas | Google: https://g.page/r/CR1GOpiRHNPXEBM/review · Yelp: https://www.yelp.com/biz/jo-roofing-san-francisco-2 · Houzz: https://www.houzz.com/pro/joroofinginc/__public | Link a "Leave a review" en el footer y la página de gracias |
| Redes | facebook.com/joroofinginc · youtube (canal UC8kffwajiyg4dBU3yk8-JdA) · tiktok @www.joroofinginc.com · x.com/JORoofingInc1 · pinterest joroofingcompany | Footer: solo las activas |
| Chat | Widget con WhatsApp, texto y llamada | Si se mantiene, restílalo con la marca (Deep Pacific y Plex Mono) |
| Roofr Instant Estimator | app.roofr.com/instant-estimator/… | **No** va en el hero. Solo como herramienta secundaria si 828 lo aprueba |

**Redirecciones 301** (archivo de redirects del framework):

```
/about                                                  -> /about/
/services                                               -> /roofing-services/
/gallery                                                -> /projects/
/contact                                                -> /contact/
/blog                                                   -> /resources/
/blog/:slug                                             -> /resources/   (o al artículo equivalente si existe)
/geo                                                    -> /service-areas/
/geo/tile-roofing-san-francisco-ca                      -> /tile-roofing/
/geo/flat-roofing-installation-san-francisco-ca         -> /flat-roofing/
/geo/asphalt-shingle-roofing-installation-san-francisco-ca -> /asphalt-shingle-roofing/
/geo/metal-roofing-san-francisco-ca                     -> /metal-roofing/
/geo/tpo-roofing-san-francisco-ca                       -> /tpo-roofing/
```

---

## 10. Contenido con tendencia 2026 (para Resources y el bloque de patrimonio)

No prometas resultados con aseguradoras ni cumplimiento normativo. Explica y ofrece una inspección documentada.

1. **Your insurer flagged your roof. What now?** Las aseguradoras de California evalúan la edad y la condición del techo, y el FAIR Plan limita la cobertura de reemplazo completo en casas de más de 25 años si el techo no se ha reemplazado. Además, hay no renovaciones basadas en fotos aéreas. El ángulo: un reporte con fotos reales por capa.
2. **Roofs, embers and Zone 0.** El Board of Forestry aprobó en noviembre de 2026 las reglas estatales de Zone 0 (5 pies alrededor de la casa). Techos Clase A, canaletas limpias y detalles de borde. Es relevante para Marin, Oakland Hills y el East Bay.
3. **When a reroof must be a cool roof.** Desde el 1 de enero de 2026, el Energy Code exige cool roof en reroofs de más del 50 % del techo (método prescriptivo). Es relevante para TPO y comercial.
4. **Repair or replace? How we decide, and how we tell you.**
5. **What to expect during your roofing project** (con la bitácora y el Roof Record).

---

## 11. SEO, técnico y QA (criterios de aceptación)

- **Nombre:** usa siempre "Pacific Coastline Roofing" completo en `<title>`, H1 de About, schema y Open Graph. Existe *Pacific Coast Roofing Service* en el Bay Area, así que no uses "PCR" solo como nombre de búsqueda.
- **Schema `RoofingContractor`:** `name: "Pacific Coastline Roofing"`, `alternateName: "J.O. Roofing"`, `telephone: "+1-415-629-8604"`, `areaServed` solo con áreas confirmadas, `sameAs` con los perfiles de §9. Sin `aggregateRating` hasta tener reseñas propias verificables.
- **Titles:**
  - Home: `Pacific Coastline Roofing | Bay Area Roofing Contractor (Formerly J.O. Roofing)`.
  - Servicios: `[Service] in the Bay Area | Pacific Coastline Roofing`.
- **Rendimiento:** LCP ≤ 2.5 s (hero en AVIF con `fetchpriority="high"` y sin video), INP ≤ 200 ms, CLS ≤ 0.1. Fuentes con `font-display: swap` y preload solo de las usadas en el hero.
- **Accesibilidad:** contraste AA (Coastal Fog sobre Deep Pacific pasa; revisa Marine Layer sobre Fog en textos pequeños), foco visible, labels reales en inputs, alt descriptivo, navegación por teclado del corte del techo y orden lógico de H1, H2 y H3.
- **Formularios:** validación, estados de éxito y error, sin captcha visible si se puede (honeypot), destino de correo o CRM configurable y evento GA4 `generate_lead` solo tras un envío exitoso. También eventos de `click_to_call`.
- **Responsive:**
  - En 375 px, el hero no corta el H1 y el formulario queda debajo.
  - El print del Bay Area se oculta en anchos menores a 768 px.
  - El corte del techo pasa a lista estática.
  - Hay un botón de llamada fijo en la parte inferior del móvil, que no tapa contenido.
- **Checklist visual antes de entregar** (toma capturas en 1440 px y 375 px y compáralas con `19_MOCKUP_WEB_HERO.png` y `18_redes.png`):
  - [ ] El hero se lee como el mockup de Ana: oscuro, con niebla, titular en Expanded, formulario Fog a la derecha y tres promesas numeradas.
  - [ ] Cada sección usa Plex Mono en algún dato o etiqueta.
  - [ ] La línea con muescas aparece bajo el logo y bajo los titulares de marca, nunca como divisor suelto.
  - [ ] Ningún fondo es blanco puro; ningún botón ni tarjeta tiene esquinas redondeadas.
  - [ ] Los acentos naranja y óxido no pasan de 15 % del área visible en ninguna pantalla.
  - [ ] No queda ninguna palabra ni elemento de §8.
  - [ ] Los placeholders `[CONFIRMAR]` están listados al final de `AUDIT.md`.

---

## 12. Referencias de benchmark (para el criterio, no para copiar)

- **DPR Construction (dpr.com):** foto grande, una frase y un solo CTA en el hero. Valores como titulares cortos con punto. Pocos CTAs que compitan. → El tono de PCR.
- **Baker Roofing (bakerroofing.com):** fichas de proyecto con foto, etiqueta de sector, nombre y ubicación. Residencial y comercial separados. → El formato de Projects.
- **Tecta America (tectaamerica.com):** casos de estudio por proyecto y servicios de mantenimiento y gestión del techo para comercial. → El lenguaje de Commercial, si Juan lo confirma.
- **Mr. Roofing (mrroofing.net, competidor en el Bay Area):** 4.9 con 90 reseñas, desde 1989, y un gerente de proyecto asignado, pero con banners de descuento y financiamiento repetidos. → PCR gana con *one project lead*, bitácora y cero descuentos.
- **Fidelity Roof (fidelityroof.com, Oakland):** muro de fabricantes y una línea "Historic & Landmark", pero sus fichas de proyecto no tienen alcance y sus contadores salen en "0+". → PCR muestra el alcance y nunca usa contadores.
- **Sitios de 828 (AJS Roofing, AR Roofing):** lo bueno es el proceso con documentación fotográfica, el formulario en el home y la historia del dueño. Lo que **no** se repite: video de fondo, marquees, "free inspection" cinco veces, secciones y formularios duplicados. PCR tiene que verse distinto a esos sitios.
