# Cabeceras de seguridad (Cloudflare)

Pack aprobado por Ángel el 18 dic 2026 y aplicado ese mismo día. Nada de fuentes ni otros cambios de rendimiento; eso espera a la revisión del 11 ene 2027.

## Regla

- Zona de Cloudflare: `potenciatuempresa.com`
- Tipo: Transform Rules → Modify Response Header
- Nombre: `Cabeceras de seguridad`
- Expresión de coincidencia (solo dominio principal y `www`, para no tocar los subdominios de utilidades como `clientflow`, `gestion`, `edu`, `eda` o `happyschedule`):

```text
(http.host eq "potenciatuempresa.com") or (http.host eq "www.potenciatuempresa.com")
```

## Operaciones

Establecer estático:

| Cabecera | Valor |
| --- | --- |
| `X-Content-Type-Options` | `nosniff` |
| `Referrer-Policy` | `strict-origin-when-cross-origin` |
| `X-Frame-Options` | `SAMEORIGIN` |
| `Content-Security-Policy` | `upgrade-insecure-requests; frame-ancestors 'self'` |
| `Permissions-Policy` | `camera=(), microphone=(), geolocation=(), payment=(), usb=(), fullscreen=(self)` |

Eliminar:

- `x-powered-by`
- `platform`
- `panel`

Notas:

- La CSP conserva la directiva que ya servía el origen (`upgrade-insecure-requests`) y solo añade `frame-ancestors 'self'`.
- `Permissions-Policy` no toca `autoplay` y deja `fullscreen=(self)`.
- Antes de aplicar `SAMEORIGIN` / `frame-ancestors 'self'` se comprobó que las utilidades se enlazan (no se incrustan en iframe) desde las páginas de herramientas y viven en sus propios subdominios, fuera del alcance de la regla; no hizo falta exceptuar ninguna ruta. La vista previa del editor de Elementor es del mismo origen y sigue cargando.
- `x-turbo-charged-by: LiteSpeed` sigue presente: no formaba parte del pack aprobado.

## Verificación (18 dic 2026)

- securityheaders.com: home `https://potenciatuempresa.com/` pasa de **C** a **A+**; `https://potenciatuempresa.com/contacto/` también **A+**. En ambas respuestas aparecen las cinco cabeceras establecidas con los valores exactos de arriba y ya no aparecen `x-powered-by`, `platform` ni `panel`.
- Home y `/contacto/` cargan con normalidad; el banner de cookies se muestra y responde (rechazar cierra el banner y queda «Gestionar cookies»).
- El enlace a Cal.com de `/contacto/` (`https://cal.com/skaldcraft-qyjnsb/15min`) carga la página de reserva.
- El editor de Elementor carga con su vista previa.
- Utilidades comprobadas: `clientflow.potenciatuempresa.com` carga y `happyschedule.potenciatuempresa.com` redirige a `/herramientas/happyschedule/`, que carga.
