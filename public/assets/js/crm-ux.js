/* Warung Bakso Gangsar CRM — UX layer.
   Progressive enhancement only: every page works fully without this file.
   Entrance states are set here (never in CSS), so no-JS / no-GSAP still shows content. */
(function () {
  'use strict';
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var hasGsap = typeof window.gsap !== 'undefined';
  if (hasGsap && window.ScrollTrigger) window.gsap.registerPlugin(window.ScrollTrigger);
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* ---------- Mobile nav / admin drawer + scrim ---------- */
  var scrim = document.createElement('div');
  scrim.className = 'scrim'; scrim.setAttribute('aria-hidden', 'true');
  document.body.appendChild(scrim);
  function wireToggle(btnSel, panel) {
    var btn = $(btnSel);
    if (!btn || !panel) return;
    function close() { panel.classList.remove('open'); btn.setAttribute('aria-expanded', 'false'); scrim.classList.remove('show'); }
    btn.addEventListener('click', function () {
      var open = panel.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      scrim.classList.toggle('show', open && panel.classList.contains('admin-sidebar'));
    });
    scrim.addEventListener('click', close);
    $$('a', panel).forEach(function (a) { a.addEventListener('click', close); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
  }
  wireToggle('[data-nav-toggle]', $('#customerNav'));
  wireToggle('[data-sidebar-toggle]', $('#adminSidebar'));

  /* ---------- Sticky header shadow + back to top ---------- */
  var header = $('.customer-header');
  var backTop = document.createElement('button');
  backTop.className = 'back-top no-print'; backTop.type = 'button';
  backTop.setAttribute('aria-label', 'Kembali ke atas'); backTop.textContent = '↑';
  document.body.appendChild(backTop);
  backTop.addEventListener('click', function () {
    window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
  });
  window.addEventListener('scroll', function () {
    if (header) header.classList.toggle('scrolled', window.scrollY > 8);
    backTop.classList.toggle('show', window.scrollY > 700);
  }, { passive: true });

  /* ---------- Smooth anchors (native scroll-behavior does the work) ---------- */
  $$('a[href*="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var hash = a.hash;
      if (!hash || hash === '#') return;
      var target = document.getElementById(decodeURIComponent(hash.slice(1)));
      var samePage = a.pathname === window.location.pathname || a.pathname === '';
      if (!target || !samePage) return;
      e.preventDefault();
      target.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
      history.replaceState(null, '', hash);
      target.setAttribute('tabindex', '-1');
      target.focus({ preventScroll: true });
    });
  });

  /* ---------- Active nav via IntersectionObserver ---------- */
  var navLinks = $$('[data-nav]');
  function setActive(id) {
    navLinks.forEach(function (a) {
      var on = a.getAttribute('data-nav') === id;
      a.classList.toggle('active', on);
      if (on) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current');
    });
  }
  var sections = [];
  navLinks.forEach(function (a) {
    var el = document.getElementById(a.getAttribute('data-nav'));
    if (el && sections.indexOf(el) === -1) sections.push(el);
  });
  if ('IntersectionObserver' in window && sections.length) {
    var spy = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) setActive(en.target.id); });
    }, { rootMargin: '-25% 0px -65% 0px' });
    sections.forEach(function (s) { spy.observe(s); });
  } else if (location.hash) setActive(location.hash.slice(1));

  /* ---------- Flash alerts -> dismissible toast-style ---------- */
  $$('.alert').forEach(function (alert) {
    var close = document.createElement('button');
    close.className = 'alert-close'; close.type = 'button';
    close.setAttribute('aria-label', 'Tutup pesan'); close.textContent = '×';
    close.addEventListener('click', function () { alert.remove(); });
    alert.appendChild(close);
    if (!reduced && hasGsap) window.gsap.from(alert, { y: -14, opacity: 0, duration: .45, ease: 'power3.out' });
  });

  /* ---------- Button ripple (subtle) ---------- */
  if (!reduced) {
    document.addEventListener('pointerdown', function (e) {
      var btn = e.target.closest ? e.target.closest('.btn') : null;
      if (!btn) return;
      var r = btn.getBoundingClientRect(), size = Math.max(r.width, r.height);
      var ink = document.createElement('span');
      ink.className = 'ripple';
      ink.style.width = ink.style.height = size + 'px';
      ink.style.left = (e.clientX - r.left - size / 2) + 'px';
      ink.style.top = (e.clientY - r.top - size / 2) + 'px';
      btn.appendChild(ink);
      setTimeout(function () { ink.remove(); }, 600);
    });
  }

  /* ---------- Password show/hide ---------- */
  $$('input[type="password"]').forEach(function (input) {
    var wrap = document.createElement('span'); wrap.className = 'pw-wrap';
    input.parentNode.insertBefore(wrap, input); wrap.appendChild(input);
    var btn = document.createElement('button');
    btn.type = 'button'; btn.className = 'pw-toggle'; btn.textContent = 'Lihat';
    btn.setAttribute('aria-label', 'Tampilkan kata sandi');
    btn.addEventListener('click', function () {
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.textContent = show ? 'Sembunyi' : 'Lihat';
      btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
      input.focus();
    });
    wrap.appendChild(btn);
  });

  /* ---------- Generic list: search + filter chips + show-more ----------
     items: elements; opts: {limit, searchLabel, filters:[{value,label}], filterOf(item)}
     Hiding uses [hidden]; print CSS reveals everything again. */
  function enhanceList(container, items, opts) {
    if (!items.length) return;
    opts = opts || {};
    var limit = opts.limit || 8, shown = limit, query = '', filter = '';
    var toolbar = document.createElement('div');
    toolbar.className = 'list-toolbar no-print';
    if (opts.searchLabel) {
      var label = document.createElement('label');
      label.className = 'list-search';
      var sr = document.createElement('span'); sr.className = 'sr-only'; sr.textContent = opts.searchLabel;
      var input = document.createElement('input');
      input.type = 'search'; input.placeholder = opts.searchLabel; input.setAttribute('aria-label', opts.searchLabel);
      input.addEventListener('input', function () { query = input.value.trim().toLowerCase(); shown = limit; render(); });
      label.appendChild(sr); label.appendChild(input); toolbar.appendChild(label);
    }
    if (opts.filters && opts.filters.length > 1) {
      var chips = document.createElement('div');
      chips.className = 'chips'; chips.setAttribute('role', 'group');
      chips.setAttribute('aria-label', opts.filterLabel || 'Filter');
      opts.filters.forEach(function (f, i) {
        var chip = document.createElement('button');
        chip.type = 'button'; chip.className = 'chip'; chip.textContent = f.label;
        chip.setAttribute('aria-pressed', i === 0 ? 'true' : 'false');
        chip.addEventListener('click', function () {
          filter = f.value; shown = limit;
          $$('.chip', chips).forEach(function (c) { c.setAttribute('aria-pressed', c === chip ? 'true' : 'false'); });
          render();
        });
        chips.appendChild(chip);
      });
      toolbar.appendChild(chips);
    }
    var count = document.createElement('span');
    count.className = 'list-count'; count.setAttribute('aria-live', 'polite');
    toolbar.appendChild(count);
    container.parentNode.insertBefore(toolbar, container);

    var moreWrap = document.createElement('div');
    moreWrap.className = 'show-more-wrap no-print';
    var moreBtn = document.createElement('button');
    moreBtn.type = 'button'; moreBtn.className = 'btn ghost';
    moreBtn.addEventListener('click', function () {
      shown += limit; render();
      if (!reduced && hasGsap) {
        var fresh = items.filter(function (it) { return !it.hidden; }).slice(-limit);
        window.gsap.from(fresh, { y: 16, opacity: 0, duration: .4, stagger: .05, ease: 'power2.out', clearProps: 'all' });
      }
    });
    var lessBtn = document.createElement('button');
    lessBtn.type = 'button'; lessBtn.className = 'btn soft'; lessBtn.textContent = 'Tampilkan lebih sedikit';
    lessBtn.addEventListener('click', function () {
      shown = limit; render();
      container.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
    });
    moreWrap.appendChild(moreBtn); moreWrap.appendChild(lessBtn);
    container.parentNode.insertBefore(moreWrap, container.nextSibling);

    var empty = document.createElement('p');
    empty.className = 'no-result'; empty.textContent = 'Tidak ada data yang cocok. Coba kata kunci atau filter lain.';
    empty.hidden = true;
    container.parentNode.insertBefore(empty, moreWrap);

    function matches(item) {
      if (filter && opts.filterOf && opts.filterOf(item) !== filter) return false;
      if (query && item.textContent.toLowerCase().indexOf(query) === -1) return false;
      return true;
    }
    function render() {
      var visible = items.filter(matches);
      items.forEach(function (it) { it.hidden = true; });
      visible.slice(0, shown).forEach(function (it) { it.hidden = false; });
      count.textContent = 'Menampilkan ' + Math.min(shown, visible.length) + ' dari ' + visible.length;
      empty.hidden = visible.length > 0;
      moreBtn.hidden = visible.length <= shown;
      moreBtn.textContent = 'Tampilkan lebih banyak (' + (visible.length - shown) + ' lagi)';
      lessBtn.hidden = !(shown > limit && visible.length > limit);
      moreWrap.hidden = moreBtn.hidden && lessBtn.hidden;
    }
    render();
  }

  /* Menu cards: kategori chips (server search form stays as-is) */
  var menuGrid = $('[data-menu-grid]');
  if (menuGrid) {
    var cards = $$('.menu-card', menuGrid);
    var cats = [];
    cards.forEach(function (c) { var k = c.getAttribute('data-kategori'); if (k && cats.indexOf(k) === -1) cats.push(k); });
    enhanceList(menuGrid, cards, {
      limit: 8, filterLabel: 'Filter kategori menu',
      filters: [{ value: '', label: 'Semua' }].concat(cats.map(function (k) { return { value: k, label: k }; })),
      filterOf: function (c) { return c.getAttribute('data-kategori') || ''; }
    });
  }
  /* Promo cards */
  var promoGrid = $('[data-promo-grid]');
  if (promoGrid) enhanceList(promoGrid, $$('.promo-card', promoGrid), { limit: 4 });
  /* Voucher cards: status filter */
  var voucherList = $('[data-voucher-list]');
  if (voucherList) {
    var vouchers = $$('.voucher-card', voucherList);
    var statuses = [];
    vouchers.forEach(function (v) { var s = v.getAttribute('data-status'); if (s && statuses.indexOf(s) === -1) statuses.push(s); });
    enhanceList(voucherList, vouchers, {
      limit: 3, filterLabel: 'Filter status voucher',
      filters: [{ value: '', label: 'Semua status' }].concat(statuses.map(function (s) {
        return { value: s, label: s.replace(/_/g, ' ').replace(/\b\w/g, function (c) { return c.toUpperCase(); }) };
      })),
      filterOf: function (v) { return v.getAttribute('data-status') || ''; }
    });
  }
  /* Kritik cards */
  var kritikList = $('[data-kritik-list]');
  if (kritikList) enhanceList(kritikList, $$(':scope > article', kritikList), { limit: 4, searchLabel: 'Cari kritik & saran…' });
  /* Every data table: search + show-more (skip tiny tables) */
  $$('.table-wrap').forEach(function (wrap) {
    var rows = $$('tbody tr', wrap).filter(function (r) { return !r.querySelector('.empty'); });
    if (rows.length <= 8) return;
    var heading = wrap.closest('section, .card');
    var title = heading ? ($('h1,h2,h3', heading) || {}).textContent : '';
    enhanceList(wrap, rows, { limit: 8, searchLabel: 'Cari di tabel' + (title ? ' ' + title.trim() : '') + '…' });
  });

  /* ---------- Animated counters (stats & point) ---------- */
  function animateCount(el) {
    var raw = el.textContent.trim();
    var m = raw.match(/^([\d.]+)(.*)$/);
    if (!m) return;
    var target = parseInt(m[1].replace(/\./g, ''), 10);
    if (isNaN(target) || target === 0) return;
    var suffix = m[2] || '';
    if (reduced || !hasGsap) return; /* final value already in DOM */
    var obj = { v: 0 };
    window.gsap.to(obj, {
      v: target, duration: 1.1, ease: 'power2.out',
      scrollTrigger: window.ScrollTrigger ? { trigger: el, start: 'top 92%', once: true } : undefined,
      onUpdate: function () { el.textContent = Math.round(obj.v).toLocaleString('id-ID') + suffix; },
      onComplete: function () { el.textContent = raw; }
    });
  }
  $$('.stat, .home-stats strong, .point-number').forEach(function (el) {
    if (el.classList.contains('point-number')) {
      var node = el.firstChild;
      if (node && node.nodeType === 3) {
        var span = document.createElement('span'); span.className = 'count-num';
        span.textContent = node.textContent.trim();
        el.replaceChild(span, node);
        animateCount(span);
      }
    } else animateCount(el);
  });

  /* ---------- Entrance reveal: GSAP + ScrollTrigger, IO fallback ---------- */
  var revealTargets = $$('.home-top > *, .section-head, .menu-card, .promo-card, .stat-card, .point-panel, .daily-panel, .auth-card, .page-title');
  if (!reduced && revealTargets.length) {
    if (hasGsap && window.ScrollTrigger) {
      window.gsap.utils.toArray(revealTargets).forEach(function (el) {
        window.gsap.from(el, {
          y: 24, opacity: 0, duration: .65, ease: 'power3.out', clearProps: 'transform,opacity',
          scrollTrigger: { trigger: el, start: 'top 94%', once: true }
        });
      });
      /* gentle parallax on the discount panel glow only — no scroll hijack */
      var panel = $('.discount-panel');
      if (panel) window.gsap.to(panel, {
        backgroundPosition: '50% 30%', ease: 'none',
        scrollTrigger: { trigger: panel, start: 'top bottom', end: 'bottom top', scrub: .6 }
      });
    } else if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en, i) {
          if (en.isIntersecting) {
            en.target.style.transitionDelay = (i % 4) * 70 + 'ms';
            en.target.classList.add('revealed'); io.unobserve(en.target);
          }
        });
      }, { rootMargin: '0px 0px -6% 0px' });
      revealTargets.forEach(function (el) { el.classList.add('reveal-init'); io.observe(el); });
      /* safety: never leave content hidden */
      setTimeout(function () { revealTargets.forEach(function (el) { el.classList.add('revealed'); }); }, 4000);
    }
  }
})();
