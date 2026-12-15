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

**Status (Dec 2026): already installed.** `functions.php` of `astra-child` enqueues `assets/potencia-ce.css` (stylesheet v2.13; v2.13 adds the opt-in `.ce-root--utility` block at the very end, so older pages are unaffected), so site mode is the default. The steps below are kept for reinstalling on another environment.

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

### Updating the stylesheet without losing configuration

1. **Back up first:** download the current `potencia-ce.css` from `astra-child/assets/` (keep it as `potencia-ce.v2.12.css`) and copy Additional CSS (it holds `#textos-intro` and the fixed-header rules) to a text file.
2. Replace **only** `potencia-ce.css`; do not touch `functions.php`, `style.css` or Additional CSS. The `filemtime()` version in the enqueue already busts the browser cache.
3. v2.13 is additive and scoped to `.ce-root--utility`; the existing landings (HappySchedule, EverPost, ClientFlow, edu) do not change until their wrapper gains that class. Switch them one at a time and compare 1366 / 1024 / 390px.
4. Purge page cache, server cache and Cloudflare; confirm `potencia-ce-css` loads after `astra-child-style-css`.
5. **Rollback:** upload the saved v2.12 file and purge again. Pages with the `ce-root--utility` class simply fall back to the old look; the template's inline `ep-*` rules keep `var(--ce-green, #355E3B)` fallbacks, so nothing becomes invisible.
6. Keep the stylesheet header (`v2.x` lines) in sync with the copy bundled in the skill; the skill's copy is a mirror and the live theme file is the source of truth.

## 3. Live vs skill — mismatches to decide on

Values below are what Astra emits in the page HTML; Elementor's kit may override some for Elementor widgets (check with DevTools on a rendered element before changing anything).

| Item | Live (Astra output) | Skill | Where to change |
|---|---|---|---|
| Headings font | DM Sans 600 (Elementor also loads Poppins) | Poppins 600 | Astra → Global → Typography (Headings); Elementor Site Settings → Global Fonts |
| Body text colour | `#131739` (global colour 3) | `#444444` | Astra Global Colors / Elementor kit |
| Body size on phones | **14px** at ≤544px; rem base shrinks to 91.2% at ≤921px | ≥ 16px (17px non-utility, 16px utility) | Astra → Global → Typography (responsive) |
| H1 / H2 on phones | 36px / 24px | h1 ≈ 40px | same |
| Buttons | text colour = hover colour `#1a2bc6` on indigo; hover text = hover background (text vanishes); radius 8px; 18px/700 | white text; radius 12px; min-height 56px | Astra → Global → Buttons |
| Header CTA | 24px desktop, 16px tablet, **10px phone**, radius 6px, uppercase | 12px pill (measured) | Astra header builder → Button |
| Form fields | radius 4px, 40px high; focus border `#046BD2` (off-palette blue); labels 14px/500 | radius 12px; labels 16px/700; focus indigo | Astra → Global → Forms; or Fluent Forms override CSS in `design-system.md` |
| Footer | Astra builder, white background | indigo standalone footer (assumption) | pattern is for standalone pages only |
| Palette | slots 3 and 7 = `#131739` (dark navy), slot 6 `#E4E7FD`, slot 8 `#222222` | navy `#0B1B2F` only for the closing band; border `#E4E5F0`; utility green `#355E3B` / `#2B4A30` / `#F3F7F3` (only inside `.ce-root--utility`, not an Astra global colour) | Astra Global Colors |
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
