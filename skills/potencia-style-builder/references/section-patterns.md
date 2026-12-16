# Section Patterns

Canonical HTML for the "Clinical Editorial" system as seen on the live site. All classes assume `assets/potencia-ce.css` is loaded and everything sits inside `.ce-root`. Copy the pattern that fits, then fill in real content.

**Language rule:** the site's visible copy is Spanish. Bracketed text like `[Headline]` is an instruction in English — replace it with Spanish copy (or the user's own copy, verbatim). Fixed UI strings (labels, buttons, consent lines) are already Spanish.

**Header / Footer:** on the live site the header (fixed, translucent indigo) and footer come from the WordPress theme — see `wordpress-astra.md` → Site chrome. Only output the Header and Footer patterns for standalone pages or when asked. The footer pattern is an assumption (not seen in the reference screenshots).

**Section rhythm:** hero → content sections alternating white / lavender (one indigo solutions section at most) → closing band. The closing band is navy by default; indigo and navy are never adjacent. Site-mode pages start with the overrides block (`design-system.md` → Page Overrides Block) and use `ce-root ce-root--compact` unless they open with the photo hero. Utility landings add `ce-root--utility` (green accent, tighter scale) and may give the demonstration section `ce-section--soft`; eyebrows keep the class `ce-label--indigo` but render green there.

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

## Closing Band — navy

For a skill page this is the single final contact box (criterio acordado el 16 dic 2026; see skeleton item 4): white heading and text tied to this skill's problem, reusing its tone/content with no invented promises or testimonials. One primary button «Reservar llamada de 15 minutos» → https://cal.com/skaldcraft-qyjnsb/15min and, when it fits, a discreet secondary link to the contact form at https://potenciatuempresa.com/contacto/#contactar, with a 28px gap below the booking button (CSS: .ce-cta .ce-btn-row + .ce-small). Never put another skill inside this box. Below and outside it, an optional small line «También te puede interesar: <otra skill>» only when that skill is the natural next step; otherwise omit it. On other content pages keep one primary button; an eyebrow, if used, takes no `ce-label--indigo` here: the overrides block makes it white.

```html
<section class="ce-section ce-section--navy" id="contacto">
  <div class="ce-container ce-center">
    <div class="ce-cta">
      <h2>[Closing headline tied to this skill's problem]</h2>
      <p>[Supporting text tied to the problem, ≤ 40 words]</p>
      <div class="ce-btn-row">
        <a class="ce-btn" href="https://cal.com/skaldcraft-qyjnsb/15min">Reservar llamada de 15 minutos</a>
      </div>
      <p class="ce-small">¿Prefieres escribirnos? <a class="ce-link" href="https://potenciatuempresa.com/contacto/#contactar">Ir a contacto</a></p>
    </div>
  </div>
</section>
<!-- Solo si es el paso natural; si no, omitir esta sección: -->
<section class="ce-section ce-section--compact">
  <div class="ce-container ce-center">
    <p class="ce-small">También te puede interesar: <a href="https://potenciatuempresa.com/skills/[otra-skill]/">[Otra skill]</a></p>
  </div>
</section>
```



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


## Aviso reutilizable de skill (dos niveles)

Junto a la plantilla de cada skill va el aviso fijo de nivel 1, con el shortcode del tema hijo (la redacción y el enlace a las normas viven solo en `astra-child/inc/aviso-skill.php`; los estilos, en `.ce-skills-aviso` de `potencia-ce.css`):

```text
[potencia_aviso_skill]
```

Renderiza: «Antes de usar: no incluyas datos de pacientes ni información clínica, y revisa siempre el resultado. Normas de uso», con enlace a https://potenciatuempresa.com/skills/normas-de-uso/.

Nivel 2 opcional: una frase específica de la skill con el atributo `aviso` (texto plano, sin HTML):

```text
[potencia_aviso_skill aviso="Si la reseña menciona a una persona, no copies su nombre."]
[potencia_aviso_skill aviso="Evita nombres de pacientes y motivos de consulta en el recordatorio."]
```

No copies el texto fijo en la página: si cambia, se actualiza en el shortcode y cambia en todas las skills a la vez.

En las páginas de skill (un único widget HTML de Elementor) pégalo dentro de ese HTML, justo antes de `<div class="ce-template">`: el tema procesa este shortcode dentro del widget HTML, aunque Elementor no ejecute shortcodes ahí.



## Página de skill — criterio flexible: esqueleto mínimo + bloques elegibles

Criterio flexible autorizado por Ángel el 16 dic 2026. Sustituye la estructura modular fija: una página de skill no se rellena con los mismos módulos que las demás, sino con un **esqueleto mínimo obligatorio** más **máximo 3 bloques opcionales elegidos según la tarea**. La extensión la manda la complejidad de la tarea, no la plantilla de página: una skill sencilla se explica en pocas secciones y una compleja puede necesitar más detalle dentro de sus bloques, nunca más bloques de los permitidos. Plantilla única lista para copiar, adaptar y pegar en el widget HTML de la página hija de `/skills/`: [`assets/plantilla-skill.html`](../assets/plantilla-skill.html). Trae este esqueleto obligatorio, los siete bloques opcionales comentados (máximo 3) y, en su cabecera, el paso a paso mínimo de publicación (alta en `inc/skills.php`, página con el slug, pegar, Yoast, publicar y purgar).

### Esqueleto mínimo obligatorio

1. **Cabecera con resultado** (`.ce-section.ce-skillpage-hero`): titular que dice el resultado, una línea de para quién es y qué se obtiene, y botón «Usar plantilla» a `#plantilla`. Sin aviso en la cabecera.
2. **Ejemplo antes/después** propio de la skill, con nota de que es orientativo. Muestra el cambio que produce la plantilla; si el material base no trae ejemplo, se construye solo con lo que el prompt ya promete, sin inventar resultados.
3. **Plantilla** (`id="plantilla"`): shortcode `[potencia_aviso_skill aviso="…"]` justo encima de `.ce-template`, botón `<button type="button" class="ce-btn" id="ce-copy">` y `<pre id="ce-template">` con el prompt, huecos entre corchetes en `.ce-fill` y nota de cómo completar los huecos. Las reglas de seguridad del prompt se mantienen intactas. Sin `<style>` inline ni script de copiar: ya son globales.
4. **Cierre de contacto** (criterio acordado el 16 dic 2026): cuadro final único navy (`ce-section--navy`, `id="contacto"`) con titular y texto ligados al problema de esta skill, reutilizando su tono y contenido sin inventar promesas ni testimonios. Botón principal siempre «Reservar llamada de 15 minutos» → https://cal.com/skaldcraft-qyjnsb/15min y, si encaja, enlace secundario discreto a https://potenciatuempresa.com/contacto/. Nunca otra skill dentro del cuadro principal. Debajo del cuadro, fuera de él, línea discreta en texto pequeño «También te puede interesar: <otra skill>» solo cuando sea el paso natural; si no, se omite.

### Bloques opcionales elegibles (máximo 3)

- **Ajustes rápidos**: cuando el resultado admite variantes que el usuario pedirá casi seguro (tono, longitud, canal, situación). Frases reutilizables propias de la tarea, no «hazlo más corto» sin más.
- **Errores frecuentes**: cuando el material base (reglas del prompt, aviso, ejemplo) muestra fallos concretos y propios de esta tarea. Cada error se nombra con su consecuencia o su corrección.
- **Antes de empezar**: cuando la tarea exige datos, material o una condición previa sin los que la plantilla rinde mal o no se puede usar. Va antes de la plantilla.
- **Variantes por situación**: cuando el mismo encargo cambia de verdad según el caso (tipo de paciente, canal, momento) y conviene dar la variante hecha en vez de dejarla a la improvisación.
- **Lista de revisión**: cuando el resultado se publica o se envía fuera y hay comprobaciones concretas previas a ese paso. Solo comprobaciones que el material base ya exige.
- **Límites propios**: cuando conviene acotar qué no hace la skill o dónde debe parar el usuario, con límites específicos de la tarea. Puede combinarse con la FAQ en un solo bloque («Límites y preguntas»).
- **FAQ**: solo si hay preguntas reales y distintas que ningún otro bloque responde ya; máximo 3. Nada de preguntas genéricas de plantilla («¿con qué asistente funciona?», «¿qué beneficio obtengo?») ni de repetir lo que ya dice otro bloque.

### Reglas de decisión

- Cada bloque debe responder a una pregunta que el usuario se hace en ese punto de la página. Si no se puede formular esa pregunta con las palabras del usuario, el bloque no entra.
- Máximo 3 bloques opcionales. Si parecen necesarios más, se fusionan los que responden a la misma pregunta o se recorta el menos útil; no se supera el máximo.
- Prueba de trasplante: si un bloque podría pegarse en otra skill cambiando solo el nombre, se reescribe con el material propio de esta tarea o se elimina.
- El contenido base manda: ejemplo, errores y preguntas se extraen del material existente (prompt y sus reglas, ejemplo, aviso, FAQ actual), sin rellenar huecos ni inventar funciones. Si el material no da para un bloque, ese bloque no se crea.
- Sin módulos de relleno: fuera «Qué puedes conseguir», «Cómo utilizarla» genérico, «Para quién es» como sección y la FAQ de plantilla. Lo que de ahí aporte se funde en la cabecera, la nota de la plantilla o el cierre.
- El orden sigue a la pregunta: «Antes de empezar» antes de la plantilla; ajustes, errores y revisión después de usarla; límites y FAQ al final, antes del cierre.
- Al entregar una skill se registra qué bloques se eligieron y por qué, como evidencia de que la elección responde a la tarea.

Desde `potencia-ce.css` v2.17 la caja de plantilla (`.ce-template*`, `.ce-fill`), la cabecera `.ce-skillpage-hero` y el botón de copiar son globales: no pegues `<style>` ni scripts de copiar en la página. Al rehacer una página existente, deja el SEO de Yoast acorde al nuevo contenido y la canonical intacta.

## Catálogo de skills: registro único, no tarjetas a mano

Las tarjetas del catálogo `/skills/` no se escriben en el widget HTML. La fuente única de datos es el registro de `astra-child/inc/skills.php` (`potencia_skills_registro()`): cada skill se da de alta ahí una sola vez, con su slug (la página hija de `/skills/`), título, descripción corta, categoría, para quién, tres beneficios y estado (`activa` o `en revisión`).

- Una skill nueva se da de alta en el registro y su tarjeta aparece sola en el catálogo, dentro del bloque de su categoría; no hay que tocar la página. Si su categoría es nueva, se añade también a `potencia_skills_categorias()` (id de ancla => nombre visible) y el chip de categoría aparece solo.
- El catálogo solo lleva dos shortcodes en su widget HTML: `[potencia_skills_tarjetas parte="chips"]` en la intro (navegación de chips de categoría) y `[potencia_skills_tarjetas]` donde van los bloques de tarjetas. Solo se muestran las skills con estado `activa`.
- El hero de la página de cada skill debe usar los mismos título y descripción corta que figuran en el registro, para que la tarjeta y la página digan lo mismo. Si se cambia un texto, se cambia en el registro y se refleja en el hero.
- La tarjeta se renderiza con las clases `ce-*` de siempre (`ce-skill-category`, `ce-skills-list`, `ce-card ce-skill`, `ce-skill-main`, `ce-skill-who`, `ce-list ce-list--check`, `ce-skill-foot`); no copies ese HTML a mano en ninguna página.




