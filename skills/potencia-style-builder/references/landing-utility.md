# Utility landing pages (`/herramientas/slug/`)

The landing of each utility (HappySchedule, EverPost, ClientFlow, edu…) is built from `assets/plantilla-landing-utilidad.html`, the approved EverPost landing turned into a flexible template. It follows the same visual system as every other page of the site (`SKILL.md` → Unified decisions), plus the utility modifier `ce-root--utility` (stylesheet v2.13): tighter type scale, 1160px container and the forest-green secondary accent. Wrapper: `<div class="ce-root ce-root--compact ce-root--utility">`; never drop `--utility` from the template. **The template serves the content: sections are removed, repeated or renamed to fit what the utility offers; nothing is invented to fill a slot.**

## 1. Intake sheet

Check the conversation, the `herramientas.php` registry and the utility's existing pages before asking. If something essential is missing, ask **once**, grouped.

| Data | Required | If missing |
|---|---|---|
| Name and `slug` (as in the registry) | Yes | Ask |
| Problem solved and target client profile | Yes | Ask |
| Real features / benefits (2–6) | Yes | Ask |
| User journey (2–6 steps) | Yes | Derive from the features and flag it as an assumption |
| URLs: app, signup, login, demo | Yes (at least the primary CTA) | Take from the registry; otherwise ask |
| 3:2 hero image | Yes | Use a provisional image and leave a «PROVISIONAL IMAGE» comment |
| Logo | No | Remove the brand card from the hero |
| Real usage examples (0–4) | No | Omit section 4 or use a no-example variant |
| Limits, guarantees, notices | **Yes if it handles personal data, generates content or recommends in health** | Ask; never write them from memory |
| Price and plans | No | Omit section 7 and the price lines; never invent |
| Real FAQs | No | Omit section 8 |

Blank sheet to paste: `Utility · slug · problem and audience · promise in one sentence · benefits (2–6) · journey steps (2–6) · examples (0–4: input → result) · limits and guarantees · price/plans · app/signup/login/demo URLs · images (3:2 hero, 1–2 at 4:3, logo) · real FAQs`.

## 2. Section map

| # | Section | Status | Answers | What makes it optional or adapts it |
|---|---|---|---|---|
| 1 | Hero | Required | «What is it and what do I do now?» | No logo → no brand card. Free demo → secondary button to the demo |
| 2 | Problem and benefits | Required | «Why should I care?» | 2–6 cards, one distinct idea each |
| 3 | How it works | Required | «How is it used?» | 2–6 steps. With 3 or 5, the last spans the full row (`grid-column:1 / -1`) |
| 4 | Demonstration | Optional (recommended) | «Does it really work?» | 1–4 examples of 2–4 steps; or 2 screenshots; or text + image only |
| 5 | Criteria and guarantees | Required for health utilities with data/content; else optional | «Can I trust it? Who decides?» | No image → single-column text; 2–6 points |
| 6 | Who it is for | Optional (recommended) | «Is it for me?» | Class `ep-who` only right before the closing |
| 7 | Plans | Optional | «How much?» | Only with confirmed price; 1–3 cards |
| 8 | FAQ | Optional | Doubts that block sign-up | 3–8 items; add the `FAQPage` JSON-LD |
| 9 | Closing | Required | Last push | Price line and login link optional |
| 10 | Structured data | Required | Search engines | `offers` only with confirmed price |

**Fixed order.** A section may be omitted, never reordered.

## 3. Flexibility: content rules

- **How many:** no number is sacred. Three examples belonged to EverPost; another utility may have one or none. Two solid cards beat four padded ones.
- **Labels and headlines** are editable and must talk about the utility. H2s are sentences with meaning, not generic labels.
- **Demonstration steps:** rename them to tell the real process (e.g. «Pedido recibido → Recordatorio enviado → Cita confirmada»). The last step is always the **result**.
- **Non-health utilities:** keep the structure, adapt the vocabulary («pacientes» → «clientes»). Simplify section 5 if there are no risks to explain, but keep a «you decide» sentence whenever AI is involved.
- **Background alternation:** after assembling, recompute: hero white, middle sections alternating `ce-section--canvas` / plain starting with canvas, closing navy. If removing a section leaves two equal backgrounds in a row, flip the next one. The demonstration uses `ce-section--soft` (soft green) instead of canvas: at most one per page, never next to a canvas section; if the demonstration is removed, no other section takes the soft-green background.
- **If a section asks for more than the content gives, delete it**; never stretch it.

## 4. Writing guide (Spanish copy)

- **H1:** the promise or the problem, not the name. «Tu próxima publicación no tiene por qué empezar de cero» yes; «EverPost, la plataforma de…» no.
- **Lead:** the recognisable problem and how the utility solves it, in 1–2 sentences.
- **Benefits:** title with a verb or result; concrete text with a usage example; no empty adjectives.
- **Steps:** imperative verb, real product order; the last step is the human decision when there is one.
- **Criteria:** verifiable statements («No se publica nada automáticamente»), not broad promises.
- **CTA:** verb + result («Crear mi cuenta gratis», «Probar la demo»); the closing button repeats the primary destination.
- **Guarantees line (hero):** 3 ideas separated by « · », ≤ 85 characters, all true.

## 5. WordPress and registry

1. Create a **Post** (not a Page) with `slug` = the registry's; the public URL is `/herramientas/slug/`. Keep it as draft and `noindex` until the status is `activa`.
2. Paste the HTML into an Elementor HTML widget. SEO title: `Nombre: qué hace | Potencia tu empresa` (≤ 60 chars); meta description ≤ 155 chars, the same as the JSON-LD. Canonical to the landing itself. Social image on the own domain.
3. Complete the entry in `inc/herramientas.php`:

```php
'slug' => array(
    'nombre'    => 'Nombre',
    'slug'      => 'slug',
    'estado'    => 'en revisión',      // switch to 'activa' when the landing is published
    'landing'   => '/herramientas/slug/',
    'anchor'    => 'planes',           // only if section 7 exists
    'app'       => 'https://slug.potenciatuempresa.com/',
    'login'     => 'https://slug.potenciatuempresa.com/login',
    'registro'  => 'https://slug.potenciatuempresa.com/registro',
    'demo'      => '',                 // URL or empty
    'precio'    => 'Fuente de verdad: la aplicación.',
    'marca'     => 'Skaldcraft',
    'titulo'    => 'Card title, ≤ 7 words',
    'resumen'   => 'Card summary, ≤ 20 words',
    'icono'     => 'calendario',       // calendario | marketing | educacion | pedidos (shortcode map)
    'fecha'     => 'YYYY-MM-DD',       // orders «the latest»
    'redirects' => array(),
),
```

4. On activation: Settings → Permalinks → Save; check `/herramientas/` and the home (`[potencia_herramientas]`).
5. App side: the subdomain root 301-redirects to the landing; `/login`, `/registro` and `/dashboard` get `noindex` and a canonical to the landing.
6. A new icon for the tools listing goes in the `potencia_herramientas_iconos()` map (separate from the icon library in `design-system.md`).

## 6. Final check

Before touching WordPress: keep the previous landing HTML (copy it from the widget) so you can roll back. The checker also reports off-palette colours, legacy `pg-`/`pt-` classes, inline colour/size styles, links without scheme, images without `width`/`height`, forms without consent and a FAQ without its JSON-LD.

Run `python scripts/verificar_pagina.py landing.html --tipo utilidad --render /tmp/capturas` and fix every error; then look at the 1366 px and 390 px screenshots. If rendering isn't possible, say so and don't claim the look was checked. Also confirm:

- [ ] Everything claimed comes from the sheet or the registry.
- [ ] Quotes and examples use «…»; no straight quotes in visible text.
- [ ] Wrapper has `ce-root--compact ce-root--utility`; eyebrows deep blue (white in the closing); primary buttons invert on hover; «Para quién es» uses `ce-about--panel`; dark band only in the closing; backgrounds alternate; at most one `ce-section--soft`.
- [ ] Primary and closing CTAs stay indigo; green only on secondary buttons and details; no colour outside the palette.
- [ ] Hero image 3:2 with `fetchpriority="high"`; every other image `loading="lazy"` with `alt`.
- [ ] Primary CTA and closing CTA share the same real URL; login link only if it exists.
- [ ] Criteria section present when there is personal data, generated content or health recommendations.
- [ ] JSON-LD has correct `description` and `url` (plus `FAQPage` if there is a FAQ).
