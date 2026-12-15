---
name: potencia-style-builder
description: "Builds, adapts and reviews HTML pages, sections and landing pages for potenciatuempresa.com in its single visual system, Clinical Editorial (indigo, lavender, white cards, navy closing band, Poppins and DM Sans). Covers every page type: home, services, about, contact, forms, resources, skills, and the landing page of each utility or tool at /herramientas/slug/ (HappySchedule, EverPost, ClientFlow, edu and new ones) with a flexible template, structured data and the herramientas.php registry entry. Use whenever the user asks for a page, section, landing, sales page or 'usa la plantilla' for this site, a new utility or tool for the web, or to restyle or review an existing page, even without naming the style."
---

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
