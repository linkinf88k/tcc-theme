/* The Chinese Coach – WordPress-only behaviour (script.js stays the unchanged Demo E file).
   Blocks: lead form, "Nhận tài liệu" buttons, mobile menu keyboard, slider pause, tab keyboard. */

/* Lead form: sends form[data-lead][data-endpoint] to inc/leads.php.
   script.js also listens to "submit" on the form and fakes a success message; this
   capture listener on document runs first and stops the event, so only the real
   submission happens. Without JS the form posts normally to admin-post.php. */
(function () {
  'use strict';

  // Vietnamese phone: 0 / 84 / +84 followed by 9–10 digits; spaces, dots, dashes allowed.
  function validPhone(value) {
    return /^(?:\+?84|0)\d{9,10}$/.test(value.replace(/[\s.\-()]/g, ''));
  }

  function showError(form, message) {
    var box = form.querySelector('[data-error]');
    if (!box) return;
    box.textContent = message;
    box.hidden = false;
  }

  function showSuccess(form) {
    form.querySelectorAll('.field, .form-actions, [data-hide-on-success], [data-error]').forEach(function (el) { el.hidden = true; });
    var done = form.querySelector('[data-success]');
    if (done) { done.hidden = false; done.focus(); }
  }

  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form.matches || !form.matches('form[data-lead][data-endpoint]')) return;
    e.preventDefault();
    e.stopImmediatePropagation();

    var errorBox = form.querySelector('[data-error]');
    var button = form.querySelector('[type="submit"]');
    if (button && button.getAttribute('aria-busy') === 'true') return; // Already sending.

    // Front-end check (the server checks again).
    var firstBad = null;
    form.querySelectorAll('[required]').forEach(function (field) {
      var value = field.value.trim();
      var bad = !value || (field.type === 'tel' && !validPhone(value));
      field.setAttribute('aria-invalid', String(bad));
      if (bad && !firstBad) firstBad = field;
    });
    if (firstBad) {
      showError(form, errorBox ? errorBox.getAttribute('data-msg-invalid') : '');
      firstBad.focus();
      return;
    }
    if (errorBox) errorBox.hidden = true;

    if (button) { button.setAttribute('aria-busy', 'true'); button.disabled = true; }
    function release() { if (button) { button.removeAttribute('aria-busy'); button.disabled = false; } }

    fetch(form.getAttribute('data-endpoint'), { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
      .then(function (res) { return res.json().catch(function () { return { success: false }; }); })
      .then(function (json) {
        if (json && json.success) {
          showSuccess(form);
          form.dispatchEvent(new CustomEvent('tcc:lead', { bubbles: true })); // For analytics (PLAN.md phase 6).
          return;
        }
        var code = json && json.data && json.data.code;
        showError(form, errorBox ? errorBox.getAttribute(code === 'invalid' ? 'data-msg-invalid' : 'data-msg-server') : '');
        release();
      })
      .catch(function () {
        showError(form, errorBox ? errorBox.getAttribute('data-msg-server') : '');
        release();
      });
  }, true);

  /* "Nhận tài liệu" buttons (Tài liệu page): [data-doc] fills the form's hidden field (inc/leads.php → lead_doc). */
  document.addEventListener('click', function (e) {
    var link = e.target.closest && e.target.closest('[data-doc]');
    if (!link) return;
    var field = document.querySelector('form[data-lead] [data-lead-doc]');
    if (field) field.value = link.getAttribute('data-doc');
  });
})();

/* Article share buttons [data-share] (Zalo, Messenger): the phone's share sheet when available,
   otherwise copy the link. Without JS the link simply opens the article URL. */
(function () {
  'use strict';
  document.addEventListener('click', function (e) {
    var link = e.target.closest && e.target.closest('[data-share]');
    if (!link) return;
    e.preventDefault();
    var url = link.getAttribute('href');
    if (navigator.share) {
      navigator.share({ title: document.title, url: url }).catch(function () {});
    } else if (navigator.clipboard) {
      navigator.clipboard.writeText(url).then(function () {
        var label = link.getAttribute('aria-label');
        link.setAttribute('aria-label', 'Đã sao chép liên kết');
        setTimeout(function () { link.setAttribute('aria-label', label); }, 2500);
      });
    }
  });
})();

/* Mobile menu: Escape closes it and returns focus to the toggle; the toggle label follows the state.
   script.js opens/closes the menu on toggle click; this only adds keyboard and label behaviour. */
(function () {
  'use strict';
  var toggle = document.querySelector('.nav-toggle');
  if (!toggle) return;
  var openLabel = toggle.getAttribute('aria-label') || 'Mở menu';
  var closeLabel = toggle.getAttribute('data-label-close') || 'Đóng menu';
  function sync() {
    toggle.setAttribute('aria-label', toggle.getAttribute('aria-expanded') === 'true' ? closeLabel : openLabel);
  }
  new MutationObserver(sync).observe(toggle, { attributes: true, attributeFilter: ['aria-expanded'] });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
      toggle.click();
      toggle.focus();
    }
  });
})();

/* Testimonial slider: pause / play button (WCAG 2.2.2). script.js autoplays every 5 s and only pauses
   while hovered or focused. While paused, this blocks the mouseleave / focusout events it uses to restart.
   Not added when the visitor prefers reduced motion (script.js does not autoplay then). */
(function () {
  'use strict';
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var svg = '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">';
  var icons = { pause: svg + '<path d="M9 6v12M15 6v12"/></svg>', play: svg + '<path d="M8 5.5l11 6.5-11 6.5z"/></svg>' };
  document.querySelectorAll('[data-slider]').forEach(function (box) {
    var nav = box.querySelector('.c-slider-nav');
    var track = box.querySelector('[data-track]');
    if (!nav || !track || track.children.length < 2) return;
    var paused = false;
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'c-arrow c-pause';
    function render() {
      btn.setAttribute('aria-label', paused ? 'Tiếp tục tự chuyển cảm nhận' : 'Tạm dừng tự chuyển cảm nhận');
      btn.innerHTML = paused ? icons.play : icons.pause;
    }
    ['mouseleave', 'focusout'].forEach(function (type) {
      box.addEventListener(type, function (e) { if (paused) e.stopImmediatePropagation(); }, true);
    });
    btn.addEventListener('click', function () {
      paused = !paused;
      box.dispatchEvent(new Event(paused ? 'mouseenter' : 'mouseleave')); // script.js: stop() / play().
      render();
    });
    render();
    nav.appendChild(btn);
  });
})();

/* Tabs (schedule levels): arrow keys, Home and End move between tabs; only the selected tab is in the Tab order.
   script.js switches the panels on click, so moving the focus also clicks the tab. */
(function () {
  'use strict';
  document.querySelectorAll('[data-tabs]').forEach(function (list) {
    var tabs = Array.prototype.slice.call(list.querySelectorAll('[role="tab"]'));
    function roving() {
      tabs.forEach(function (t) { t.tabIndex = t.getAttribute('aria-selected') === 'true' ? 0 : -1; });
    }
    list.addEventListener('click', roving);
    list.addEventListener('keydown', function (e) {
      var i = tabs.indexOf(document.activeElement);
      var next = { ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: tabs.length - 1 }[e.key];
      if (i < 0 || next === undefined) return;
      e.preventDefault();
      var tab = tabs[(next + tabs.length) % tabs.length];
      tab.focus();
      tab.click();
    });
    roving();
  });
})();
