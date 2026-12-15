#!/usr/bin/env python3
"""Verifica una página generada con potencia-style-builder.

Uso:
  python scripts/verificar_pagina.py pagina.html [--tipo pagina|utilidad] [--render DIR]

ERRORES (salida 1): placeholders {{...}}, etiquetas sin cerrar, número de <h1> distinto de 1,
  href vacío o "#", imágenes sin alt, más de una sección navy o navy que no es la última.
  Con --tipo utilidad, además: falta id="como-funciona", falta la sección navy de cierre,
  JSON-LD ausente o inválido.
  Con --tipo utilidad (v2.13), además: falta el contenedor .ce-root con ce-root--compact y
  ce-root--utility; más de una sección ce-section--soft (verde suave).
AVISOS: comentarios de instrucciones sin borrar, comillas rectas en el texto visible,
  rótulos sin ce-label--indigo fuera del cierre, fondos repetidos en secciones consecutivas
  (blanco / canvas / soft / navy), ce-section--soft junto a una canvas o fuera de .ce-root--utility,
  colores HEX fuera de la paleta, clases heredadas pg-/pt-, estilos inline de color o tamaño de
  texto, !important, enlaces sin esquema (p. ej. «dominio.com» sin https://), imágenes no WebP o
  sin width/height, hero sin fetchpriority o resto sin loading="lazy", formularios con datos
  personales sin casilla de consentimiento, FAQ sin JSON-LD FAQPage.
--render DIR: guarda capturas a 1366 y 390 px (necesita playwright) usando assets/potencia-ce.css
  y sustituye las imágenes remotas por un marcador gris; comprueba desbordes horizontales.
"""
import argparse, base64, json, re, sys
from html.parser import HTMLParser
from pathlib import Path

VOID = {"img", "br", "hr", "meta", "link", "input", "source"}
ALLOWED_COMMENTS = ("IMAGEN PROVISIONAL", "PROVISIONAL IMAGE", "PRECIO", "PRICE")
PALETTE = {  # paleta oficial (design-system.md); el verde solo en landings de utilidad
    "2235dd", "f0f1fd", "ffffff", "05060f", "444444", "e4e5f0", "5a5b6f", "0b1b2f",
    "355e3b", "2b4a30", "f3f7f3", "d5e3d6", "18238f",
}


class P(HTMLParser):
    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.stack, self.errors, self.warnings = [], [], []
        self.h1 = 0
        self.ids, self.sections, self.texts = set(), [], []
        self.imgs, self.hrefs, self.jsonld = [], [], []
        self.root_cls, self.legacy, self.inline_style = None, [], []
        self.forms, self.consent, self.has_faq = 0, False, False
        self.personal = False
        self._script = None
        self._skip = 0

    def _classes(self, attrs):
        return (dict(attrs).get("class") or "").split()

    def _open(self, tag, attrs):
        a = dict(attrs)
        cls = self._classes(attrs)
        if a.get("id"):
            self.ids.add(a["id"])
        if "ce-root" in cls and self.root_cls is None:
            self.root_cls = cls
        self.legacy += [c for c in cls if c.startswith(("pg-", "pt-"))]
        if a.get("style") and re.search(r"(color|background|font-size)\s*:", a["style"], re.I):
            self.inline_style.append(a["style"][:60])
        if tag == "form":
            self.forms += 1
        if tag == "input":
            if a.get("type") == "checkbox" and a.get("name") == "consentimiento":
                self.consent = True
            if a.get("type") in ("email", "tel", "text") or a.get("name") in ("nombre", "email", "telefono"):
                self.personal = True
        if "ce-faq" in cls:
            self.has_faq = True
        if tag == "h1":
            self.h1 += 1
        if tag == "section":
            self.sections.append(cls)
        if tag == "a":
            self.hrefs.append(a.get("href"))
        if tag == "img":
            a = dict(a)
            a["_hero"] = any("ce-hero-visual" in c for _, c in self.stack)
            a["_logo"] = "ce-logo-hs" in cls
            self.imgs.append(a)
        if "ce-label" in cls and "ce-label--indigo" not in cls:
            in_navy = any("ce-section--navy" in c for _, c in self.stack)
            if not in_navy:
                self.warnings.append("Rótulo .ce-label sin ce-label--indigo fuera del cierre")
        return cls

    def handle_starttag(self, tag, attrs):
        cls = self._open(tag, attrs)
        if tag in ("script", "style"):
            self._skip += 1
            self._script = dict(attrs).get("type") if tag == "script" else None
            self.jsonld.append("") if self._script == "application/ld+json" else None
        if tag not in VOID:
            self.stack.append((tag, cls))

    def handle_startendtag(self, tag, attrs):
        self._open(tag, attrs)

    def handle_endtag(self, tag):
        if tag in ("script", "style"):
            self._skip = max(0, self._skip - 1)
            self._script = None
        if tag in VOID:
            return
        if self.stack and self.stack[-1][0] == tag:
            self.stack.pop()
        else:
            self.errors.append(f"Etiqueta de cierre </{tag}> sin su apertura en la línea {self.getpos()[0]}")

    def handle_data(self, data):
        if self._script == "application/ld+json" and self.jsonld:
            self.jsonld[-1] += data
        elif not self._skip:
            self.texts.append(data)


def check(html, tipo="pagina"):
    errors, warnings = [], []
    raw_comments = re.findall(r"<!--(.*?)-->", html, re.S)
    body = re.sub(r"<!--.*?-->", "", html, flags=re.S)

    ph = sorted(set(re.findall(r"\{\{[^}]+\}\}", body)))
    if ph:
        errors.append(f"Quedan {len(ph)} placeholders sin sustituir, p. ej. {ph[:4]}")
    stray = [c.strip()[:70] for c in raw_comments if not any(k in c for k in ALLOWED_COMMENTS)]
    if stray:
        warnings.append(f"{len(stray)} comentarios sin borrar (instrucciones o estructura), p. ej. «{stray[0]}»")

    p = P()
    p.feed(body)
    p.close()
    errors += p.errors
    if p.stack:
        errors.append("Etiquetas sin cerrar: " + ", ".join(t for t, _ in p.stack[-5:]))
    warnings += list(dict.fromkeys(p.warnings))
    if p.h1 != 1:
        errors.append(f"Debe haber exactamente un <h1> (hay {p.h1})")
    if tipo == "utilidad" and "como-funciona" not in p.ids:
        errors.append('Falta el ancla id="como-funciona"')
    if p.root_cls is None:
        errors.append("Falta el contenedor <div class=\"ce-root ce-root--compact\">")
    elif tipo == "utilidad":
        for need in ("ce-root--compact", "ce-root--utility"):
            if need not in p.root_cls:
                errors.append(f"El contenedor .ce-root de una utilidad debe llevar {need}")
    if p.legacy:
        warnings.append("Clases de sistemas anteriores (no mezclar): " + ", ".join(sorted(set(p.legacy))[:4]))
    if p.inline_style:
        warnings.append(f"Estilos inline de color/tamaño de texto (usar clases): {p.inline_style[0]}")
    if "!important" in body:
        warnings.append("Hay !important: subir la especificidad con .ce-root.ce-root en su lugar")
    off = sorted({h.lower().lstrip("#") if len(h) == 7 else "".join(ch * 2 for ch in h.lower().lstrip("#"))
                  for h in re.findall(r"#[0-9a-fA-F]{6}\b|#[0-9a-fA-F]{3}\b", body)} - PALETTE)
    if off:
        warnings.append("Colores fuera de la paleta: " + ", ".join("#" + o for o in off[:6]))
    if p.forms and p.personal and not p.consent:
        warnings.append("Formulario con datos personales sin casilla de consentimiento (name=\"consentimiento\")")
    odd = [h for h in p.hrefs if h and not h.startswith(("http://", "https://", "/", "#", "mailto:", "tel:"))]
    if odd:
        warnings.append(f"Enlaces sin esquema ni barra inicial (se romperían): {odd[0][:50]}")
    bad = [h for h in p.hrefs if h in (None, "", "#")]
    if bad:
        errors.append(f"{len(bad)} enlaces con href vacío o «#»")
    hero_found = False
    for im in p.imgs:
        if not (im.get("alt") or "").strip():
            errors.append(f"Imagen sin alt: {(im.get('src') or '')[-50:]}")
        src = im.get("src") or ""
        if src.startswith("http") and not src.lower().split("?")[0].endswith(".webp"):
            warnings.append(f"Imagen no WebP: {src[-50:]}")
        if src.startswith("http") and not (im.get("width") and im.get("height")) and not im["_logo"]:
            warnings.append(f"Imagen sin width/height (provoca saltos de maquetación): {src[-50:]}")
        if im["_logo"]:
            continue
        if im["_hero"]:
            hero_found = True
            if im.get("fetchpriority") != "high":
                warnings.append('La imagen de cabecera debería llevar fetchpriority="high"')
        elif im.get("loading") != "lazy":
            warnings.append(f'Imagen sin loading="lazy": {src[-50:]}')
    if not hero_found and tipo == "utilidad":
        warnings.append("No se encuentra la imagen de cabecera dentro de .ce-hero-visual")

    navy = [i for i, c in enumerate(p.sections) if "ce-section--navy" in c]
    if len(navy) > 1 or (tipo == "utilidad" and len(navy) != 1):
        errors.append(f"Debe haber una sola sección navy de cierre (hay {len(navy)})")
    elif navy and navy[0] != len(p.sections) - 1:
        errors.append("La sección navy debe ser la última")

    def bg(c):
        return ("navy" if "ce-section--navy" in c else "canvas" if "ce-section--canvas" in c
                else "soft" if "ce-section--soft" in c else "blanco")
    seq = [bg(c) for c in p.sections]
    for a, b in zip(seq, seq[1:]):
        if a == b and a != "navy":
            warnings.append(f"Dos secciones seguidas con fondo {a}: revisar la alternancia")
            break
    soft = [i for i, s in enumerate(seq) if s == "soft"]
    if len(soft) > 1:
        errors.append(f"Solo puede haber una sección ce-section--soft (hay {len(soft)})")
    if soft and not (p.root_cls and "ce-root--utility" in p.root_cls):
        warnings.append("ce-section--soft solo existe dentro de .ce-root--utility (si no, se ve blanca)")
    for i in soft:
        if any(0 <= j < len(seq) and seq[j] == "canvas" for j in (i - 1, i + 1)):
            warnings.append("ce-section--soft junto a una sección canvas: separar con una sección blanca")
            break

    text = " ".join(p.texts)
    if '"' in text:
        warnings.append("Hay comillas rectas (\") en el texto visible: usar «…»")

    if tipo == "utilidad" and not p.jsonld:
        errors.append("Falta el bloque JSON-LD")
    if p.has_faq and not any("FAQPage" in j for j in p.jsonld):
        warnings.append("Hay FAQ pero falta el JSON-LD FAQPage")
    for raw in p.jsonld:
        try:
            d = json.loads(raw)
            if not d.get("description") or not d.get("url"):
                errors.append("JSON-LD sin description o url")
        except Exception as e:
            errors.append(f"JSON-LD inválido: {e}")
    return errors, warnings


def render(html, outdir):
    from playwright.sync_api import sync_playwright
    here = Path(__file__).resolve().parent
    css = next((c for c in (here.parent / "assets" / "potencia-ce.css", here / "potencia-ce.css") if c.exists()), None)
    if css is None:
        raise FileNotFoundError("no se encuentra potencia-ce.css (assets/ o junto al script)")
    svg = "<svg xmlns='http://www.w3.org/2000/svg' width='1200' height='800'><rect width='100%' height='100%' fill='#c9cbe6'/></svg>"
    uri = "data:image/svg+xml;base64," + base64.b64encode(svg.encode()).decode()
    page = re.sub(r'src="https?://[^"]+"', f'src="{uri}"', html)
    doc = (f'<!doctype html><html lang="es"><head><meta charset="utf-8">'
           f'<meta name="viewport" content="width=device-width,initial-scale=1">'
           f'<link rel="stylesheet" href="file://{css}"></head><body style="margin:0">{page}</body></html>')
    out = Path(outdir)
    out.mkdir(parents=True, exist_ok=True)
    (out / "render.html").write_text(doc, encoding="utf-8")
    msgs = []
    with sync_playwright() as pw:
        b = pw.chromium.launch()
        for w in (1366, 1024, 390):
            pg = b.new_page(viewport={"width": w, "height": 900})
            pg.goto(f"file://{out / 'render.html'}")
            pg.wait_for_timeout(300)
            pg.add_style_tag(content=".ce-animate{opacity:1!important;transform:none!important;animation:none!important}")
            if pg.evaluate("document.documentElement.scrollWidth>window.innerWidth"):
                msgs.append(f"Desborde horizontal a {w}px")
            pg.screenshot(path=str(out / f"landing_{w}.png"), full_page=True)
        b.close()
    return msgs


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("archivo")
    ap.add_argument("--tipo", choices=["pagina", "utilidad"], default="pagina")
    ap.add_argument("--render", metavar="DIR")
    a = ap.parse_args()
    html = Path(a.archivo).read_text(encoding="utf-8")
    errors, warnings = check(html, a.tipo)
    if a.render:
        try:
            errors += render(html, a.render)
            print(f"Capturas en {a.render} (landing_1366.png, landing_1024.png, landing_390.png)")
        except Exception as e:
            warnings.append(f"No se pudo renderizar: {e}")
    for e in errors:
        print("ERROR  ", e)
    for w in warnings:
        print("AVISO  ", w)
    print(f"\n{len(errors)} errores · {len(warnings)} avisos")
    sys.exit(1 if errors else 0)


if __name__ == "__main__":
    main()
