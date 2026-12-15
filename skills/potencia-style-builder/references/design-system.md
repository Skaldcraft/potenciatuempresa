# Design System — "Clinical Editorial" (Indigo / Lavender, green accent on utilities)

Reference for creative decisions not covered by a section pattern. Read `assets/potencia-ce.css` and `section-patterns.md` first. Everything here is about look and structure only — page copy is never part of the design system.

Values marked **measured** were sampled from reference screenshots of the live site (Oct 2026). Values marked **approx.** were judged by eye and should be confirmed against Elementor's global settings.

## Design Character

Calm healthcare-tech editorial: bright, human photography; one strong indigo, with a restrained forest-green secondary accent on utility landings; lavender canvas; white cards with soft shadows; generous spacing; large friendly type. Trustworthy and contemporary, not futuristic. The technology stays invisible — the people are the subject.

Avoid: robot/hologram/neon-AI imagery, dense dashboards, hard dark shadows, more than the two accents (indigo + utility green), decorative clutter.

## Color Palette

| Role | Hex | Usage |
|---|---:|---|
| Indigo | `#2235DD` (measured) | Primary buttons, links, focus, full-bleed indigo sections, theme header (at 65% opacity); icons outside utility pages |
| Deep blue | `#18238F` (`--ce-blue-deep`, v2.15) | Utility landings only: section eyebrows (`ce-label--indigo`) |
| Forest green | `#355E3B` (`--ce-green`, v2.13) | **Utility landings only** (`ce-root--utility`): icons, checks, step numbers, card top line, accordion marker, secondary buttons |
| Green hover | `#2B4A30` (`--ce-green-dark`) | Hover of green buttons |
| Soft green | `#F3F7F3` (`--ce-green-soft`) / line `#D5E3D6` | Notice, result block, demonstration section (`ce-section--soft`, max. 1 per page) |
| Lavender canvas | `#F0F1FD` (measured) | Page/section background, icon circles, tags, form-field fills |
| White | `#FFFFFF` | Default section background, cards, form wrapper |
| Navy | `#0B1B2F` (live stylesheet, `--ce-navy`) | The closing band only (`ce-section--navy`), one per page |
| Ink | `#05060F` (measured) | Headings, card titles, labels |
| Body | `#444444` (measured) | Paragraph text |
| Soft border | `#E4E5F0` (measured) | Field borders, dividers, resource-card meta line |
| Photo placeholder | `#5A5B6F` (measured) | Photo + tint tone; placeholder for hero/CTA photos |
| Photo tint | `rgba(20,24,60,0.55)` (approx.) | Overlay over hero and CTA-band photos |

Rules:
- Two accents only: indigo (primary) and, on utility landings, forest green `#355E3B` (secondary, ≈10 % of the page: 85 % neutrals, 10 % green, 5 % indigo CTA). Green never replaces the indigo of primary CTAs. Indigo may fill a whole section (solutions block) and every primary button. Text on indigo is white.
- Alternate section backgrounds white → lavender → (indigo once) → … → navy closing band. There is never more than one indigo section or one navy band, and they are never adjacent.
- A soft left-to-right fade lavender → white (`.ce-section--fade`) is allowed for editorial split sections. No other gradients.
- No other colours. Navy `#0B1B2F` is used only for the closing band; green is an accent, never a status colour (no red/green status colours).
- `ce-section--soft` (soft green): utility landings only, at most one per page, normally the demonstration; never adjacent to a canvas section.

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

## Utility landings (`ce-root--utility`, stylesheet v2.15)

Opt-in modifier next to `ce-root--compact`: `<div class="ce-root ce-root--compact ce-root--utility">`. Everything below applies only inside it; other pages are unchanged.

| Element | Utility value (v2.14) |
|---|---|
| Wrapper | full-bleed (`width:100vw`), bands reach the viewport edges |
| Container | `--ce-wrap` 1120px (1040 narrow · 1200 wide), padding 20–40px |
| Body / card text | 16px / 15px |
| h1 / h2 / h3 / h4 | 28–36 / 22–27 / 17–19 / 16px |
| Lead | 16–18px |
| Eyebrow | 13px bold, +0.12em, deep blue `#18238F` (tag-like exception) |
| Section padding | 36–60px (28px mobile) |
| Cards | 12px radius, 3px green top line, padding 18–26px |
| Icon circle / step number | 44px, soft-green fill, green glyph |
| Buttons | min-height 46px, 15px; primary indigo; secondary green outline |
| Colour roles | indigo = action (primary buttons invert on hover: white bg, indigo text and border) · deep blue `#18238F` = eyebrows · green = content (links, icons, checks, numbers, notices, h2 accent bar, soft sections) · navy = closing |
| «Para quién es» | `ce-about ce-about--panel`: white panel, soft-green head half with icon circle + eyebrow + h2, text half on the right; stacks on mobile |

Page-level `ep-*` rules use `var(--ce-green, #355E3B)` fallbacks, so a stale cache or an older stylesheet degrades gracefully instead of losing colour.

## Layout

- Container max-width ~1240px (utility landings: `--ce-wrap` 1120px); horizontal padding 20–48px.
- Section padding 56px (mobile) to ~112px (desktop); utility landings 40–72px.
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

- Horizontal padding 20–24px on mobile; h1 drops to ~30–40px; body ≥ 16px (17px on non-utility pages).
- Overlap cards stack to one column; overlap distance shrinks (96 → 64px).
- Buttons ≥ 52px tall; touch targets ≥ 44px.
- Header nav links hide on mobile in standalone headers (`.ce-nav-link`).

## Do Not Use

- Navy anywhere except the closing band; `#2F3FE7`, `#071A3A` (the old navy), Manrope, Cormorant Garamond (superseded systems)
- Gradients other than the lavender → white fade; glass effects; neon glows; hard shadows
- Card radius below 12px or above ~20px
- More than the two accents (indigo + utility green); green on non-utility pages; green or indigo as body-text colour; red/green status colours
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
  .ce-root .ce-section--soft { background: var(--ce-green-soft, #F3F7F3); }          /* utility landings: soft-green section */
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
