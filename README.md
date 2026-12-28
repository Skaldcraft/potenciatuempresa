# Potencia tu Empresa

> IA fácil y asequible para profesionales independientes, clínicas y centros de salud y negocios locales vinculados a salud.

Código del sitio [potenciatuempresa.com](https://potenciatuempresa.com/): un espacio web de venta de servicios de asesoría en IA y de utilidades digitales (HappySchedule, EverPost, ClientFlow, Formadores en salud). Es un proyecto de la marca Skaldcraft.

El sitio funciona sobre **WordPress + Astra + Elementor**. Este repositorio contiene el **tema hijo** y las herramientas de trabajo; no es una aplicación.

## Qué hay aquí y qué no

| En este repositorio | Fuera del repositorio |
|---|---|
| Tema hijo `astra-child/` (PHP, CSS, JS) | Contenido de páginas y entradas (Elementor, en la base de datos de WordPress) |
| Flujo de despliegue (GitHub Actions) | Plugins y sus ajustes (SEO, medición, caché), configuración de WordPress |
| Guía de estilo y plantilla de landings (`skills/`) | Hosting, DNS y CDN |
| | Las aplicaciones de cada utilidad, que viven en subdominios propios |

Consecuencia práctica: **un cambio de texto o de maquetación en una página no pasa por este repositorio**; un cambio de comportamiento, de SEO, de medición o de estilo global, sí.

## Estructura

```
.
├── astra-child/                  Tema hijo de Astra (lo único que se despliega)
│   ├── functions.php             Lógica del sitio: SEO, medición, consentimiento, redirecciones, herramientas
│   ├── inc/
│   │   ├── herramientas.php          Registro único de utilidades
│   │   └── herramientas-listado.php  Shortcode [potencia_herramientas]
│   ├── assets/
│   │   ├── potencia-ce.css       Sistema visual del sitio (clases ce-*)
│   │   ├── potencia-ce.js        Aparición suave al hacer scroll (ce-reveal)
│   │   └── downloads/            CSS y JS de la página /recursos/
│   ├── footer.php · single.php · page-recursos.php
│   └── style.css                 Cabecera del tema; su versión dispara la purga de caché
├── skills/                       Guía para generar páginas con IA (no se despliega)
│   ├── potencia-style-builder/       Reglas de estilo, plantilla de landing y verificador
│   └── potencia-style-builder-portatil.md   La misma guía en un solo archivo, para otros modelos
└── .github/workflows/deploy.yml  Despliegue a producción
```

## Despliegue

1. Cada `push` a `master` (o el lanzamiento manual del workflow) sube por FTP **solo el contenido de `astra-child/`** al tema del servidor.
2. Después se lanza una petición que purga la caché de LiteSpeed.
3. **Sube la versión (`Version`) de `astra-child/style.css` en cada despliegue.** El tema purga toda la caché la primera vez que ve una versión nueva; sin ese cambio, las páginas pueden seguir sirviendo el marcado antiguo.
4. Para deshacer un cambio: revertir el commit y volver a empujar.

Reglas derivadas:
- **Todo lo que esté dentro de `astra-child/` queda publicado** en una URL pública. No guardar ahí documentación, plantillas con marcadores ni scripts de trabajo; para eso está `skills/`.
- Las credenciales del despliegue están en los secretos del repositorio; nunca en el código.
- El repositorio es público: no incluir en él datos de clientes, precios internos ni claves.

## Utilidades (herramientas)

Cada utilidad tiene **dos partes**: su *landing* en el dominio principal (`/herramientas/<slug>/`, una Entrada de WordPress) y su *aplicación* en un subdominio (`<slug>.potenciatuempresa.com`).

`inc/herramientas.php` es la **fuente única de verdad**: URLs, estado, título y resumen de la tarjeta, icono, fecha y redirecciones. No duplicar esos datos en Elementor ni en el plugin de SEO.

- **Estados:** `activa` (aparece en la web) y `en revisión` (no aparece en listados).
- **Listado:** el shortcode `[potencia_herramientas]` muestra las activas, de la más reciente a la más antigua; `limite="3"` limita el número (se usa en la home).
- **Rutas:** el tema registra `/herramientas/<slug>/` para las Entradas que son herramientas y gestiona su enlace permanente y las redirecciones desde URL antiguas.
- **Añadir una utilidad:** completar la entrada del registro, crear la Entrada con el mismo `slug`, generar la landing con la guía de `skills/`, pasar el estado a `activa` y guardar los enlaces permanentes (Ajustes → Enlaces permanentes). Pasos detallados en `skills/potencia-style-builder/references/landing-utility.md`.

## Estilo y landings

El sistema visual está en `astra-child/assets/potencia-ce.css` (prefijo `ce-`) y lo carga el tema en todo el sitio. Las reglas, los patrones de sección y la plantilla de landing para utilidades están en `skills/potencia-style-builder/`:

- `SKILL.md`: criterios únicos de diseño y flujo de trabajo.
- `references/`: patrones de sección, sistema de diseño, guía de WordPress/Astra y reglas de las landings de utilidades.
- `assets/plantilla-landing-utilidad.html`: plantilla adaptable.
- `scripts/verificar_pagina.py`: comprobación de una página generada (`--tipo pagina|utilidad`, `--render` para capturas).

La guía tiene una copia del CSS del tema para poder renderizar en local. **Cada vez que cambie `potencia-ce.css`, copiarlo de nuevo:**

```
cp astra-child/assets/potencia-ce.css skills/potencia-style-builder/assets/potencia-ce.css
```

## SEO, medición y privacidad

Las decisiones están comentadas en `functions.php`. Resumen:

- **Indexación:** archivos de etiquetas y autores, la página de test completado y `/recursos/` (mientras no esté publicada) van en `noindex` y fuera del sitemap. `/recursos/` se publica cambiando la constante `POTENCIA_RECURSOS_PUBLICADO`.
- **Rastreo:** `robots.txt` se amplía desde el tema (feeds, etiquetas, autores, acceso de WordPress).
- **Metadatos:** títulos y descripciones de las páginas que lo necesitan se sobrescriben desde el tema.
- **Redirecciones:** las URL antiguas o rotas se redirigen con 301 desde el tema (`potencia_redirect_known_404s` y el registro de herramientas). No crear la misma redirección en el plugin de SEO.
- **Medición:** eventos GA4 `generate_lead` (envío correcto del formulario), `contact` (clics en teléfono, WhatsApp, email, reserva y acceso directo al formulario), `contact_form_start`, `booking_start` y `tool_start`, todos condicionados al consentimiento de analítica.
- **Consentimiento:** banner de cookies propio con *Consent Mode v2*; las etiquetas de Google no usan almacenamiento de analítica ni publicidad sin permiso.
- **Rendimiento:** se elimina el script de emojis de WordPress.

## Estado actual

- `/recursos/` está en construcción y excluida del índice.
- EverPost y ClientFlow figuran como `en revisión` en el registro.

## Convenciones

- **Una sola fuente de verdad** para cada dato: el registro para las utilidades, el CSS del tema para el estilo.
- **Mensajes de commit descriptivos** y, cuando sea posible, un cambio por commit.
- Texto de la web en **español**, con comillas angulares «…» en citas y ejemplos.

## Licencia

@ Skaldcraft - Todos los derechos reservados
