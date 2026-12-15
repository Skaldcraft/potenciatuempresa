# Potencia Style Builder · versión portátil (un solo archivo)

Guía para generar páginas y landings de utilidades de potenciatuempresa.com con cualquier modelo o herramienta de IA. Contiene las instrucciones, las referencias y la plantilla HTML. El CSS del sitio (`potencia-ce.css`) ya está instalado en el tema de WordPress: no hace falta pegarlo; los nombres de clases están documentados abajo. Donde se mencionan archivos (`references/…`, `assets/…`), su contenido está en este mismo documento, en la sección con ese nombre.

---

# 1. Instrucciones principales (SKILL.md)

# Potencia Style Builder

Generates production-ready HTML for the visual identity of potenciatuempresa.com (WordPress + Astra + Elementor). **One system, one criterion for every page, site pages and utility landings alike.** Where two conventions existed, the site follows whichever is more complete and attractive; those choices are fixed below. Never fall back on the old ones.

**Language:** these instructions are in English; **all visible copy in generated pages is Spanish** (Spain, informal «tú»). Never rewrite, translate or «improve» copy the user supplies; use it verbatim. With no copy given, write short Spanish placeholders or `[PLACEHOLDER: description]`. Never invent facts, features, figures, prices or compliance claims.

---

## Reference files

| File | When to read |
|---|---|
| `references/section-patterns.md` | **Always**: canonical HTML per section and the page-type → sequence table |
| `assets/potencia-ce.css` | **Always** to check class names (copy of the live child-theme stylesheet, v2.12; the theme is the source of truth) |
| `references/landing-utility.md` + `assets/plantilla-landing-utilidad.html` | The page is the landing of a utility or tool: intake sheet, section map, flexibility rules, WordPress/registry steps |
| `references/design-system.md` | A creative call isn't covered by a pattern; colours, type, radii, icon library, overrides block, forms |
| `references/wordpress-astra.md` | Installing/reinstalling the stylesheet, Astra/Elementor conflicts, posts vs pages |
| `scripts/verificar_pagina.py` | **Always** before delivering |

---

## Unified decisions

| Topic | Rule |
|---|---|
| **Hero** | Pick by content. **Photo hero** (tinted full-bleed photo + overlap cards) for brand pages (home, services, about) when a real, bright, human photo exists. **Split hero** (text left; 3:2 image, buttons and guarantees line right; optional brand card) for any page about a concrete product/utility or whose visual is an app screenshot. **Plain hero** (compact, lavender) for forms, catalogs, confirmations and pages without imagery |
| **Rhythm** | White ↔ lavender alternation; at most one indigo full-bleed section; the page closes with one navy band; indigo and navy are never adjacent |
| **Closing** | One closing band per content page: navy (`ce-section--navy` + `ce-cta`). The photo band (`ce-hero--band`) only when the user supplies a real photo for it. Form and confirmation pages have none |
| **Eyebrows** | Small uppercase labels are **indigo** (`ce-label ce-label--indigo`); white on indigo, navy and photo backgrounds |
| **Density** | `ce-root ce-root--compact` is the default rhythm; omit it only on pages that open with the photo hero, which keeps its large headline |
| **Cards and icons** | White, 16px radius, soft shadow, no border; icons in lavender circles (bare solid indigo on the indigo section); icon library in `design-system.md` |
| **Quotes and examples** | Guillemets «…» always; no straight quotes in visible text |
| **Imagery** | Hero image 3:2 (1200×800, `fetchpriority="high"`); supporting images 4:3 (1200×900, `loading="lazy"`); app screenshots with `ce-photo ce-shot`; real brand photos with square corners; always a descriptive `alt` |
| **Components** | Steps 2×2, notice, check list, FAQ, about block, demonstration flow and plan cards are standard; reuse them instead of inventing new ones |
| **Output mode** | Site mode by default (the stylesheet is installed in the child theme): `<div class="ce-root ce-root--compact">` + the small overrides block + sections. Standalone (full stylesheet inline) only if the user asks |

---

## Non-negotiable rules

- **Indigo `#2235DD` is the only accent** (buttons, links, icons, focus; text on indigo is white). **Navy `#0B1B2F` only for the closing band.** Canvas is white `#FFFFFF` or lavender `#F0F1FD`. No other colours, including red/green status colours; errors use an ink border + bold message.
- **Headings Poppins 600 in ink `#05060F`; body DM Sans in `#444444`.**
- **Photos are real, bright, human.** Never put text over a photo without the tint.
- **Header and footer belong to the theme** (fixed, translucent indigo header on desktop). Don't output them unless asked; the first section must clear the fixed header.
- **Forms collecting personal data always include the privacy-consent checkbox** (`.ce-check`).
- **Classes, not inline styles.** Spacing, alignment, widths and text size use the stylesheet's utilities or the overrides block. Inline `style` only for a one-off layout value already foreseen (`--ep-cols`, a single plan's width, a last step spanning the row), never for colour or text size.
- **Health context:** the tool helps, the professional decides. No clinical promises or guaranteed results. A utility that handles personal data, generates content or recommends must have the «Criterios y garantías» section.
- **No placeholders left behind:** no `{{…}}`, empty or `#` links, sample text or instruction comments in the final page (keep «PROVISIONAL IMAGE» notices).
- Superseded systems, `pg-`, `pt-` and the old navy `#071A3A` / `#2F3FE7` of earlier `ce-` versions, must never be mixed in.

---

## Output modes

- **Site mode (default; «Mode B» in `wordpress-astra.md`).** The stylesheet is already loaded by the child theme. Output only `<div class="ce-root ce-root--compact"> <style>overrides block</style> …sections… </div>`: no `@import`, no stylesheet, no `<html>`/`<head>`/`<body>`. Fonts come from the site.
- **Standalone («Mode A»), only if the user asks.** Same wrapper, but the `<style>` holds the Google Fonts `@import` (DM Sans 400/500/700, Poppins 600), the **complete** contents of `assets/potencia-ce.css`, then the overrides block.
- Both: no external JS libraries and no JS unless asked; animations are `.ce-animate` on hero elements and the first card group (calm; reduced motion is handled); links use the real URLs given, else `href="#contacto"` while drafting (never `#` in a final page); forms `action="#"` unless an endpoint is given; keep `<!-- DYNAMIC: field -->` comments in catalog listings.

---

## Workflow

1. **Identify the page type** with the table in `references/section-patterns.md`. A utility or tool landing → follow `references/landing-utility.md` (intake sheet first). If the type is ambiguous, ask one focused question; otherwise infer and proceed.
2. **Gather content**: look in the conversation, the `herramientas.php` registry and the existing pages before asking; ask once, grouped, only for essentials.
3. **Choose the hero and sections** with the unified decisions; omit sections that have no real content. A focused page beats a forced one.
4. **Assemble** in site mode: overrides block + sections from the patterns (or the utility template). Recompute the white/lavender alternation after removing sections.
5. **Clean**: delete instruction comments and unused variants.
6. **Verify**: `python scripts/verificar_pagina.py page.html --tipo pagina|utilidad --render /tmp/capturas`. Fix every error, then look at the 1366 px and 390 px screenshots. If rendering is impossible, say so; don't claim the look was checked.
7. **Deliver** one HTML file in `/mnt/user-data/outputs/` with `present_files`, plus (for utilities) the `herramientas.php` entry and the WordPress steps. Summary of 2–3 lines: sections included, assumptions, provisional images, pending data (price, screenshots).

---

## Quality checklist

- [ ] `.ce-root` wrapper (`ce-root--compact` unless photo hero); no `pg-` / `pt-` classes
- [ ] Overrides block present when the page uses canvas sections, the navy band or the split hero
- [ ] Hero matches the content (photo / split / plain); split hero has `ce-split ce-hero-split`
- [ ] Eyebrows indigo (white on dark); one navy closing band, last; backgrounds alternate
- [ ] Indigo is never body text; cards 16px radius, soft shadow, no border; icons in lavender circles
- [ ] Hero image 3:2 with `fetchpriority="high"`, the rest `loading="lazy"`, all with `alt`
- [ ] Buttons and inputs ≥ 44px tall; body ≥ 16px on mobile; secondary text ≥ 15px (tags and the hero guarantees line 13px)
- [ ] Forms: labels linked to inputs, consent checkbox present, no red error colour
- [ ] Copy Spanish, «…» for quotes and examples, user copy untouched
- [ ] First section clears the fixed desktop header; 768px and 1024px breakpoints respected


---

# 2. references/landing-utility.md

# Utility landing pages (`/herramientas/slug/`)

The landing of each utility (HappySchedule, EverPost, ClientFlow, edu…) is built from `assets/plantilla-landing-utilidad.html`, the approved EverPost landing turned into a flexible template. It follows exactly the same visual system as every other page of the site (`SKILL.md` → Unified decisions). **The template serves the content: sections are removed, repeated or renamed to fit what the utility offers; nothing is invented to fill a slot.**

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
- **Background alternation:** after assembling, recompute: hero white, middle sections alternating `ce-section--canvas` / plain starting with canvas, closing navy. If removing a section leaves two equal backgrounds in a row, flip the next one.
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

Run `python scripts/verificar_pagina.py landing.html --tipo utilidad --render /tmp/capturas` and fix every error; then look at the 1366 px and 390 px screenshots. If rendering isn't possible, say so and don't claim the look was checked. Also confirm:

- [ ] Everything claimed comes from the sheet or the registry.
- [ ] Quotes and examples use «…»; no straight quotes in visible text.
- [ ] Eyebrows blue (white in the closing); dark band only in the closing; backgrounds alternate.
- [ ] Hero image 3:2 with `fetchpriority="high"`; every other image `loading="lazy"` with `alt`.
- [ ] Primary CTA and closing CTA share the same real URL; login link only if it exists.
- [ ] Criteria section present when there is personal data, generated content or health recommendations.
- [ ] JSON-LD has correct `description` and `url` (plus `FAQPage` if there is a FAQ).


---

# 3. references/section-patterns.md

# Section Patterns

Canonical HTML for the "Clinical Editorial" system as seen on the live site. All classes assume `assets/potencia-ce.css` is loaded and everything sits inside `.ce-root`. Copy the pattern that fits, then fill in real content.

**Language rule:** the site's visible copy is Spanish. Bracketed text like `[Headline]` is an instruction in English — replace it with Spanish copy (or the user's own copy, verbatim). Fixed UI strings (labels, buttons, consent lines) are already Spanish.

**Header / Footer:** on the live site the header (fixed, translucent indigo) and footer come from the WordPress theme — see `wordpress-astra.md` → Site chrome. Only output the Header and Footer patterns for standalone pages or when asked. The footer pattern is an assumption (not seen in the reference screenshots).

**Section rhythm:** hero → content sections alternating white / lavender (one indigo solutions section at most) → closing band. The closing band is navy by default; indigo and navy are never adjacent. Site-mode pages start with the overrides block (`design-system.md` → Page Overrides Block) and use `ce-root ce-root--compact` unless they open with the photo hero.

## Header (standalone only)

```html
<header class="ce-header">
  <div class="ce-container ce-header-bar">
    <a href="/" class="ce-brand">Potencia tu Empresa</a>
    <nav class="ce-nav">
      <a href="#" class="ce-nav-link">[Link one]</a>
      <a href="#" class="ce-nav-link">[Link two]</a>
      <a href="#contacto" class="ce-btn ce-btn--pill">[CTA]</a>
    </nav>
  </div>
</header>
```

## Hero — Full-bleed Photo + Overlap Cards (signature pattern)

Photo behind the whole hero with a dark tint, white two-level headline on the left, and a row of three white cards overlapping the bottom edge of the photo.

```html
<section class="ce-hero">
  <div class="ce-hero-bg">
    <!-- IMAGE: [wide professional photo — clinic / physio session, people visible, cool tones] -->
  </div>
  <div class="ce-container">
    <div class="ce-animate ce-hero-copy">
      <h1>[Headline, 2 lines]</h1>
      <h2>[Sub-headline, 2 lines]</h2>
    </div>
  </div>
</section>

<section class="ce-overlap">
  <div class="ce-container ce-grid-3">
    <div class="ce-card ce-animate">
      <div class="ce-icon-circle">
        <svg viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="10"/><path d="M12 7v5l3 2" stroke="#F0F1FD" stroke-width="2" fill="none" stroke-linecap="round"/></svg>
      </div>
      <h3 class="ce-mb-12">[Benefit title]</h3>
      <p>[Benefit description]</p>
    </div>
    <!-- Repeat .ce-card ×3 -->
  </div>
</section>
```
For a real photo use `<img src="…" alt="…">` inside `.ce-hero-bg`. Never put text over a photo without the tint (it is built into `.ce-hero-bg::after`).

## Hero — Plain (utility and functional pages, no photo)

```html
<section class="ce-hero ce-hero--plain">
  <div class="ce-container ce-container--md">
    <span class="ce-label ce-label--indigo">[Eyebrow]</span>
    <h1 class="ce-mb-20">[Headline]</h1>
    <p class="ce-lead ce-mb-28">[Lead paragraph]</p>
    <a href="#contacto" class="ce-btn">[Primary CTA]</a>
  </div>
</section>
```

## Hero — Split (product and utility pages)

Text left, 3:2 image right, buttons under the image, one-line guarantees note. Needs `ce-split ce-hero-split`; the three children go in this order (eyebrow, main, visual).

```html
<section class="ce-section ce-section--hero">
  <div class="ce-container ce-split ce-hero-split">
    <span class="ce-label ce-label--indigo">[Eyebrow: Name · short promise]</span>
    <div class="ce-hero-main ce-animate">
      <h1>[Headline]</h1>
      <p class="ce-lead">[Lead]</p>
      <p>[Supporting paragraph]</p>
      <div class="ce-card ce-hero-card ep-hero-card">
        <img class="ce-logo-hs" src="…" alt="Logo de [Name]" width="170">
        <p>[One-line brand phrase]</p>
      </div>
    </div>
    <div class="ce-hero-visual ce-animate">
      <div class="ce-photo ce-shot"><img src="…" alt="…" width="1200" height="800" fetchpriority="high"></div>
      <div class="ce-btn-row ce-btn-row--left ep-hero-actions">
        <a class="ce-btn" href="…">[Primary CTA]</a>
        <a class="ce-btn ce-btn--secondary" href="#como-funciona">[Secondary CTA]</a>
      </div>
      <p class="ce-small ce-hero-note ep-hero-note">[Guarantee · Guarantee · Guarantee]</p>
    </div>
  </div>
</section>
```
`ep-hero-card`, `ep-hero-actions` and `ep-hero-note` are defined in the utility template's `<style>`; copy those three rules when using this hero on another page.

## Split — Text + Square Photo (on lavender fade)

Eyebrow, headline and body on the left; a square-cornered photo on the right.

```html
<section class="ce-section ce-section--fade">
  <div class="ce-container ce-split">
    <div>
      <span class="ce-label ce-label--indigo">[Eyebrow]</span>
      <h2 class="ce-mb-24">[Headline]</h2>
      <p class="ce-lead">[Body text, 2–4 lines]</p>
    </div>
    <div class="ce-photo">
      <!-- IMAGE: [people working together in a bright clinic, 4:3] -->
    </div>
  </div>
</section>
```

## Card Grid on Indigo (services / solutions)

Full indigo section; white cards with bare solid indigo icons, bold title, short text, underlined indigo link pinned to the bottom.

```html
<section class="ce-section ce-section--indigo">
  <div class="ce-container">
    <h2 class="ce-text-light ce-mb-12">[Section title]</h2>
    <p class="ce-text-light ce-lead ce-mb-48">[One-line prompt]</p>
    <div class="ce-grid-3">
      <div class="ce-card">
        <div class="ce-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M7 2v3H5a2 2 0 00-2 2v13a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2h-2V2h-2v3H9V2zM5 10h14v10H5z"/></svg></div>
        <h3 class="ce-mb-12">[Card title]</h3>
        <p>[Card description]</p>
        <a href="#" class="ce-link">Ver solución <span class="ce-arrow">→</span></a>
      </div>
      <!-- Repeat .ce-card (6 cards = 3×2 on desktop) -->
    </div>
  </div>
</section>
```

## Card Grid on Lavender (benefits / problems)

```html
<section class="ce-section ce-section--canvas">
  <div class="ce-container">
    <div class="ce-head">
      <span class="ce-label ce-label--indigo">[Eyebrow]</span>
      <h2>[Section title]</h2>
    </div>
    <div class="ce-grid-3">
      <div class="ce-card">
        <div class="ce-icon-circle">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
        </div>
        <h3 class="ce-mb-12">[Card title]</h3>
        <p>[Card description]</p>
      </div>
      <!-- Repeat .ce-card -->
    </div>
  </div>
</section>
```
Use `.ce-grid-2` for 2–4 problem items, `.ce-grid-3` default, `.ce-grid-4` for compact proof strips.

## Editorial Text Section

```html
<section class="ce-section">
  <div class="ce-container ce-content">
    <span class="ce-label ce-label--indigo">[Eyebrow]</span>
    <h2 class="ce-mb-24">[Section title]</h2>
    <p class="ce-lead ce-mb-20">[Lead paragraph]</p>
    <p>[Body text]</p>
  </div>
</section>
```

## Intro Column (`#textos-intro`)

The site already styles an element with `id="textos-intro"` as a centered 760px flex column. Reuse that ID for centered intro blocks instead of re-implementing it.

## Numbered Steps

```html
<section class="ce-section">
  <div class="ce-container">
    <div class="ce-head ce-head--center"><h2>[Section title]</h2></div>
    <div class="ce-grid-3">
      <div>
        <span class="ce-label ce-label--num">01</span>
        <h3 class="ce-mt-12 ce-mb-8">[Step title]</h3>
        <p>[Step description]</p>
      </div>
      <!-- Repeat ×3 -->
    </div>
  </div>
</section>
```

## Steps — 2×2 Cards

```html
<section class="ce-section" id="como-funciona">
  <div class="ce-container">
    <div class="ce-head ce-head--center ce-head--wide">
      <span class="ce-label ce-label--indigo">Cómo funciona</span>
      <h2>[Title]</h2>
      <p class="ce-lead">[One sentence]</p>
    </div>
    <div class="ce-steps">
      <div class="ce-card ce-step ce-animate">
        <span class="ce-step-num">1</span>
        <div><h4>[Step title]</h4><p>[Step text]</p></div>
      </div>
      <!-- Repeat: 2, 4 or 6 steps; with an odd count the last gets style="grid-column:1 / -1" -->
    </div>
  </div>
</section>
```

## Criteria — Notice + Check List

```html
<div class="ce-notice"><p><strong>[Bold sentence.]</strong> [Supporting sentence.]</p></div>
<div class="ce-card ce-mt-28">
  <ul class="ce-list ce-list--check">
    <li><span><strong>[Bold phrase.]</strong> [Explanation.]</span></li>
  </ul>
</div>
```
The `<span>` keeps bold phrase and text in one column.

## FAQ

```html
<section class="ce-section ce-section--canvas">
  <div class="ce-container">
    <div class="ce-head ce-head--center ce-head--wide">
      <span class="ce-label ce-label--indigo">Preguntas frecuentes</span>
      <h2>[Title]</h2>
    </div>
    <div class="ce-faq">
      <details><summary>[Question]</summary><p>[Answer]</p></details>
    </div>
  </div>
</section>
```

## About Block (who it is for)

```html
<section class="ce-section ce-section--canvas">
  <div class="ce-container">
    <div class="ce-about">
      <div><span class="ce-label ce-label--indigo">Para quién es</span><h2>[Short title]</h2></div>
      <div class="ce-about-text"><p class="ce-lead">[Lead]</p><p>[Support]</p></div>
    </div>
  </div>
</section>
```

Demonstration flows (input → result) and plan cards are in `assets/plantilla-landing-utilidad.html`; see `landing-utility.md`.

## Closing Band — navy (default)

One per content page, always the last section. White heading and text, one primary button.

```html
<section class="ce-section ce-section--navy">
  <div class="ce-container">
    <div class="ce-cta">
      <span class="ce-label">[Eyebrow]</span>
      <h2>[Closing headline]</h2>
      <p>[Supporting text, ≤ 40 words]</p>
      <div class="ce-btn-row"><a href="…" class="ce-btn">[CTA label]</a></div>
      <p class="ce-small ce-mt-20">[Optional secondary line, e.g. ¿Ya tienes una cuenta? <a class="ce-link" href="…">Iniciar sesión</a>]</p>
    </div>
  </div>
</section>
```
The eyebrow takes no `ce-label--indigo` here: the overrides block makes it white.

## Closing Band — photo (only when the user supplies a real photo for it)

```html
<section class="ce-hero ce-hero--band">
  <div class="ce-hero-bg">
    <!-- IMAGE: [consultation scene, two people talking in a clinic] -->
  </div>
  <div class="ce-container">
    <div class="ce-content">
      <h2>[CTA headline]</h2>
      <p class="ce-lead ce-mb-32">[Supporting sentence]</p>
      <a href="#contacto" class="ce-btn">[CTA label]</a>
    </div>
  </div>
</section>
```

## Form Section

```html
<section class="ce-section ce-section--canvas" id="contacto">
  <div class="ce-container ce-container--sm">
    <div class="ce-form-wrap">
      <h2 class="ce-center ce-mb-12">[Form title]</h2>
      <p class="ce-center ce-mb-32">[Short subline]</p>
      <form action="#" method="post">
        <div class="ce-field"><label for="ce-name">Nombre</label><input type="text" id="ce-name" name="nombre" required></div>
        <div class="ce-field"><label for="ce-email">Correo electrónico</label><input type="email" id="ce-email" name="email" required></div>
        <label class="ce-check"><input type="checkbox" name="consentimiento" required><span>He leído y acepto la <a href="/politica-de-privacidad">política de privacidad</a>.</span></label>
        <button type="submit" class="ce-btn ce-btn--block">[Submit label]</button>
      </form>
    </div>
  </div>
</section>
```

## Footer (standalone only — assumption)

```html
<footer class="ce-footer">
  <div class="ce-container ce-footer-grid">
    <div class="ce-footer-col ce-footer-col--wide">
      <span class="ce-footer-brand">Potencia tu empresa</span>
      <p class="ce-footer-text">[Brand statement]</p>
    </div>
    <div class="ce-footer-col">
      <h4>Enlaces rápidos</h4>
      <a href="#" class="ce-footer-link">[Link]</a>
    </div>
    <div class="ce-footer-col">
      <h4>Contacto directo</h4>
      <a href="#" class="ce-footer-link">[Email]</a>
    </div>
  </div>
  <div class="ce-container ce-footer-legal">[Legal links] · © 2026 [Owner]</div>
</footer>
```

## Functional — Diagnostic Form Section

Two-column: what the visitor gets (left) + form card (right). Use for the free diagnostic / efficiency-test landing. If the form is rendered by FluentCRM / Fluent Forms, keep this markup as the visual reference and see `design-system.md` → Form plugin overrides.

```html
<section class="ce-section ce-section--canvas" id="diagnostico">
  <div class="ce-container ce-grid-2 ce-grid-2--top">
    <div class="ce-animate">
      <span class="ce-label ce-label--indigo">[Eyebrow, e.g. Diagnóstico gratuito]</span>
      <h2 class="ce-mb-20">[Headline]</h2>
      <p class="ce-lead ce-mb-28">[Short lead: what the diagnostic is and how long it takes]</p>
      <ul class="ce-list">
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 12l3 3 5-6"/></svg>
          <span>[Deliverable one]</span>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 12l3 3 5-6"/></svg>
          <span>[Deliverable two]</span>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 12l3 3 5-6"/></svg>
          <span>[Deliverable three]</span>
        </li>
      </ul>
    </div>

    <div class="ce-form-wrap ce-animate">
      <h3 class="ce-mb-8">[Form title]</h3>
      <p class="ce-small ce-mb-28">[One line: what happens after sending]</p>
      <form action="#" method="post">
        <div class="ce-field">
          <label for="ce-d-nombre">Nombre</label>
          <input type="text" id="ce-d-nombre" name="nombre" autocomplete="given-name" required>
        </div>
        <div class="ce-field">
          <label for="ce-d-email">Correo electrónico</label>
          <input type="email" id="ce-d-email" name="email" autocomplete="email" required>
        </div>
        <div class="ce-field">
          <label for="ce-d-perfil">Tu perfil</label>
          <select id="ce-d-perfil" name="perfil" required>
            <option value="">Selecciona una opción</option>
            <option>Clínica o centro de salud</option>
            <option>Fisioterapeuta o entrenador</option>
            <option>Estética y bienestar</option>
            <option>Profesional independiente</option>
          </select>
        </div>
        <fieldset class="ce-fieldset">
          <legend>¿Qué quieres mejorar primero?</legend>
          <div class="ce-choices">
            <label class="ce-choice"><input type="checkbox" name="prioridad[]" value="citas"><span>Citas y cancelaciones</span></label>
            <label class="ce-choice"><input type="checkbox" name="prioridad[]" value="documentacion"><span>Documentación clínica</span></label>
            <label class="ce-choice"><input type="checkbox" name="prioridad[]" value="retencion"><span>Retención de pacientes</span></label>
            <label class="ce-choice"><input type="checkbox" name="prioridad[]" value="visibilidad"><span>Visibilidad y reseñas</span></label>
          </div>
        </fieldset>
        <div class="ce-field">
          <label for="ce-d-msg">Cuéntame brevemente tu situación <span class="ce-opt">(opcional)</span></label>
          <textarea id="ce-d-msg" name="mensaje"></textarea>
        </div>
        <label class="ce-check">
          <input type="checkbox" name="consentimiento" required>
          <span>He leído y acepto la <a href="/politica-de-privacidad">política de privacidad</a>.</span>
        </label>
        <button type="submit" class="ce-btn ce-btn--block">[Submit label]</button>
        <p class="ce-form-note">[Reassurance, e.g. Sin compromiso]</p>
      </form>
    </div>
  </div>
</section>
```

Single-choice questions (efficiency test style): same `.ce-choices` markup with `type="radio"` and a shared `name`. One question per `.ce-fieldset`. Error state: wrap the field in `.ce-field--error` and add `<p class="ce-field-msg">[Message]</p>` below it.

## Functional — Resources Catalog

Toolbar (chips + search) → optional featured resource → grid → pagination. Filtering/sorting is done by the site's listing plugin (JetEngine); the chips are plain links, the active one gets `is-active`. Each card maps to one resource record: the `<!-- DYNAMIC: … -->` comments mark where listing fields go.

```html
<section class="ce-section">
  <div class="ce-container">
    <div class="ce-head ce-head--tight">
      <span class="ce-label ce-label--indigo">Recursos</span>
      <h2 class="ce-mb-16">[Section title]</h2>
      <p class="ce-lead">[One-line description of the catalog]</p>
    </div>

    <div class="ce-toolbar">
      <nav class="ce-chips" aria-label="Filtrar recursos">
        <a href="#" class="ce-chip is-active">Todos</a>
        <a href="#" class="ce-chip">[Category]</a>
        <a href="#" class="ce-chip">[Category]</a>
        <a href="#" class="ce-chip">[Category]</a>
      </nav>
      <div class="ce-search">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        <input type="search" placeholder="Buscar recursos" aria-label="Buscar recursos">
      </div>
    </div>

    <div class="ce-grid-3">
      <!-- Optional featured resource: remove if not needed -->
      <article class="ce-resource ce-resource--featured">
        <div class="ce-resource-thumb">
          <!-- IMAGE: [cover of the featured resource] -->
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>
        </div>
        <div class="ce-resource-body">
          <span class="ce-tag">Destacado</span>
          <h3><!-- DYNAMIC: resource_title -->[Resource title]</h3>
          <p><!-- DYNAMIC: resource_excerpt -->[Resource description]</p>
          <a href="#" class="ce-link">Descargar <span class="ce-arrow">→</span></a>
        </div>
      </article>

      <article class="ce-resource">
        <div class="ce-resource-thumb">
          <!-- IMAGE: [resource cover, 16:10] -->
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>
        </div>
        <div class="ce-resource-body">
          <span class="ce-tag"><!-- DYNAMIC: resource_category -->[Category]</span>
          <h3><!-- DYNAMIC: resource_title -->[Resource title]</h3>
          <p class="ce-small"><!-- DYNAMIC: resource_excerpt -->[Resource description]</p>
          <div class="ce-resource-meta">
            <span><!-- DYNAMIC: resource_format -->PDF</span>
            <a href="#" class="ce-link">Descargar <span class="ce-arrow">→</span></a>
          </div>
        </div>
      </article>
      <!-- Repeat .ce-resource for each item -->
    </div>

    <nav class="ce-pagination" aria-label="Paginación">
      <a href="#" class="ce-page is-active">1</a>
      <a href="#" class="ce-page">2</a>
      <a href="#" class="ce-page">Siguiente →</a>
    </nav>
  </div>
</section>
```

Empty state (no results): replace the grid with
`<div class="ce-empty"><h3 class="ce-mb-8">No hay recursos en esta categoría</h3><p class="ce-mb-20">[Suggestion]</p><a href="#" class="ce-btn ce-btn--secondary">Ver todos</a></div>`

## Functional — Resource Download (single resource / lead magnet)

```html
<section class="ce-section ce-section--canvas">
  <div class="ce-container ce-grid-2 ce-grid-2--mid">
    <div class="ce-animate">
      <span class="ce-tag ce-mb-20">[Format · Category]</span>
      <h1 class="ce-title-md ce-mb-20">[Resource title]</h1>
      <p class="ce-lead ce-mb-24">[What it contains and who it is for]</p>
      <ul class="ce-list">
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 12l3 3 5-6"/></svg>
          <span>[What you will learn or get]</span>
        </li>
      </ul>
    </div>
    <div class="ce-form-wrap ce-animate">
      <div class="ce-resource-thumb ce-resource-thumb--round ce-mb-24">
        <!-- IMAGE: [resource cover] -->
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>
      </div>
      <form action="#" method="post">
        <div class="ce-field">
          <label for="ce-r-email">Correo electrónico</label>
          <input type="email" id="ce-r-email" name="email" autocomplete="email" required>
        </div>
        <label class="ce-check">
          <input type="checkbox" name="consentimiento" required>
          <span>Acepto recibir esta guía y la <a href="/politica-de-privacidad">política de privacidad</a>.</span>
        </label>
        <button type="submit" class="ce-btn ce-btn--block">Descargar gratis</button>
        <p class="ce-form-note">Sin spam · Puedes darte de baja cuando quieras</p>
      </form>
    </div>
  </div>
</section>
```

## Functional — Confirmation

```html
<section class="ce-section ce-section--center">
  <div class="ce-container ce-container--xs ce-center">
    <div class="ce-form-wrap ce-animate">
      <div class="ce-icon-circle ce-icon-circle--center">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
      </div>
      <h2 class="ce-mb-12">[Confirmation headline]</h2>
      <p class="ce-mb-28">[What happens next]</p>
      <a href="#" class="ce-btn">[Next step]</a>
    </div>
  </div>
</section>
```

## Page Type → Section Sequence Defaults

| Page type | Sequence |
|---|---|
| Landing — services | Photo hero + overlap cards → Split (text + photo) → Card Grid on Indigo → Card Grid on Lavender (benefits) → Form → Closing Band |
| Landing — lead magnet / diagnostic | Plain or split hero → Card Grid on Lavender (friction) → Steps → Form → Closing Band |
| **Utility landing (`/herramientas/slug/`)** | **Use `assets/plantilla-landing-utilidad.html` and `references/landing-utility.md`**: Split hero → Benefits → How it works → [Demonstration] → [Criteria] → [Who it is for] → [Plans] → [FAQ] → Closing |
| Static — about | Plain or photo hero → Split → Card Grid on Lavender (values) → Closing Band |
| Contact | Plain hero (compact) → Form |
| Functional — diagnostic / efficiency test | Plain hero (compact) → Diagnostic Form → Card Grid on Lavender (what you get) |
| Functional — resources catalog | Plain hero (compact) → Resources Catalog → Closing Band |
| Functional — resource download | Resource Download → Card Grid on Lavender (related resources) |
| Functional — confirmation / thank-you | Confirmation (alone) |
| Skills pages | Built with the `ce-skills-*` components of the stylesheet (catalog and single skill); inspect `potencia-ce.css` |

Header and footer come from the theme unless the page is standalone. Not every section is mandatory; a focused page beats a forced one.


---

# 4. references/design-system.md

# Design System — "Clinical Editorial" (Indigo / Lavender)

Reference for creative decisions not covered by a section pattern. Read `assets/potencia-ce.css` and `section-patterns.md` first. Everything here is about look and structure only — page copy is never part of the design system.

Values marked **measured** were sampled from reference screenshots of the live site (Oct 2026). Values marked **approx.** were judged by eye and should be confirmed against Elementor's global settings.

## Design Character

Calm healthcare-tech editorial: bright, human photography; one strong indigo; lavender canvas; white cards with soft shadows; generous spacing; large friendly type. Trustworthy and contemporary, not futuristic. The technology stays invisible — the people are the subject.

Avoid: robot/hologram/neon-AI imagery, dense dashboards, hard dark shadows, multiple accent colours, decorative clutter.

## Color Palette

| Role | Hex | Usage |
|---|---:|---|
| Indigo | `#2235DD` (measured) | Primary buttons, links, icons, full-bleed indigo sections, theme header (at 65% opacity) |
| Lavender canvas | `#F0F1FD` (measured) | Page/section background, icon circles, tags, form-field fills |
| White | `#FFFFFF` | Default section background, cards, form wrapper |
| Navy | `#0B1B2F` (live stylesheet, `--ce-navy`) | The closing band only (`ce-section--navy`), one per page |
| Ink | `#05060F` (measured) | Headings, card titles, labels |
| Body | `#444444` (measured) | Paragraph text |
| Soft border | `#E4E5F0` (measured) | Field borders, dividers, resource-card meta line |
| Photo placeholder | `#5A5B6F` (measured) | Photo + tint tone; placeholder for hero/CTA photos |
| Photo tint | `rgba(20,24,60,0.55)` (approx.) | Overlay over hero and CTA-band photos |

Rules:
- Indigo is the only accent. It may fill a whole section (solutions block) and every primary button. Text on indigo is white.
- Alternate section backgrounds white → lavender → (indigo once) → … → navy closing band. There is never more than one indigo section or one navy band, and they are never adjacent.
- A soft left-to-right fade lavender → white (`.ce-section--fade`) is allowed for editorial split sections. No other gradients.
- No other colours. Navy `#0B1B2F` is used only for the closing band; no red/green status colours.

## Typography

Two families (confirm in Astra → Global → Typography and Elementor → Site Settings → Global Fonts; the screenshots show both, applied somewhat inconsistently between widgets). Weights actually used by the stylesheet: Poppins 600; DM Sans 400, 500, 700 — make sure the site loads exactly these.
- **Poppins 600** — headings and card titles (the hero and benefit cards clearly use it).
- **DM Sans 400/500/700** — body, buttons, links, form text. The solutions cards and CTA band use DM Sans bold for titles; the skill normalises these to Poppins.

| Element | Desktop | Weight | Notes |
|---|---:|---:|---|
| Hero h1 | 56–64px | 600 | white on photo, tracking −0.03em, line-height 1.1 |
| Hero sub-headline (h2) | ~40–44px | 600 | white, two lines |
| Section h2 | 36–44px | 600 | ink (white on indigo) |
| Card title | 22–24px | 600 | ink |
| Body | 18–20px | 400 | `#444444`; hero lead up to 22px |
| Eyebrow | 15px | 500 | UPPERCASE, +0.14em tracking, **indigo** (`ce-label--indigo`); white on indigo, navy and photo backgrounds |
| Button | 18px | 700 | white on indigo |
| Header pill button | 12px | 700 | UPPERCASE, +0.08em, indigo on white |
| Link | 18px | 700 | indigo, underlined, trailing `→` |
| Secondary line (`.ce-small`) | 16px | 400 | under card/form titles and resource excerpts; never inline `font-size` |
| Label, legend, consent (`.ce-check`), resource meta | 16px | 700 / 400 | labels and legends bold; consent and meta regular |
| Hint, error message, form note, footer legal | 15px | 400 (msg 700) | smallest running text; keep line-height ≥ 1.5 |
| Tag | 13px | 700 | UPPERCASE, +0.08em |

## Layout

- Container max-width ~1240px; horizontal padding 20–48px.
- Section padding 56px (mobile) to ~112px (desktop).
- Editorial content left-aligned; centered only for the CTA band and isolated statements.
- Grids: 3 columns → 2 → 1. Solutions block is 3×2.

## Radius and Shadow

- Cards: **16px** (`--ce-radius`); the three overlap cards under the hero are slightly tighter (12px). Buttons and fields: 12px. Header pill, tags, chips, search: fully rounded.
- Photos in split sections: square corners (0 radius).
- Card shadow: `0 10px 30px rgba(5,6,15,0.08)`; no border. Hover lift 3px max.

## Hero Compositions (pick by content — see SKILL.md → Unified decisions)

1. **Photo hero (signature).** Full-bleed photo with dark tint, left-aligned white headline (h1 + smaller h2), and a row of three white cards that overlap the photo's bottom edge. The theme's translucent indigo header sits on top. For brand pages (home, services, about) when a real, bright, human photo exists. Photography: physiotherapy sessions, clinic consultations, colleagues at a desk; real faces; text over photos only with the tint.
2. **Split hero.** Text on the left (indigo eyebrow, h1, lead, supporting paragraph, optional white brand card under the text); on the right a 3:2 image with a thin outline (`ce-photo ce-shot`), the primary and secondary buttons centred beneath it, and a one-line guarantees note (13px, like tags). For any page about a concrete product or utility, or when the visual is an app screenshot. Requires `ce-split ce-hero-split`.
3. **Plain hero.** Compact, lavender background, eyebrow + h1 + lead + one CTA. For forms, catalogs, confirmations and pages with no imagery.

## Cards and Icons

- On white/lavender sections: icon in a **lavender circle** (60px, `#F0F1FD`), indigo glyph, then title, then text.
- On the indigo section: **bare solid indigo glyph** (no circle), bold title, text, underlined indigo "Ver solución →" link pinned to the card bottom.
- Glyphs are simple and solid (calendar, document, heart, gear, clock, chart, user-check) — Font-Awesome-like. Never multicolour.

## Motion

- Reveal: opacity + ~18px upward, 550ms ease-out (`.ce-animate`), on hero and first card group only; stagger 60–100ms.
- Hover: 200–220ms. No parallax, bounce or scroll-jacking. Respect `prefers-reduced-motion`.

## Adapting Novel Section Types

- **Testimonials** → card on lavender; small circular photo in the icon slot, quote as body, name/role as title.
- **Pricing** → cards on lavender; price at card-title scale; check-list rows (`.ce-list`).
- **Stats strip** → 3–4 columns, large Poppins numerals in ink or indigo, short eyebrow underneath.
- **Trust logos** → thin lavender strip, grayscale low-opacity logos, no cards.

## Site-level CSS

Header chrome (`.main-header-bar`), `#textos-intro` and the corrected header CSS live in `wordpress-astra.md` → Site chrome. The header is fixed, so every page's first section needs enough top padding to clear it (`.ce-hero` defaults do).

## Spacing and Layout Utilities

Use classes, not inline styles. Bottom margins: `ce-mb-8/12/16/20/24/28/32/40/48`; top: `ce-mt-12`; centring: `ce-center`. Container widths: `ce-container--xs` (560), `--sm` (600), `--md` (760). Section header block: `ce-head` (`--tight`, `--center`). Hero copy width: `ce-hero-copy`. Two-column form/feature rows: `ce-grid-2--top` / `--mid`. Full-height centred section: `ce-section--center`. Wide / centred section head: `ce-head--wide` (900px) and `ce-head--center` (combine both for a wide centred head). Button row: `ce-btn-row` (`--left`). Full-width button: `ce-btn--block`. Numbered-step label: `ce-label ce-label--num`. "(opcional)" suffix inside a label: `ce-opt`. Standalone header/footer: `ce-header`, `ce-header-bar`, `ce-brand`, `ce-nav`, `ce-nav-link`, `ce-footer*`.

## Functional UI

- **Forms**: white `.ce-form-wrap` (16px radius, soft shadow), fields on lavender with 12px radius and indigo focus border, one full-width indigo submit button. Always include the privacy-consent checkbox (`.ce-check`) when collecting personal data.
- **Choice cards** (`.ce-choice`): checked = indigo border, white fill. Minimum 44px tall.
- **Errors**: no red in the palette — error = 2px ink border (`.ce-field--error`) + bold ink message (`.ce-field-msg`). Add a red only if the user approves a new token.
- **Tags** (`.ce-tag`): lavender pill, indigo uppercase 13px text.
- **Chips** (`.ce-chip`): filter links; active = indigo fill, white text.
- **Resource cards** (`.ce-resource`): same radius and shadow as `.ce-card`; thumbnail on lavender → tag → title → description → meta row. Featured variant spans the grid row.
- **Filtering and pagination are not built in HTML** — the listing plugin does that. The markup only needs to look right and expose `is-active`.

## Form plugin overrides (FluentCRM / Fluent Forms)

A plugin-rendered form can't have its markup changed; restyle it with CSS. Selectors below are the usual Fluent Forms ones and **must be checked with the browser inspector on the live page**:

```css
.ce-root .fluentform .ff-el-form-control { border: 1px solid var(--ce-border); border-radius: var(--ce-radius-sm); background: var(--ce-canvas); padding: 14px 16px; font-size: 16px; color: var(--ce-ink); }
.ce-root .fluentform .ff-el-form-control:focus { border-color: var(--ce-indigo); box-shadow: none; }
.ce-root .fluentform .ff-el-input--label label { font-size: 16px; font-weight: 700; color: var(--ce-ink); }
.ce-root .fluentform .ff-btn-submit { min-height: 56px; border-radius: var(--ce-radius-sm); background: var(--ce-indigo); color: var(--ce-white); font-weight: 700; border: none; }
```

## Responsive Rules

- Horizontal padding 20–24px on mobile; h1 drops to ~40px; body ≥ 17px.
- Overlap cards stack to one column; overlap distance shrinks (96 → 64px).
- Buttons ≥ 52px tall; touch targets ≥ 44px.
- Header nav links hide on mobile in standalone headers (`.ce-nav-link`).

## Do Not Use

- Navy anywhere except the closing band; `#2F3FE7`, `#071A3A` (the old navy), Manrope, Cormorant Garamond (superseded systems)
- Gradients other than the lavender → white fade; glass effects; neon glows; hard shadows
- Card radius below ~12px or above ~20px
- More than one accent colour; red/green status colours
- Multiple competing CTAs in one area
- Text below 15px (tags 13px excepted) or inline `font-size` overrides on secondary text — use `.ce-small`. The 12px header pill is the only exception: it mirrors the live theme
- Inline `style` for spacing, alignment or widths — use the utilities above
- `!important` to beat the theme — the stylesheet's doubled `.ce-root.ce-root` guards already do it

## Page Overrides Block (site mode)

The stylesheet is installed in the child theme, so site-mode pages carry only this small `<style>` right after the opening `.ce-root` div. It makes lavender sections paint, keeps eyebrows legible on the navy band, and fixes the hero image ratio. Include only what the page uses; the utility template adds its own component rules (demonstration flow, plans, hero actions).

```html
<style>
  .ce-root.ce-root .ce-section--navy .ce-label { color: #ffffff; opacity: 0.85; }   /* eyebrow on the navy band */
  .ce-root .ce-section--canvas { background: var(--ce-canvas); }                    /* lavender sections */
  .ce-root .ce-hero-visual .ce-photo { aspect-ratio: 3 / 2; }                       /* split-hero image */
</style>
```

If these rules are ever moved into `potencia-ce.css`, delete the block from new pages.

## Icon Library

Inline SVG, `viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"`, placed inside `.ce-icon-circle`. One different icon per card.

| Key | Suggested for | Inner markup |
|---|---|---|
| `lightbulb` | ideas, proposals, tips | `<path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.2 1 2.1h5c0-.9.4-1.6 1-2.1A6 6 0 0 0 12 3z"/>` |
| `file-text` | documents, drafts, reports | `<path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>` |
| `calendar` | agenda, planning, appointments | `<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>` |
| `layout` | organisation, structure, panels | `<path d="M4 4h16v16H4z"/><path d="M4 9h16M9 9v11"/>` |
| `clock` | time saved, reminders | `<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>` |
| `users` | patients, team, clients | `<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3a6.5 6.5 0 0 1 3.5 5.7"/>` |
| `shield-check` | security, privacy, review | `<path d="M12 3 4 6v6c0 4.5 3.2 7.5 8 9 4.8-1.5 8-4.5 8-9V6z"/><path d="m9 12 2 2 4-4"/>` |
| `bar-chart` | metrics, tracking, results | `<path d="M4 20V10M10 20V4M16 20v-8M3 20h18"/>` |
| `message` | messages, replies | `<path d="M4 5h16v11H9l-5 4z"/>` |
| `bell` | alerts, notifications | `<path d="M6 16v-5a6 6 0 0 1 12 0v5l2 2H4z"/><path d="M10 21h4"/>` |
| `check-circle` | confirmation, done tasks | `<circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/>` |
| `search` | search, visibility | `<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>` |
| `repeat` | automation, recurrence | `<path d="M17 2l4 4-4 4"/><path d="M3 11V9a3 3 0 0 1 3-3h15"/><path d="M7 22l-4-4 4-4"/><path d="M21 13v2a3 3 0 0 1-3 3H3"/>` |
| `heart` | care, retention, wellbeing | `<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/>` |
| `package` | orders, materials, stock | `<path d="M12 3 3 7.5v9L12 21l9-4.5v-9z"/><path d="M3 7.5 12 12l9-4.5M12 12v9"/>` |
| `mail` | emails, campaigns | `<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>` |
| `graduation` | training, students | `<path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11.5V16c0 1.5 3 3 6 3s6-1.5 6-3v-4.5"/>` |
| `sliders` | settings, personalisation | `<path d="M4 7h10M18 7h2M4 17h2M10 17h10"/><circle cx="16" cy="7" r="2"/><circle cx="8" cy="17" r="2"/>` |


---

# 5. references/wordpress-astra.md

# WordPress + Astra + Elementor — applying the style site-wide

Read when the user wants the style on every page and post, reports that Astra/Elementor overrides it, or asks how to install the stylesheet.

## 0. Live site snapshot (from the homepage HTML, 2026-11-24 — re-check if versions change)

- Astra **4.14.0** + child theme `astra-child`; Elementor **4.4.1** (+ Elementor Pro, "atomic" widgets such as `e-heading-base`); Header Footer Elementor plugin active but the header/footer on the page come from **Astra's builders**.
- Body classes on pages: `ast-page-builder-template ast-no-sidebar ast-single-post ast-theme-transparent-header` → Elementor pages are full-width with no padding (full-bleed sections work), and **`ast-single-post` is present on pages too**, so Astra's "underline content links" rule applies to pages, not only posts.
- CSS order in `<head>`: Astra main + inline dynamic CSS → Elementor frontend/kit (`post-6`) and page CSS (`post-12`) → **`astra-child/style.css`** (handle `astra-child-style`) → Google Fonts → `wp-custom-css` (Additional CSS) last.
- Additional CSS already holds the `#textos-intro` rule and the (correct) fixed translucent header rule. Do not duplicate them.
- The homepage contains **no `ce-` classes**: it is Elementor containers/widgets plus one HTML widget with a legacy `.ia-` grid. Installing `potencia-ce.css` changes nothing there until a section uses `ce-` markup.
- Not visible in the HTML (external files): Elementor kit CSS (`post-6.css`), page CSS (`post-12.css`), child `style.css`. Elementor widget typography/colour overrides live there.

## 1. Three layers — what controls what

| Layer | Where it lives | Covers |
|---|---|---|
| Components (`ce-` classes) | `assets/potencia-ce.css` + markup inside `.ce-root` (Mode B snippet in an Elementor HTML widget or Gutenberg Custom HTML block) | Anything built from the patterns |
| Native content (Elementor widgets, plain headings/paragraphs/buttons/forms) | Astra Customizer globals + Elementor Site Settings (kit) | Pages/posts without `.ce-root` |
| Chrome (header, footer, menu) | Astra builders + Additional CSS | Every page |

The stylesheet deliberately does **not** restyle bare `h1`/`p`/`a`: that is layer 2's job.

## 2. Installing the stylesheet (site uses a child theme)

**Status (Dec 2026): already installed.** `functions.php` of `astra-child` enqueues `assets/potencia-ce.css` (stylesheet v2.12), so site mode is the default. The steps below are kept for reinstalling on another environment.

Best fit: **child-theme file**, because the child stylesheet already loads after Elementor's CSS and gets a cache-busting version.

1. Upload `potencia-ce.css` to `wp-content/themes/astra-child/assets/`.
2. Add to the child theme's `functions.php`:

```php
add_action( 'wp_enqueue_scripts', function () {
	$path = get_stylesheet_directory() . '/assets/potencia-ce.css';
	wp_enqueue_style(
		'potencia-ce',
		get_stylesheet_directory_uri() . '/assets/potencia-ce.css',
		array( 'astra-child-style' ),            // handle seen on the live page; drop the array if it ever changes
		file_exists( $path ) ? filemtime( $path ) : null
	);
}, 20 );
```
3. Purge page cache and Cloudflare, load a page, and check `potencia-ce-css` appears after `astra-child-style-css`.
4. Switch the skill to **Mode B** (markup only).

Alternatives: Customizer → Additional CSS (prints last, inline on every page; already used for chrome rules) or a snippet plugin. Elementor Site Settings → Custom CSS reaches Elementor pages only.

## 3. Live vs skill — mismatches to decide on

Values below are what Astra emits in the page HTML; Elementor's kit may override some for Elementor widgets (check with DevTools on a rendered element before changing anything).

| Item | Live (Astra output) | Skill | Where to change |
|---|---|---|---|
| Headings font | DM Sans 600 (Elementor also loads Poppins) | Poppins 600 | Astra → Global → Typography (Headings); Elementor Site Settings → Global Fonts |
| Body text colour | `#131739` (global colour 3) | `#444444` | Astra Global Colors / Elementor kit |
| Body size on phones | **14px** at ≤544px; rem base shrinks to 91.2% at ≤921px | ≥ 17px | Astra → Global → Typography (responsive) |
| H1 / H2 on phones | 36px / 24px | h1 ≈ 40px | same |
| Buttons | text colour = hover colour `#1a2bc6` on indigo; hover text = hover background (text vanishes); radius 8px; 18px/700 | white text; radius 12px; min-height 56px | Astra → Global → Buttons |
| Header CTA | 24px desktop, 16px tablet, **10px phone**, radius 6px, uppercase | 12px pill (measured) | Astra header builder → Button |
| Form fields | radius 4px, 40px high; focus border `#046BD2` (off-palette blue); labels 14px/500 | radius 12px; labels 16px/700; focus indigo | Astra → Global → Forms; or Fluent Forms override CSS in `design-system.md` |
| Footer | Astra builder, white background | indigo standalone footer (assumption) | pattern is for standalone pages only |
| Palette | slots 3 and 7 = `#131739` (dark navy), slot 6 `#E4E7FD`, slot 8 `#222222` | navy `#0B1B2F` only for the closing band; border `#E4E5F0` | Astra Global Colors |
| Fonts loading | Astra: DM Sans 400/600/700 from Google; Elementor: DM Sans + Poppins, every weight and italic, from Google | Poppins 600; DM Sans 400/500/700 | Astra local fonts option; Elementor font-loading setting (names vary by version) |
| Legacy `.ia-card` grid | radius 14px, border, fixed 260px height, `overflow:hidden` + `max-height` (clips text), hover scale 1.02 / −6px | `ce-card`: 16px, no border, 3px lift | rebuild with `ce-` markup, or remove the height/overflow clamps |

## 4. Two ways to align Elementor pages (choose per page)

- **A. Align the globals** (Astra palette/typography/buttons + Elementor kit) so native widgets follow the system. Low effort, lowest risk, applies everywhere. Limit: widgets can't reproduce the overlap hero, indigo card grid, etc. exactly.
- **B. Rebuild sections as `ce-` Mode B snippets** in HTML widgets. Pixel-faithful and reusable, but content is no longer editable visually and each section is code.
Mixing is fine: A for the base, B for signature sections.

## 5. Pages vs posts

- **Elementor pages:** already full-width via `ast-page-builder-template`; keep it.
- **Posts:** Astra's single-post layout is usually boxed with a sidebar. Either set single posts to full width / stretched with no sidebar, or use only in-article components (`.ce-card`, `.ce-list`, `.ce-btn`, a CTA card) — no `.ce-section`.
- **Components in a post:** Gutenberg **Custom HTML** block with `<div class="ce-root">…</div>` (Mode B); save repeats as a **Synced pattern**. The editor preview doesn't load theme CSS — check on the front end.

## 6. Known collisions and how the stylesheet handles them

| Collision | Cause (seen in the live Astra CSS) | Handled by |
|---|---|---|
| Buttons, chips, page numbers underlined | `.ast-single-post .entry-content a { text-decoration: underline }`; Astra excludes only its own builders' buttons | Guard rules at the end of `potencia-ce.css` (`.ce-root.ce-root a.ce-btn…`, 0,3,1+), no `!important`. PHP alternative: filter `astra_unset_builder_elements_underline`. |
| Link colour flips on hover/visited | `a:hover { color: #1a2bc6 }` | Same guard block pins colours per state. |
| Headings lose Poppins/ink | `h1…h6` and `.entry-content :where(h1…)` set DM Sans + colour | Heading font/colour/size set at 0,2,1. |
| Focus ring | Astra uses dotted/thin outlines and blue input focus | `:focus-visible` outlines in the stylesheet (white on indigo). |

If something still looks wrong: DevTools → element → Styles → find the struck-through `.ce-` rule and the selector that beat it; raise that one rule's specificity (double the root class), never `!important`.

## 7. After installing — checklist

1. Purge page cache, server cache and Cloudflare.
2. Add one Mode B section to a test page; confirm Poppins headings, no underlined buttons, stable hover colours.
3. DevTools → Network → Fonts: confirm which families/weights load and from where.
4. 390px width: no horizontal scroll; body ≥ 16px (see the phone-size row above).
5. Remove embedded `<style>` copies from old widgets when convenient.

## 8. Housekeeping seen in the homepage HTML

- Page weight: 35 stylesheets and 31 scripts. About a dozen CSS files come from Header Footer Elementor although the header/footer are Astra's; if Appearance → Header Footer & Blocks has no templates in use, deactivating that plugin removes them. Verify first.
- Links: `href="everpost.potenciatuempresa.com"` has no scheme (resolves to a path on the same domain, likely 404); `/contacto//#contactar` has a double slash; some card links are relative (`asesoria-acompanamiento-ia`) — use absolute or root-relative.
- Additional CSS holds the live chrome rules (`#textos-intro`, fixed translucent header at ≥769px). The fixed header must be cleared by each page's first section.


---

# 6. assets/plantilla-landing-utilidad.html (plantilla)

```html
<!--
==========================================================================
TEMPLATE · UTILITY LANDING · potenciatuempresa.com/herramientas/{{SLUG}}/
Pasted into an Elementor HTML widget inside the Post whose slug is {{SLUG}}.
Site CSS (potencia-ce.css) is already loaded; only the page overrides below are included.
Full rules: references/landing-utility.md

CONVENTIONS
  {{FIELD}}            value to replace. No {{...}} may remain in the output.
  [REQUIRED]           never removed.
  [OPTIONAL]           removed entirely when there is no real content for it.
  [REPEATABLE xN-M]    duplicate the block between N and M times.
  Instruction comments are deleted from the final page; only «PROVISIONAL IMAGE» notices stay.
FIXED ORDER: hero → benefits → how it works → [demonstration] → [criteria] → [audience]
             → [plans] → [FAQ] → closing. Sections may be omitted, never reordered.
Backgrounds alternate white / canvas (see references/landing-utility.md); recompute after removing sections.
==========================================================================
-->
<div class="ce-root ce-root--compact">
  <style>
    /* Page overrides block (do not remove) */
    .ce-root.ce-root .ce-section--navy .ce-label { color: #ffffff; opacity: 0.85; }
    .ce-root .ce-hero-visual .ce-photo { aspect-ratio: 3 / 2; }
    .ce-root .ce-section--canvas { background: var(--ce-canvas); }
    /* Hero: brand card under the text, centred actions, one-line guarantees note */
    .ce-root .ce-hero-card.ep-hero-card { margin: 28px 0 0; }
    .ce-root .ce-btn-row.ep-hero-actions { justify-content: center; margin-top: 28px; }
    .ce-root .ce-hero-note.ep-hero-note { max-width: none; margin-top: 18px; font-size: 13px; text-align: center; }
    /* «Para quién es» only when it sits right before the closing (class ep-who) */
    .ce-root.ce-root--compact .ce-section.ep-who { padding-top: clamp(16px, 2vw, 24px); padding-bottom: clamp(56px, 7vw, 96px); }
    .ce-root .ep-who .ce-about { margin-top: 0; }

    /* Demonstration: 2-4 step flow (columns set with --ep-cols) */
    .ce-root .ep-ex { padding: clamp(22px, 2.6vw, 32px); margin-bottom: 24px; }
    .ce-root .ep-ex:last-child { margin-bottom: 0; }
    .ce-root .ep-tag { display: block; margin-bottom: 18px; font-size: 0.85rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: var(--ce-indigo); }
    .ce-root .ep-flow { display: grid; grid-template-columns: var(--ep-cols, 0.8fr 1fr 1.6fr); gap: 28px; align-items: stretch; }
    .ce-root .ep-step { display: flex; flex-direction: column; gap: 12px; }
    .ce-root .ep-step p { margin: 0; }
    .ce-root .ep-label { display: flex; align-items: center; gap: 10px; font-size: 0.95rem; font-weight: 700; color: var(--ce-ink); }
    .ce-root .ep-n { flex: 0 0 auto; display: grid; place-items: center; width: 28px; height: 28px; border-radius: 50%; background: var(--ce-canvas); color: var(--ce-indigo); font-size: 0.9rem; }
    .ce-root .ep-q { font-family: "Poppins", sans-serif; font-size: 1.2rem; font-weight: 600; line-height: 1.35; color: var(--ce-ink); }
    .ce-root .ep-result { padding: 22px; border-radius: var(--ce-radius-sm); background: var(--ce-canvas); }
    .ce-root .ep-result .ep-n { background: var(--ce-indigo); color: #ffffff; }

    /* Plans */
    .ce-root .ce-card p.ep-price { margin: 8px 0 12px; font-family: "Poppins", sans-serif; font-size: 2rem; font-weight: 700; line-height: 1.1; color: var(--ce-ink); }
    .ce-root .ce-card p.ep-price span { font-size: 1rem; font-weight: 500; color: var(--ce-body); }

    @media (max-width: 1024px) {
      .ce-root .ep-flow { grid-template-columns: 1fr; gap: 14px; }
    }
  </style>

  <!-- ===================================================================
       1 · HERO · [REQUIRED]
       Purpose: the utility's promise and the main action.
       Left: eyebrow, h1, lead, supporting paragraph, brand card. Right: 3:2 image + buttons + guarantees line.
       Limits: EYEBROW ≤ 45 chars · H1 ≤ 14 words · LEAD ≤ 45 words · SUPPORT ≤ 40 words
               CARD_PHRASE ≤ 15 words · GUARANTEES ≤ 85 chars (3 true ideas separated by « · »)
       Variants: no logo → delete the .ce-hero-card · free demo → secondary button points to the demo
                 («Probar la demo») instead of #como-funciona.
       Image: 3:2 (1200×800); the only image with fetchpriority="high".
       =================================================================== -->
  <section class="ce-section ce-section--hero">
    <div class="ce-container ce-split ce-hero-split">
      <span class="ce-label ce-label--indigo">{{NOMBRE}} · {{PROMESA_CORTA}}</span>

      <div class="ce-hero-main ce-animate">
        <h1>{{H1}}</h1>
        <p class="ce-lead">{{LEAD}}</p>
        <p>{{PARRAFO_APOYO}}</p>
        <div class="ce-card ce-hero-card ep-hero-card">
          <img class="ce-logo-hs" src="{{LOGO_URL}}" alt="Logo de {{NOMBRE}}" width="170">
          <p>{{FRASE_TARJETA}}</p>
        </div>
      </div>

      <div class="ce-hero-visual ce-animate">
        <div class="ce-photo ce-shot">
          <img src="{{HERO_IMG_URL}}" alt="{{HERO_ALT}}" width="1200" height="800" fetchpriority="high">
        </div>
        <div class="ce-btn-row ce-btn-row--left ep-hero-actions">
          <a class="ce-btn" href="{{CTA_PRIMARIO_URL}}">{{CTA_PRIMARIO_TEXTO}}</a>
          <a class="ce-btn ce-btn--secondary" href="#como-funciona">Ver cómo funciona</a>
        </div>
        <p class="ce-small ce-hero-note ep-hero-note">{{NOTA_GARANTIAS}}</p>
      </div>
    </div>
  </section>

  <!-- ===================================================================
       2 · PROBLEM AND BENEFITS · [REQUIRED]
       Purpose: the professional's problem and what the utility solves.
       Head: LABEL ≤ 5 words · H2 ≤ 16 words · LEAD ≤ 40 words · optional SUPPORT ≤ 40 words.
       Cards: [REPEATABLE x2-6] icon + title ≤ 7 words + text ≤ 35 words. One distinct benefit each.
              An even number balances better. Icon: replace the <svg> contents with one from the icon
              library (references/design-system.md → Icon library).
       =================================================================== -->
  <section class="ce-section ce-section--canvas">
    <div class="ce-container">
      <div class="ce-head ce-head--wide">
        <span class="ce-label ce-label--indigo">{{BENEF_LABEL}}</span>
        <h2>{{BENEF_H2}}</h2>
        <p class="ce-lead">{{BENEF_LEAD}}</p>
        <p>{{BENEF_APOYO}}</p>
      </div>

      <div class="ce-grid-2">
        <!-- [REPEATABLE x2-6] -->
        <div class="ce-card ce-animate">
          <div class="ce-icon-circle">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.2 1 2.1h5c0-.9.4-1.6 1-2.1A6 6 0 0 0 12 3z"/></svg>
          </div>
          <h3 class="ce-mb-12">{{BENEF_TITULO}}</h3>
          <p>{{BENEF_TEXTO}}</p>
        </div>
        <!-- /REPEATABLE -->
      </div>
    </div>
  </section>

  <!-- ===================================================================
       3 · HOW IT WORKS · [REQUIRED]
       Purpose: the real user journey, in the order it happens. Keep id="como-funciona" (hero button targets it).
       Head: LABEL «Cómo funciona» (editable) · H2 ≤ 14 words · LEAD ≤ 30 words.
       Steps: [REPEATABLE x2-6] title ≤ 6 words (imperative verb) + text ≤ 35 words.
              Best 2, 4 or 6. With 3 or 5, the last one gets style="grid-column:1 / -1".
       =================================================================== -->
  <section class="ce-section" id="como-funciona">
    <div class="ce-container">
      <div class="ce-head ce-head--center ce-head--wide">
        <span class="ce-label ce-label--indigo">Cómo funciona</span>
        <h2>{{FUNC_H2}}</h2>
        <p class="ce-lead">{{FUNC_LEAD}}</p>
      </div>
      <div class="ce-steps">
        <!-- [REPEATABLE x2-6] number 1, 2, 3… -->
        <div class="ce-card ce-step ce-animate">
          <span class="ce-step-num">{{N}}</span>
          <div>
            <h4>{{PASO_TITULO}}</h4>
            <p>{{PASO_TEXTO}}</p>
          </div>
        </div>
        <!-- /REPEATABLE -->
      </div>
    </div>
  </section>

  <!-- ===================================================================
       4 · DEMONSTRATION · [OPTIONAL] (recommended when real examples exist)
       Purpose: proof the utility works, shown as an input → result journey.
       Part A (text + image): LABEL free («Punto de partida», «Un ejemplo», «Así se ve»…) · H2 ≤ 16 words
              · LEAD ≤ 40 words · SUPPORT ≤ 35 words · optional 4:3 image (1200×900).
       Part B (examples): [REPEATABLE x1-4] each example is a 2-4 step flow; the last step is the RESULT
              (class ep-result). Set columns with style="--ep-cols: …":
                2 steps → 1fr 1.6fr  ·  3 steps → (default)  ·  4 steps → 0.8fr 1fr 1fr 1.5fr
              Quotes and sample texts use guillemets «…». Only examples supplied or validated by the client.
       Variants (replace part B): see the commented blocks at the end of this section.
       No image: drop the image column and keep the text in .ce-head ce-head--wide.
       =================================================================== -->
  <section class="ce-section ce-section--canvas">
    <div class="ce-container">
      <div class="ce-split">
        <div>
          <span class="ce-label ce-label--indigo">{{DEMO_LABEL}}</span>
          <h2 class="ce-mb-24">{{DEMO_H2}}</h2>
          <p class="ce-lead ce-mb-20">{{DEMO_LEAD}}</p>
          <p>{{DEMO_APOYO}}</p>
        </div>
        <div class="ce-photo ce-shot">
          <img src="{{IMG2_URL}}" alt="{{IMG2_ALT}}" width="1200" height="900" loading="lazy">
        </div>
      </div>

      <div class="ep-examples ce-mt-28">
        <!-- [REPEATABLE x1-4] -->
        <div class="ce-card ep-ex ce-animate">
          <span class="ep-tag">{{EJ_ETIQUETA}}</span>
          <div class="ep-flow">
            <div class="ep-step">
              <span class="ep-label"><span class="ep-n">1</span>{{EJ_PASO1_ETIQUETA}}</span>
              <p class="ep-q">{{EJ_PASO1_TEXTO}}</p>
            </div>
            <div class="ep-step">
              <span class="ep-label"><span class="ep-n">2</span>{{EJ_PASO2_ETIQUETA}}</span>
              <p>{{EJ_PASO2_TEXTO}}</p>
            </div>
            <div class="ep-step ep-result">
              <span class="ep-label"><span class="ep-n">3</span>{{EJ_RESULTADO_ETIQUETA}}</span>
              <p>{{EJ_RESULTADO_TEXTO}}</p>
            </div>
          </div>
        </div>
        <!-- /REPEATABLE -->
      </div>

      <!-- VARIANT B · two app screenshots (replaces .ep-examples)
      <div class="ce-grid-2 ce-mt-28">
        <img class="ce-shot" src="{{CAPTURA1_URL}}" alt="{{CAPTURA1_ALT}}" width="1200" height="900" loading="lazy">
        <img class="ce-shot" src="{{CAPTURA2_URL}}" alt="{{CAPTURA2_ALT}}" width="1200" height="900" loading="lazy">
      </div>
      -->
      <!-- VARIANT C · part A only (text + image): delete .ep-examples and any demonstration CSS left unused -->
    </div>
  </section>

  <!-- ===================================================================
       5 · CRITERIA AND GUARANTEES · [OPTIONAL, but REQUIRED when the utility handles personal data,
           generates content or gives recommendations in a health context]
       Purpose: the utility's limits and who keeps the judgement. It builds trust, it doesn't weaken the pitch.
       Text: LABEL ≤ 4 words · H2 ≤ 14 words · LEAD ≤ 35 words.
       Notice (.ce-notice): one bold sentence + one supporting sentence. Required if the utility can
              influence clinical decisions.
       List: [REPEATABLE x2-6] bold phrase (≤ 8 words) + explanation ≤ 30 words. Only true statements about
              the real utility; never promise regulatory compliance unless confirmed.
       4:3 image optional: see the no-image variant below.
       =================================================================== -->
  <!-- VARIANT · no image: replace the whole <div class="ce-split"> (image + text) with
         <div class="ce-head ce-head--wide">
           <span class="ce-label ce-label--indigo">{{CRIT_LABEL}}</span>
           <h2>{{CRIT_H2}}</h2>
           <p class="ce-lead">{{CRIT_LEAD}}</p>
           <div class="ce-notice"><p><strong>{{CRIT_AVISO_NEGRITA}}</strong> {{CRIT_AVISO_TEXTO}}</p></div>
         </div>
       and keep the list card as is. -->
  <section class="ce-section">
    <div class="ce-container">
      <div class="ce-split">
        <div class="ce-photo ce-shot">
          <img src="{{IMG3_URL}}" alt="{{IMG3_ALT}}" width="1200" height="900" loading="lazy">
        </div>
        <div>
          <span class="ce-label ce-label--indigo">{{CRIT_LABEL}}</span>
          <h2 class="ce-mb-20">{{CRIT_H2}}</h2>
          <p class="ce-lead ce-mb-20">{{CRIT_LEAD}}</p>
          <div class="ce-notice">
            <p><strong>{{CRIT_AVISO_NEGRITA}}</strong> {{CRIT_AVISO_TEXTO}}</p>
          </div>
        </div>
      </div>

      <div class="ce-card ce-mt-28 ce-animate">
        <ul class="ce-list ce-list--check">
          <!-- [REPEATABLE x2-6] the content goes inside a <span> so the text flows in a single column -->
          <li><span><strong>{{CRIT_ITEM_NEGRITA}}</strong> {{CRIT_ITEM_TEXTO}}</span></li>
          <!-- /REPEATABLE -->
        </ul>
      </div>
    </div>
  </section>

  <!-- ===================================================================
       6 · WHO IT IS FOR · [OPTIONAL] (recommended)
       Purpose: who the utility is for, with the real target client profile.
       H2 ≤ 8 words · LEAD ≤ 30 words · optional SUPPORT ≤ 30 words.
       Class ep-who: keep only if this section is the last one before the closing; otherwise remove it.
       =================================================================== -->
  <section class="ce-section ce-section--canvas ep-who">
    <div class="ce-container">
      <div class="ce-about">
        <div>
          <span class="ce-label ce-label--indigo">Para quién es</span>
          <h2>{{PARA_H2}}</h2>
        </div>
        <div class="ce-about-text">
          <p class="ce-lead">{{PARA_LEAD}}</p>
          <p>{{PARA_APOYO}}</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================================================================
       7 · PLANS · [OPTIONAL] (only when price and terms are confirmed in the registry / the app)
       Purpose: 1-3 plans. Never invent prices, trial periods or limits. id="planes" is used by the registry (anchor).
       Card: [REPEATABLE x1-3] name ≤ 3 words · price · period · description ≤ 20 words · 3-6 features · button.
       1 plan → style="grid-template-columns:minmax(0,480px);justify-content:center" on the container
       2 plans → change ce-grid-3 to ce-grid-2 · 3 plans → ce-grid-3 (as is).
       Alternate the background against neighbouring sections (canvas ↔ white).
       =================================================================== -->
  <section class="ce-section" id="planes">
    <div class="ce-container">
      <div class="ce-head ce-head--center ce-head--wide">
        <span class="ce-label ce-label--indigo">Planes</span>
        <h2>{{PLANES_H2}}</h2>
        <p class="ce-lead">{{PLANES_LEAD}}</p>
      </div>
      <div class="ce-grid-3">
        <!-- [REPEATABLE x1-3] -->
        <div class="ce-card ce-animate">
          <span class="ce-label ce-label--indigo">{{PLAN_NOMBRE}}</span>
          <p class="ep-price">{{PLAN_PRECIO}} <span>{{PLAN_PERIODO}}</span></p>
          <p class="ce-mb-20">{{PLAN_DESCRIPCION}}</p>
          <ul class="ce-list ce-list--check ce-mb-20">
            <li><span>{{PLAN_CARACTERISTICA}}</span></li>
          </ul>
          <div class="ce-btn-row ce-btn-row--left">
            <a class="ce-btn" href="{{PLAN_CTA_URL}}">{{PLAN_CTA_TEXTO}}</a>
          </div>
        </div>
        <!-- /REPEATABLE -->
      </div>
    </div>
  </section>

  <!-- ===================================================================
       8 · FAQ · [OPTIONAL]
       Purpose: real doubts that block sign-up (data, cost, compatibility, support, limits).
       [REPEATABLE x3-8] question ≤ 14 words · answer ≤ 60 words. Don't repeat what «Criteria» already says.
       If included, also add the FAQPage JSON-LD block at the end.
       =================================================================== -->
  <section class="ce-section ce-section--canvas">
    <div class="ce-container">
      <div class="ce-head ce-head--center ce-head--wide">
        <span class="ce-label ce-label--indigo">Preguntas frecuentes</span>
        <h2>{{FAQ_H2}}</h2>
      </div>
      <div class="ce-faq">
        <!-- [REPEATABLE x3-8] -->
        <details>
          <summary>{{FAQ_PREGUNTA}}</summary>
          <p>{{FAQ_RESPUESTA}}</p>
        </details>
        <!-- /REPEATABLE -->
      </div>
    </div>
  </section>

  <!-- ===================================================================
       9 · CLOSING · [REQUIRED]
       Purpose: one last invitation to act, with no new information. The ONLY dark section of the page.
       LABEL ≤ 5 words · H2 ≤ 16 words · P ≤ 40 words · button = same destination as the primary CTA.
       Price line [OPTIONAL]: only if the price is confirmed. Login link [OPTIONAL]: only if the utility has login.
       =================================================================== -->
  <section class="ce-section ce-section--navy">
    <div class="ce-container">
      <div class="ce-cta">
        <span class="ce-label">{{CIERRE_LABEL}}</span>
        <h2>{{CIERRE_H2}}</h2>
        <p>{{CIERRE_TEXTO}}</p>
        <!-- [OPTIONAL] price line: delete the <p> if the price is not confirmed -->
        <p class="ce-small">{{CIERRE_PRECIO}}</p>
        <div class="ce-btn-row">
          <a class="ce-btn" href="{{CTA_PRIMARIO_URL}}">{{CTA_PRIMARIO_TEXTO}}</a>
        </div>
        <!-- [OPTIONAL] login link: delete the <p> if the utility has no login -->
        <p class="ce-small ce-mt-20">¿Ya tienes una cuenta? <a class="ce-link" href="{{LOGIN_URL}}">Iniciar sesión</a></p>
        <!-- [OPTIONAL] closing guarantee note: one short sentence -->
        <p class="ce-small">{{CIERRE_NOTA}}</p>
      </div>
    </div>
  </section>

  <!-- ===================================================================
       10 · STRUCTURED DATA · [REQUIRED]
       description = the page's meta description (≤ 160 chars). url = final landing URL.
       Add "offers" only if the price is confirmed.
       =================================================================== -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "SoftwareApplication",
    "name": "{{NOMBRE}}",
    "applicationCategory": "BusinessApplication",
    "operatingSystem": "Web",
    "description": "{{META_DESCRIPCION}}",
    "url": "https://potenciatuempresa.com/herramientas/{{SLUG}}/",
    "publisher": { "@type": "Organization", "name": "Skaldcraft", "url": "https://skaldcraft.com/" }
  }
  </script>

  <!-- [OPTIONAL] FAQPage JSON-LD: only if section 8 exists; one entry per question, same text
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
      { "@type": "Question", "name": "{{FAQ_PREGUNTA}}", "acceptedAnswer": { "@type": "Answer", "text": "{{FAQ_RESPUESTA}}" } }
    ]
  }
  </script>
  -->
</div>

```
