/* The Chinese Coach – demo interactions (no dependencies).
   Each block is independent so it can be moved into a WordPress theme as-is. */
(function () {
  'use strict';

  /* Mobile menu */
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.getElementById('main-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!open));
      document.body.classList.toggle('nav-open', !open);
    });
    nav.addEventListener('click', function (e) {
      if (e.target.closest('a')) {
        toggle.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('nav-open');
      }
    });
  }

  /* Countdown: <div data-countdown="2026-12-01T00:00:00+07:00"> with [data-unit] children */
  document.querySelectorAll('[data-countdown]').forEach(function (box) {
    var end = new Date(box.getAttribute('data-countdown')).getTime();
    function tick() {
      var left = Math.max(0, end - Date.now());
      var parts = {
        d: Math.floor(left / 864e5),
        h: Math.floor(left / 36e5) % 24,
        m: Math.floor(left / 6e4) % 60,
        s: Math.floor(left / 1e3) % 60
      };
      Object.keys(parts).forEach(function (k) {
        var el = box.querySelector('[data-unit="' + k + '"]');
        if (el) el.textContent = String(parts[k]).padStart(2, '0');
      });
    }
    tick();
    setInterval(tick, 1000);
  });

  /* Tabs: [data-tabs] > [role=tab][aria-controls] ; panels by id */
  document.querySelectorAll('[data-tabs]').forEach(function (list) {
    var tabs = list.querySelectorAll('[role="tab"]');
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        tabs.forEach(function (t) {
          var on = t === tab;
          t.setAttribute('aria-selected', String(on));
          var panel = document.getElementById(t.getAttribute('aria-controls'));
          if (panel) panel.hidden = !on;
        });
      });
    });
  });

  /* Schedule filters: selects with [data-filter="campus|mode"] inside [data-schedule] */
  document.querySelectorAll('[data-schedule]').forEach(function (wrap) {
    var selects = wrap.querySelectorAll('select[data-filter]');
    function apply() {
      var want = {};
      selects.forEach(function (s) { want[s.getAttribute('data-filter')] = s.value; });
      wrap.querySelectorAll('[data-row]').forEach(function (row) {
        var ok = Object.keys(want).every(function (k) {
          return !want[k] || row.getAttribute('data-' + k) === want[k];
        });
        row.hidden = !ok;
      });
      wrap.querySelectorAll('[data-empty]').forEach(function (empty) {
        var panel = empty.closest('[role="tabpanel"]');
        var visible = panel.querySelectorAll('[data-row]:not([hidden])').length;
        empty.hidden = visible > 0;
      });
    }
    selects.forEach(function (s) { s.addEventListener('change', apply); });
  });

  /* Course filter chips: [data-chips] buttons with data-chip ; cards with data-cat */
  document.querySelectorAll('[data-chips]').forEach(function (bar) {
    var grid = document.getElementById(bar.getAttribute('data-chips'));
    bar.addEventListener('click', function (e) {
      var chip = e.target.closest('[data-chip]');
      if (!chip) return;
      bar.querySelectorAll('[data-chip]').forEach(function (c) {
        c.setAttribute('aria-pressed', String(c === chip));
      });
      var cat = chip.getAttribute('data-chip');
      grid.querySelectorAll('[data-cat]').forEach(function (card) {
        card.hidden = cat !== 'all' && card.getAttribute('data-cat').split(' ').indexOf(cat) < 0;
      });
    });
  });

  /* Lead forms: demo only, shows the thank-you message from the content brief */
  document.querySelectorAll('form[data-lead]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var ok = true;
      form.querySelectorAll('[required]').forEach(function (f) {
        var bad = !f.value.trim() || (f.type === 'tel' && !/^[0-9 +.]{9,}$/.test(f.value.trim()));
        f.setAttribute('aria-invalid', String(bad));
        if (bad) ok = false;
      });
      var err = form.querySelector('[data-error]');
      if (err) err.hidden = ok;
      if (!ok) return;
      var done = form.querySelector('[data-success]');
      form.querySelectorAll('.field, .form-actions, [data-hide-on-success]').forEach(function (el) { el.hidden = true; });
      if (done) { done.hidden = false; done.focus(); }
    });
  });
})();

/* Demo E (from Demo C) – motion and slider (no dependencies). Respects prefers-reduced-motion. */
(function () {
  'use strict';
  var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var canObserve = 'IntersectionObserver' in window;

  /* Fade-up on scroll: [data-reveal] */
  var reveals = document.querySelectorAll('[data-reveal]');
  if (!still && canObserve) {
    document.documentElement.classList.add('js-reveal');
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px' });
    reveals.forEach(function (el, i) { el.style.transitionDelay = (i % 4) * 80 + 'ms'; io.observe(el); });
  }

  /* Draw-in for the HSK timeline: [data-draw] */
  var draws = document.querySelectorAll('[data-draw]');
  if (!still && canObserve && draws.length) {
    document.documentElement.classList.add('js-motion');
    var dw = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); dw.unobserve(e.target); } });
    }, { threshold: 0.3 });
    draws.forEach(function (el) { dw.observe(el); });
  }

  /* Counters: <span data-count="120">0</span> */
  function run(el) {
    var end = parseInt(el.getAttribute('data-count'), 10) || 0;
    if (still) { el.textContent = end; return; }
    var t0 = null;
    function step(t) {
      if (!t0) t0 = t;
      var p = Math.min(1, (t - t0) / 1400);
      el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3)));
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }
  var counters = document.querySelectorAll('[data-count]');
  if (canObserve) {
    var co = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { run(e.target); co.unobserve(e.target); } });
    }, { threshold: 0.4 });
    counters.forEach(function (el) { co.observe(el); });
  } else {
    counters.forEach(function (el) { el.textContent = el.getAttribute('data-count'); });
  }

  /* Slider: [data-slider] > [data-track] > slides; [data-prev] [data-next] [data-dots] */
  document.querySelectorAll('[data-slider]').forEach(function (box) {
    var track = box.querySelector('[data-track]');
    var slides = track.children;
    var dots = box.querySelector('[data-dots]');
    var i = 0, timer = null;
    function perView() { return window.innerWidth >= 900 ? 2 : 1; }
    function max() { return Math.max(0, slides.length - perView()); }
    function go(n) {
      i = n > max() ? 0 : n < 0 ? max() : n;
      track.style.transform = 'translateX(' + (-i * (100 / perView())) + '%)';
      Array.prototype.forEach.call(dots.children, function (d, k) { d.setAttribute('aria-current', k === i ? 'true' : 'false'); });
    }
    function buildDots() {
      dots.innerHTML = '';
      for (var k = 0; k <= max(); k++) {
        var b = document.createElement('button');
        b.type = 'button';
        b.setAttribute('aria-label', 'Đến cảm nhận ' + (k + 1));
        b.addEventListener('click', (function (n) { return function () { go(n); }; })(k));
        dots.appendChild(b);
      }
      go(Math.min(i, max()));
    }
    function play() { if (!still && !timer) timer = setInterval(function () { go(i + 1); }, 5000); }
    function stop() { clearInterval(timer); timer = null; }
    box.querySelector('[data-prev]').addEventListener('click', function () { go(i - 1); });
    box.querySelector('[data-next]').addEventListener('click', function () { go(i + 1); });
    box.addEventListener('mouseenter', stop);
    box.addEventListener('mouseleave', play);
    box.addEventListener('focusin', stop);
    box.addEventListener('focusout', play);
    window.addEventListener('resize', buildDots);
    buildDots();
    play();
  });
})();

/* Mobile menu opens right under the header, whether or not the top bar is still visible */
(function () {
  var header = document.querySelector('.site-header');
  var toggle = document.querySelector('.nav-toggle');
  if (!header || !toggle) return;
  function place() { document.documentElement.style.setProperty('--nav-top', Math.round(header.getBoundingClientRect().bottom) + 'px'); }
  toggle.addEventListener('click', place);
  window.addEventListener('scroll', function () { if (document.body.classList.contains('nav-open')) place(); }, { passive: true });
  window.addEventListener('resize', place);
  place();
})();

/* Teacher rail: arrows + "1 / 7" counter (scroll-snap does the sliding) */
(function () {
  var rail = document.querySelector('.e-rail');
  var nav = document.querySelector('[data-rail-nav]');
  if (!rail || !nav) return;
  var items = rail.children, now = nav.querySelector('[data-rail-now]');
  nav.querySelector('[data-rail-total]').textContent = items.length;
  function step() { return items.length > 1 ? items[1].offsetLeft - items[0].offsetLeft : rail.clientWidth; }
  function index() { return Math.min(items.length - 1, Math.round(rail.scrollLeft / step())); }
  function update() {
    var i = index(), atEnd = rail.scrollLeft + rail.clientWidth >= rail.scrollWidth - 4;
    now.textContent = atEnd ? items.length : i + 1;
    nav.querySelector('[data-rail-prev]').disabled = rail.scrollLeft <= 4;
    nav.querySelector('[data-rail-next]').disabled = atEnd;
    nav.hidden = rail.scrollWidth <= rail.clientWidth + 4;
  }
  nav.querySelector('[data-rail-prev]').addEventListener('click', function () { rail.scrollBy({ left: -step(), behavior: 'smooth' }); });
  nav.querySelector('[data-rail-next]').addEventListener('click', function () { rail.scrollBy({ left: step(), behavior: 'smooth' }); });
  rail.addEventListener('scroll', function () { window.requestAnimationFrame(update); }, { passive: true });
  window.addEventListener('resize', update);
  update();
})();
