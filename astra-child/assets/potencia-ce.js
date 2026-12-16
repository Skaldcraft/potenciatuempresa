/* Potencia tu Empresa — calm scroll reveal (fade + rise). ~1 KB, no dependencies.
   Usage: add class "ce-reveal" to any element; add "ce-stagger" to a parent to reveal its children in sequence.
   Falls back to fully visible content if JS, IntersectionObserver or the user's motion settings say no. */
(function () {
  var d = document, root = d.documentElement;
  if (!('IntersectionObserver' in window)) return;
  if (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if (d.body && /elementor-editor-active|elementor-editor-preview/.test(d.body.className)) return;

  // Stagger: children of .ce-stagger (or of its Elementor .e-con-inner) become reveal items.
  d.querySelectorAll('.ce-stagger').forEach(function (parent) {
    var holder = parent.querySelector(':scope > .e-con-inner') || parent;
    Array.prototype.forEach.call(holder.children, function (child, i) {
      child.classList.add('ce-reveal');
      child.style.setProperty('--ce-delay', Math.min(i, 5) * 80 + 'ms');
    });
  });

  var items = d.querySelectorAll('.ce-reveal');
  if (!items.length) return;

  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
    });
  }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

  // Elements already in view at load are shown immediately (no flash); the rest wait for scroll.
  var vh = window.innerHeight || 800;
  items.forEach(function (el) {
    if (el.getBoundingClientRect().top < vh * 0.92) el.classList.add('is-visible'); else io.observe(el);
  });
  root.classList.add('ce-js');
})();

/* Boton «Copiar plantilla» de las paginas de skill (#ce-copy copia #ce-template).
   Bloque independiente del reveal: funciona tambien con reduced-motion.
   Las skills que aun llevan el script inline copian el mismo texto; al
   retirar el inline de cada pagina queda solo este handler. */
(function () {
  var btn = document.getElementById('ce-copy');
  var pre = document.getElementById('ce-template');
  if (!btn || !pre || btn.dataset.ceCopyBound) return;
  btn.dataset.ceCopyBound = '1';
  var label = btn.textContent.trim() || 'Copiar plantilla';
  btn.addEventListener('click', function () {
    var text = pre.innerText;
    function done() {
      btn.textContent = '¡Copiada!';
      setTimeout(function () { btn.textContent = label; }, 2000);
    }
    function fallback() {
      var ta = document.createElement('textarea');
      ta.value = text;
      ta.setAttribute('readonly', '');
      ta.style.position = 'fixed';
      ta.style.opacity = '0';
      document.body.appendChild(ta);
      ta.select();
      try { document.execCommand('copy'); done(); } catch (e) {}
      document.body.removeChild(ta);
    }
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(done).catch(fallback);
    } else {
      fallback();
    }
  });
})();
