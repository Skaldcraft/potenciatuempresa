document.addEventListener('DOMContentLoaded', function () {
  var searchInput = document.querySelector('[data-downloads-search]');
  var filterButtons = document.querySelectorAll('.downloads-chip[data-filter]');
  var cards = document.querySelectorAll('[data-resource-card]');
  var sections = document.querySelectorAll('[data-section-format]');
  var activeFilter = 'all';

  function normalize(text) {
    return (text || '').toLowerCase().trim();
  }

  function applyFilters() {
    var query = searchInput ? normalize(searchInput.value) : '';

    cards.forEach(function (card) {
      var cardFormat = card.getAttribute('data-format') || '';
      var text = normalize(card.getAttribute('data-search-text'));
      var matchesFilter = activeFilter === 'all' || cardFormat === activeFilter;
      var matchesSearch = query === '' || text.indexOf(query) !== -1;
      var isVisible = matchesFilter && matchesSearch;

      card.classList.toggle('downloads-is-hidden', !isVisible);
    });

    sections.forEach(function (section) {
      var visibleCards = section.querySelectorAll('[data-resource-card]:not(.downloads-is-hidden)');

      section.classList.toggle('downloads-is-hidden', visibleCards.length === 0 && activeFilter !== 'all');

      if (activeFilter === 'all' && query === '') {
        section.classList.remove('downloads-is-hidden');
      }
    });
  }

  filterButtons.forEach(function (button) {
    button.addEventListener('click', function () {
      activeFilter = button.getAttribute('data-filter') || 'all';

      filterButtons.forEach(function (btn) {
        btn.classList.remove('is-active');
      });

      button.classList.add('is-active');
      applyFilters();
    });
  });

  if (searchInput) {
    searchInput.addEventListener('input', applyFilters);
  }

  applyFilters();

  // Scroll-triggered reveal
  var revealTargets = document.querySelectorAll(
    '.downloads-hero, .downloads-overview, .downloads-section, .downloads-cta'
  );

  if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('pte-scroll-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.08, rootMargin: '0px 0px -40px 0px' }
    );

    revealTargets.forEach(function (el) {
      observer.observe(el);
    });
  } else {
    revealTargets.forEach(function (el) {
      el.classList.add('pte-scroll-visible');
    });
  }
});
