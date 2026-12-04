<?php
/**
 * Template Name: Página de descargas y recursos
 * Página específica para la sección de descargas
 * Archivo: /wp-content/themes/astra-child/page-recursos.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="pg-root">
<style>
@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Inter:wght@100..900&display=swap');

:root {
  --cream:        #efeae4;
  --green-dark:   #295135;
  --brown-warm:   #b0845b;
  --brown-medium: #a47242;
  --white:        #ffffff;
}

.pg-root, .pg-root * { box-sizing: border-box; }
.pg-root {
  background: #f0f1fd;
  -webkit-font-smoothing: antialiased;
}
::selection { background: var(--green-dark); color: var(--cream); }

.pg-root h1, .pg-root h2, .pg-root h3,
.pg-root h4, .pg-root h5, .pg-root h6 {
  font-family: 'Cormorant Garamond', serif;
  font-weight: 600;
  color: var(--green-dark);
  margin: 0 0 14px;
}
.pg-root p {
  font-family: 'Inter', sans-serif;
  font-weight: 400;
  color: rgba(41,81,53,0.85);
  line-height: 1.65;
  margin: 0 0 16px;
}

.pg-label {
  font-family: 'Inter', sans-serif;
  font-weight: 700;
  font-size: 10px;
  letter-spacing: 0.3em;
  text-transform: uppercase;
  color: var(--brown-warm);
  display: block;
  margin-bottom: 14px;
}

.pg-btn {
  display: inline-block;
  padding: 18px 36px;
  background: var(--green-dark);
  color: var(--cream);
  font-family: 'Inter', sans-serif;
  font-weight: 700;
  font-size: 11px;
  text-transform: uppercase;
  letter-spacing: 0.15em;
  border: none;
  cursor: pointer;
  text-decoration: none;
  transition: background 0.3s ease, transform 0.3s ease;
}
.pg-btn:hover {
  background: rgba(41,81,53,0.9);
  transform: translateY(-2px);
}

/* ── Resumen por formato ─────────────────────────────── */
.rec-overview {
  padding: 100px 32px 64px;
  background: transparent;
}
.rec-overview-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 20px;
  max-width: 1280px;
  margin: 0 auto;
}
.rec-overview-card {
  display: block;
  text-decoration: none;
  padding: 28px 32px;
  background: var(--white);
  border: 1px solid rgba(0,0,0,0.07);
  transition: all 0.45s cubic-bezier(0.165, 0.84, 0.44, 1);
}
.rec-overview-card:hover {
  border-color: rgba(0,0,0,0.16);
  transform: translateY(-4px);
  box-shadow: 0 12px 32px rgba(41,81,53,0.06);
}
.rec-overview-card h2 {
  font-size: 1.5rem;
  margin: 12px 0 8px;
}
.rec-overview-card p {
  font-size: 0.9375rem;
  color: rgba(41,81,53,0.65);
  margin-bottom: 12px;
}
.rec-overview-card strong {
  font-family: 'Inter', sans-serif;
  font-weight: 700;
  font-size: 10px;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: var(--brown-warm);
}

/* ── Badge de formato ────────────────────────────────── */
.rec-badge {
  display: inline-block;
  font-family: 'Inter', sans-serif;
  font-weight: 700;
  font-size: 9px;
  letter-spacing: 0.15em;
  text-transform: uppercase;
  color: var(--white);
  padding: 4px 10px;
  line-height: 1;
}

/* ── Sección de recursos ─────────────────────────────── */
.rec-section {
  padding: 72px 32px;
  background: transparent;
  border-top: 1px solid rgba(0,0,0,0.09);
}
.rec-section-head {
  max-width: 1280px;
  margin: 0 auto 48px;
  padding-bottom: 24px;
  border-bottom: 1px solid rgba(0,0,0,0.07);
}
.rec-section-head h2 {
  font-size: clamp(1.5rem, 3vw, 2.25rem);
  margin-bottom: 0;
}

/* ── Grid de tarjetas ────────────────────────────────── */
.rec-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 24px;
  max-width: 1280px;
  margin: 0 auto;
}
.rec-card {
  background: var(--white);
  border: 1px solid rgba(0,0,0,0.07);
  padding: 0;
  box-shadow: 0 1px 4px rgba(0,0,0,0.04);
  transition: all 0.45s cubic-bezier(0.165, 0.84, 0.44, 1);
  display: flex;
  flex-direction: column;
}
.rec-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 18px 44px rgba(41,81,53,0.08);
  border-color: rgba(0,0,0,0.14);
}

/* Thumbnail del recurso */
.rec-thumb {
  height: 100px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: 'Inter', sans-serif;
  font-weight: 700;
  font-size: 10px;
  letter-spacing: 0.25em;
  text-transform: uppercase;
  color: rgba(255,255,255,0.7);
  position: relative;
  overflow: hidden;
}
.rec-thumb--pdf    { background: #aa4d3c; }
.rec-thumb--notion { background: #31506e; }
.rec-thumb--canva  { background: #556d39; }
.rec-thumb--pack   { background: #9b6a18; }

.rec-thumb::before {
  content: '';
  position: absolute;
  right: -20px;
  bottom: -20px;
  width: 80px;
  height: 80px;
  border: 1px solid rgba(255,255,255,0.12);
}
.rec-thumb::after {
  content: '';
  position: absolute;
  right: -8px;
  bottom: -8px;
  width: 54px;
  height: 54px;
  border: 1px solid rgba(255,255,255,0.08);
}

.rec-card-body {
  padding: 24px 28px 28px;
  display: flex;
  flex-direction: column;
  flex: 1;
}
.rec-card-meta {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 14px;
  flex-wrap: wrap;
}
.rec-category {
  font-family: 'Inter', sans-serif;
  font-weight: 500;
  font-size: 10px;
  letter-spacing: 0.15em;
  text-transform: uppercase;
  color: rgba(41,81,53,0.5);
}
.rec-card h3 {
  font-size: 1.5rem;
  line-height: 1.3;
  margin-bottom: 10px;
}
.rec-card p {
  font-weight: 300;
  font-size: 0.9375rem;
  color: rgba(41,81,53,0.65);
  line-height: 1.6;
  margin-bottom: 16px;
  flex: 1;
}
.rec-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
  margin-bottom: 20px;
}
.rec-tag {
  font-family: 'Inter', sans-serif;
  font-size: 10px;
  font-weight: 500;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: rgba(41,81,53,0.5);
  padding: 4px 8px;
  border: 1px solid rgba(176,132,91,0.2);
}
.rec-card-link {
  display: inline-block;
  font-family: 'Inter', sans-serif;
  font-weight: 700;
  font-size: 10px;
  letter-spacing: 0.15em;
  text-transform: uppercase;
  color: var(--green-dark);
  text-decoration: none;
  padding-bottom: 2px;
  border-bottom: 1px solid var(--brown-warm);
  transition: color 0.25s ease, border-color 0.25s ease;
  align-self: flex-start;
}
.rec-card-link:hover {
  color: var(--brown-medium);
  border-color: var(--brown-medium);
}

/* ── Packs — layout especial ─────────────────────────── */
.rec-packs-layout {
  display: grid;
  grid-template-columns: 1fr;
  gap: 24px;
  max-width: 1280px;
  margin: 0 auto;
}
.rec-pack-main {
  background: var(--white);
  border: 1px solid rgba(0,0,0,0.07);
  border-top: 4px solid var(--green-dark);
  display: flex;
  flex-direction: column;
  box-shadow: 0 1px 4px rgba(0,0,0,0.04);
}
.rec-pack-content {
  padding: 32px 36px 36px;
}
.rec-pack-content h3 {
  font-size: clamp(1.375rem, 2.5vw, 1.875rem);
  color: var(--green-dark);
  margin-bottom: 14px;
}
.rec-pack-content p {
  color: rgba(41,81,53,0.65);
  font-weight: 300;
  font-size: 1rem;
  margin-bottom: 20px;
}
.rec-pack-content .rec-tags .rec-tag {
  color: rgba(41,81,53,0.5);
  border-color: rgba(176,132,91,0.2);
}
.rec-pack-link {
  display: inline-block;
  font-family: 'Inter', sans-serif;
  font-weight: 700;
  font-size: 10px;
  letter-spacing: 0.15em;
  text-transform: uppercase;
  text-decoration: none;
  margin-top: 8px;
  transition: all 0.25s ease;
}
.rec-pack-content .rec-pack-link {
  color: var(--green-dark);
  border-bottom: 1px solid var(--brown-warm);
  padding-bottom: 2px;
}
.rec-pack-content .rec-pack-link:hover {
  color: var(--brown-medium);
  border-color: var(--brown-medium);
}

.rec-pack-mini {
  background: var(--white);
  border: 1px solid rgba(0,0,0,0.07);
  border-top: 4px solid var(--green-dark);
  box-shadow: 0 1px 4px rgba(0,0,0,0.04);
  transition: all 0.45s cubic-bezier(0.165, 0.84, 0.44, 1);
}
.rec-pack-mini:hover {
  border-color: rgba(0,0,0,0.16);
  box-shadow: 0 12px 32px rgba(41,81,53,0.06);
}
.rec-pack-mini h3 {
  font-size: 1.25rem;
  margin: 12px 0 10px;
}
.rec-pack-mini p {
  font-size: 0.9375rem;
  font-weight: 300;
  color: rgba(41,81,53,0.65);
  margin-bottom: 14px;
}
.rec-pack-mini .rec-pack-link {
  color: var(--green-dark);
  border-bottom: 1px solid var(--brown-warm);
  padding-bottom: 2px;
}
.rec-pack-mini .rec-pack-link:hover {
  color: var(--brown-medium);
  border-color: var(--brown-medium);
}

/* ── Hero ────────────────────────────────────────────── */
.rec-hero {
  padding: clamp(72px, 10vw, 120px) 32px clamp(56px, 7vw, 88px);
  text-align: center;
  background: transparent;
}
.rec-hero-label {
  display: inline-block;
  font-family: 'Inter', sans-serif;
  font-weight: 700;
  font-size: 10px;
  letter-spacing: 0.35em;
  text-transform: uppercase;
  color: var(--brown-warm);
  margin-bottom: 20px;
}
.rec-hero h1 {
  font-family: 'Cormorant Garamond', serif;
  font-size: clamp(2.5rem, 6vw, 5rem);
  font-weight: 700;
  color: var(--green-dark);
  line-height: 1.08;
  letter-spacing: -0.02em;
  margin: 0 auto;
  max-width: 780px;
}

/* ── CTA final — estilo navy/indigo ──────────────────── */
.rec-cta {
  padding: clamp(56px, 8vw, 100px) 32px;
  background: #071A3A;
  border-top: none;
}
.rec-cta-box {
  max-width: 640px;
  margin: 0 auto;
  text-align: center;
}
.rec-cta-box h2 {
  font-family: 'Inter', sans-serif;
  font-size: clamp(1.5rem, 3vw, 2.25rem);
  font-weight: 700;
  letter-spacing: -0.02em;
  color: #ffffff;
  margin-bottom: 28px;
  line-height: 1.2;
}
.rec-cta-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  min-height: 52px;
  padding: 14px 32px;
  border-radius: 12px;
  background: #2F3FE7;
  color: #ffffff;
  font-family: 'Inter', sans-serif;
  font-size: 15px;
  font-weight: 700;
  text-decoration: none;
  border: none;
  cursor: pointer;
  transition: background 200ms ease, transform 200ms ease;
}
.rec-cta-btn:hover {
  background: #2432c4;
  transform: translateY(-1px);
}

/* ── Estado en construcción ──────────────────────────── */
.rec-construccion {
  max-width: 820px;
  margin: 0 auto;
  padding: 72px 24px;
  text-align: center;
}
.rec-construccion-label {
  display: inline-block;
  margin: 0 0 18px;
  padding: 7px 15px;
  border-radius: 999px;
  background: #f4e2c8;
  color: #8a5a1a;
  font-family: 'Inter', sans-serif;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: .08em;
  text-transform: uppercase;
}
.rec-construccion h2 {
  margin: 0 0 14px;
  font-size: clamp(1.75rem, 4vw, 2.6rem);
  line-height: 1.15;
}
.rec-construccion p {
  max-width: 560px;
  margin: 0 auto 30px;
  color: #40505a;
  font-size: 1.05rem;
  line-height: 1.6;
}
.rec-construccion-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  justify-content: center;
}
.rec-construccion-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 52px;
  padding: 14px 28px;
  border: 1px solid #295135;
  border-radius: 12px;
  color: #295135;
  font-family: 'Inter', sans-serif;
  font-size: 15px;
  font-weight: 700;
  text-decoration: none;
  transition: background 200ms ease, color 200ms ease;
}
.rec-construccion-btn:hover {
  background: #295135;
  color: #ffffff;
}

/* ── Responsive ──────────────────────────────────────── */
@media (min-width: 600px) {
  .rec-overview-grid { grid-template-columns: repeat(2, 1fr); }
  .rec-grid          { grid-template-columns: repeat(2, 1fr); }
}
@media (min-width: 900px) {
  .rec-grid { grid-template-columns: repeat(3, 1fr); }
}
@media (min-width: 1024px) {
  .rec-overview-grid    { grid-template-columns: repeat(4, 1fr); }
  .rec-packs-layout     { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 600px) {
  .rec-hero    { padding: 72px 24px 48px; }
  .rec-overview { padding: 48px 24px; }
  .rec-section  { padding: 56px 24px; }
  .rec-cta      { padding: 56px 24px; }
}
</style>

<?php if ( potencia_recursos_publicado() ) : ?>

<!-- ══════════════════════════════════════════════════════
     Tipos de recursos
════════════════════════════════════════════════════════ -->
<section id="tipos-recursos" class="rec-section" data-section-format="tipos">
  <div class="rec-section-head">
    <p class="pg-label">Tipos de recursos</p>
    <h2>PDFs, Notion, Diseños y Packs de recursos</h2>
  </div>

  <!-- ══════════════════════════════════════════════════════
       TARJETAS DE TIPOS DE MATERIAL
  ════════════════════════════════════════════════════════ -->
  <section class="rec-overview" aria-label="Tipos de material">
    <div class="rec-overview-grid">

      <a class="rec-overview-card" href="#pdfs">
        <span class="rec-badge" style="background:#aa4d3c;">PDF</span>
        <h2>PDFs</h2>
        <p>Guías, protocolos y documentos listos para descargar.</p>
        <strong>3 recursos</strong>
      </a>

      <a class="rec-overview-card" href="#notion">
        <span class="rec-badge" style="background:#31506e;">Notion</span>
        <h2>Plantillas Notion</h2>
        <p>Sistemas para organizar tareas, seguimiento e incidencias.</p>
        <strong>3 recursos</strong>
      </a>

      <a class="rec-overview-card" href="#carteles">
        <span class="rec-badge" style="background:#556d39;">Canva</span>
        <h2>Carteles y diseños</h2>
        <p>Material visual editable para clínica, recepción y pacientes.</p>
        <strong>3 recursos</strong>
      </a>

      <a class="rec-overview-card" href="#packs">
        <span class="rec-badge" style="background:#9b6a18;">Pack</span>
        <h2>Packs</h2>
        <p>Colecciones de recursos agrupadas por objetivo.</p>
        <strong>2 recursos</strong>
      </a>

    </div>
  </section>
</section>

<!-- ══════════════════════════════════════════════════════
     PDFs
════════════════════════════════════════════════════════ -->
<section id="pdfs" class="rec-section" data-section-format="pdf">
  <div class="rec-section-head">
    <p class="pg-label">PDFs</p>
    <h2>Guías, protocolos y documentos</h2>
  </div>

  <div class="rec-grid" id="grid-pdfs">

    <article class="rec-card" data-resource-card>
      <div class="rec-thumb rec-thumb--pdf"><span>Guía PDF</span></div>
      <div class="rec-card-body">
        <div class="rec-card-meta">
          <span class="rec-badge" style="background:#aa4d3c;">PDF</span>
          <span class="rec-category">Visibilidad</span>
        </div>
        <h3>Guía para conseguir más reseñas</h3>
        <p>Pasos prácticos para pedir, responder y aprovechar reseñas en Google.</p>
        <div class="rec-tags">
          <span class="rec-tag">Clínicas</span>
          <span class="rec-tag">Google</span>
        </div>
        <a class="rec-card-link" href="#">Descargar PDF</a>
      </div>
    </article>

    <article class="rec-card" data-resource-card>
      <div class="rec-thumb rec-thumb--pdf"><span>Checklist</span></div>
      <div class="rec-card-body">
        <div class="rec-card-meta">
          <span class="rec-badge" style="background:#aa4d3c;">PDF</span>
          <span class="rec-category">Operativa</span>
        </div>
        <h3>Checklist de apertura diaria</h3>
        <p>Tareas esenciales para empezar el día con el centro preparado.</p>
        <div class="rec-tags">
          <span class="rec-tag">Recepción</span>
          <span class="rec-tag">Organización</span>
        </div>
        <a class="rec-card-link" href="#">Descargar PDF</a>
      </div>
    </article>

    <article class="rec-card" data-resource-card>
      <div class="rec-thumb rec-thumb--pdf"><span>Protocolo</span></div>
      <div class="rec-card-body">
        <div class="rec-card-meta">
          <span class="rec-badge" style="background:#aa4d3c;">PDF</span>
          <span class="rec-category">Pacientes</span>
        </div>
        <h3>Protocolo de recordatorio de citas</h3>
        <p>Mensajes y pasos para reducir ausencias y mejorar confirmaciones.</p>
        <div class="rec-tags">
          <span class="rec-tag">Agenda</span>
          <span class="rec-tag">Comunicación</span>
        </div>
        <a class="rec-card-link" href="#">Descargar PDF</a>
      </div>
    </article>

  </div>
</section>

<!-- ══════════════════════════════════════════════════════
     Notion
════════════════════════════════════════════════════════ -->
<section id="notion" class="rec-section" data-section-format="notion">
  <div class="rec-section-head">
    <p class="pg-label">Plantillas Notion</p>
    <h2>Sistemas para ordenar la gestión interna</h2>
  </div>

  <div class="rec-grid" id="grid-notion">

    <article class="rec-card" data-resource-card>
      <div class="rec-thumb rec-thumb--notion"><span>Tablero Notion</span></div>
      <div class="rec-card-body">
        <div class="rec-card-meta">
          <span class="rec-badge" style="background:#31506e;">Notion</span>
          <span class="rec-category">Gestión</span>
        </div>
        <h3>Panel semanal para clínica</h3>
        <p>Organiza tareas, incidencias y seguimiento del equipo en un solo tablero.</p>
        <div class="rec-tags">
          <span class="rec-tag">Equipo</span>
          <span class="rec-tag">Operativa</span>
        </div>
        <a class="rec-card-link" href="#">Ver plantilla</a>
      </div>
    </article>

    <article class="rec-card" data-resource-card>
      <div class="rec-thumb rec-thumb--notion"><span>CRM Notion</span></div>
      <div class="rec-card-body">
        <div class="rec-card-meta">
          <span class="rec-badge" style="background:#31506e;">Notion</span>
          <span class="rec-category">Seguimiento</span>
        </div>
        <h3>CRM básico de pacientes</h3>
        <p>Registro simple para seguimiento, recordatorios y observaciones clave.</p>
        <div class="rec-tags">
          <span class="rec-tag">Pacientes</span>
          <span class="rec-tag">Procesos</span>
        </div>
        <a class="rec-card-link" href="#">Ver plantilla</a>
      </div>
    </article>

    <article class="rec-card" data-resource-card>
      <div class="rec-thumb rec-thumb--notion"><span>Calendario</span></div>
      <div class="rec-card-body">
        <div class="rec-card-meta">
          <span class="rec-badge" style="background:#31506e;">Notion</span>
          <span class="rec-category">Marketing</span>
        </div>
        <h3>Calendario editorial para clínica</h3>
        <p>Planifica publicaciones, campañas y contenidos educativos del centro.</p>
        <div class="rec-tags">
          <span class="rec-tag">Redes</span>
          <span class="rec-tag">Visibilidad</span>
        </div>
        <a class="rec-card-link" href="#">Ver plantilla</a>
      </div>
    </article>

  </div>
</section>

<!-- ══════════════════════════════════════════════════════
     Carteles Canva
════════════════════════════════════════════════════════ -->
<section id="carteles" class="rec-section" data-section-format="canva">
  <div class="rec-section-head">
    <p class="pg-label">Carteles y diseños</p>
    <h2>Material visual para recepción y pacientes</h2>
  </div>

  <div class="rec-grid" id="grid-carteles">

    <article class="rec-card" data-resource-card>
      <div class="rec-thumb rec-thumb--canva"><span>Cartel Canva</span></div>
      <div class="rec-card-body">
        <div class="rec-card-meta">
          <span class="rec-badge" style="background:#556d39;">Canva</span>
          <span class="rec-category">Reseñas</span>
        </div>
        <h3>Cartel: Deja tu reseña</h3>
        <p>Diseño editable para imprimir o colocar junto al mostrador.</p>
        <div class="rec-tags">
          <span class="rec-tag">Recepción</span>
          <span class="rec-tag">Visibilidad</span>
        </div>
        <a class="rec-card-link" href="#">Usar diseño</a>
      </div>
    </article>

    <article class="rec-card" data-resource-card>
      <div class="rec-thumb rec-thumb--canva"><span>Cartel informativo</span></div>
      <div class="rec-card-body">
        <div class="rec-card-meta">
          <span class="rec-badge" style="background:#556d39;">Canva</span>
          <span class="rec-category">Pacientes</span>
        </div>
        <h3>Normas de sala de espera</h3>
        <p>Plantilla visual clara para comunicar normas básicas del centro.</p>
        <div class="rec-tags">
          <span class="rec-tag">Sala de espera</span>
          <span class="rec-tag">Información</span>
        </div>
        <a class="rec-card-link" href="#">Usar diseño</a>
      </div>
    </article>

    <article class="rec-card" data-resource-card>
      <div class="rec-thumb rec-thumb--canva"><span>Plantilla visual</span></div>
      <div class="rec-card-body">
        <div class="rec-card-meta">
          <span class="rec-badge" style="background:#556d39;">Canva</span>
          <span class="rec-category">Información</span>
        </div>
        <h3>Preparación antes de consulta</h3>
        <p>Plantilla editable para comunicar qué debe traer o revisar el paciente.</p>
        <div class="rec-tags">
          <span class="rec-tag">Consulta</span>
          <span class="rec-tag">Pacientes</span>
        </div>
        <a class="rec-card-link" href="#">Usar diseño</a>
      </div>
    </article>

  </div>
</section>

<!-- ══════════════════════════════════════════════════════
     Packs
════════════════════════════════════════════════════════ -->
<section id="packs" class="rec-section" data-section-format="pack">
  <div class="rec-section-head">
    <p class="pg-label">Packs</p>
    <h2>Colecciones agrupadas por objetivo</h2>
  </div>

  <div class="rec-packs-layout">

    <article class="rec-pack-main" data-resource-card>
      <div class="rec-pack-content">
        <span class="rec-badge" style="background:#9b6a18;">Pack</span>
        <h3>Kit de visibilidad para clínicas</h3>
        <p>Incluye guía de reseñas, carteles para recepción, checklist y plantillas para seguimiento.</p>
        <div class="rec-tags">
          <span class="rec-tag">Google Business</span>
          <span class="rec-tag">Recepción</span>
          <span class="rec-tag">Reseñas</span>
        </div>
        <a class="rec-pack-link" href="#">Ver pack</a>
      </div>
    </article>

    <article class="rec-pack-mini" data-resource-card>
      <div class="rec-pack-content">
        <span class="rec-badge" style="background:#9b6a18;">Pack</span>
        <h3>Pack de organización interna</h3>
        <p>Recursos para ordenar tareas, incidencias, protocolos y flujos diarios.</p>
        <div class="rec-tags">
          <span class="rec-tag">Procesos</span>
          <span class="rec-tag">Equipo</span>
          <span class="rec-tag">Operativa</span>
        </div>
        <a class="rec-pack-link" href="#">Ver pack</a>
      </div>
    </article>

  </div>
</section>

<?php else : ?>

<!-- ══════════════════════════════════════════════════════
     Estado en construcción (mientras POTENCIA_RECURSOS_PUBLICADO sea false)
════════════════════════════════════════════════════════ -->
<section class="rec-construccion" role="status">
  <span class="rec-construccion-label">En construcción</span>
  <h2>Estamos preparando la biblioteca de recursos</h2>
  <p>Muy pronto encontrarás aquí guías, plantillas y protocolos descargables para tu clínica. Mientras tanto, puedes descubrir qué necesitas realmente o hablar con nosotros.</p>
  <div class="rec-construccion-actions">
    <a class="rec-cta-btn" href="<?php echo esc_url( home_url( '/test-eficiencia/' ) ); ?>">Hacer el test de eficiencia</a>
    <a class="rec-construccion-btn" href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">Hablar con nosotros</a>
  </div>
</section>

<?php endif; ?>

<?php
/**
 * ZONA EDITABLE CON ELEMENTOR
 * ─────────────────────────────────────────────────────────
 * El contenido guardado en el editor de WordPress / Elementor
 * se inyecta aquí. Para editar esta zona abre la página en
 * Elementor como harías con cualquier página normal.
 * Las secciones de arriba (PDFs, Notion, Canva, Packs) siguen
 * gestionadas desde page-recursos.php y no aparecen en Elementor.
 */
if ( have_posts() ) :
    while ( have_posts() ) : the_post();
        the_content();
    endwhile;
endif;
?>

<!-- ══════════════════════════════════════════════════════
     CTA
════════════════════════════════════════════════════════ -->
<section class="rec-cta">
  <div class="rec-cta-box">
    <h2>Averigua qué necesitas realmente</h2>
    <a class="rec-cta-btn" href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">Solicitar diagnóstico</a>
  </div>
</section>

</div><!-- /.pg-root -->
<?php get_footer(); ?>
