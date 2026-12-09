/* ═══════════════════════════════════════════════════════════════════════════
   ROCK GYM — main.js
   Nav, mobile menu, scroll reveals, count-up metrics, FAQ accordion,
   contact form (AJAX + graceful fallback). Vanilla JS, no dependencies.
   ═══════════════════════════════════════════════════════════════════════════ */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var root = document.documentElement;

  /* ── 1. Hero entrance ─────────────────────────────────────────────────── */
  // .js gates hidden states in CSS; .ready plays the transition once.
  requestAnimationFrame(function () {
    requestAnimationFrame(function () { root.classList.add('ready'); });
  });

  /* ── 2. Sticky nav: solid background once scrolled past the hero top ──── */
  var nav = document.querySelector('.site-nav');
  function onScroll() {
    if (!nav) return;
    nav.classList.toggle('is-solid', window.scrollY > 40);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ── 3. Mobile menu ───────────────────────────────────────────────────── */
  var toggle = document.querySelector('.nav__toggle');
  var links = document.getElementById('nav-links');
  function setMenu(open) {
    if (!toggle || !links) return;
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    links.classList.toggle('is-open', open);
    document.body.classList.toggle('menu-locked', open);
    if (open) {
      var first = links.querySelector('a');
      if (first) first.focus();
    } else {
      toggle.focus();
    }
  }
  if (toggle && links) {
    toggle.addEventListener('click', function () {
      setMenu(toggle.getAttribute('aria-expanded') !== 'true');
    });
    links.addEventListener('click', function (e) {
      if (e.target.closest('a')) setMenu(false);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && links.classList.contains('is-open')) setMenu(false);
    });
  }

  /* ── 4. Scroll reveals (staggered) ────────────────────────────────────── */
  var revealEls = Array.prototype.slice.call(document.querySelectorAll('[data-reveal]'));
  if (!reduceMotion && 'IntersectionObserver' in window && revealEls.length) {
    // Stagger: siblings revealed together get incremental delays.
    var groups = new Map();
    revealEls.forEach(function (el) {
      var parent = el.parentElement;
      if (!groups.has(parent)) groups.set(parent, 0);
      var idx = groups.get(parent);
      el.style.setProperty('--d', Math.min(idx * 90, 540) + 'ms');
      groups.set(parent, idx + 1);
    });
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add('in'); });
  }

  /* ── 5. Count-up metrics ──────────────────────────────────────────────── */
  function fmt(n) { return n.toLocaleString('en-US'); }
  function countUp(el) {
    var target = parseInt(el.getAttribute('data-count'), 10) || 0;
    var suffix = el.getAttribute('data-suffix') || '';
    if (reduceMotion) { el.textContent = fmt(target) + suffix; return; }
    var dur = 1600, start = null;
    function step(ts) {
      if (start === null) start = ts;
      var p = Math.min((ts - start) / dur, 1);
      var eased = 1 - Math.pow(1 - p, 3); // easeOutCubic
      el.textContent = fmt(Math.round(target * eased)) + (p === 1 ? suffix : '');
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }
  var counters = document.querySelectorAll('.stat__num[data-count]');
  if ('IntersectionObserver' in window && counters.length) {
    var cio = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          countUp(entry.target);
          cio.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });
    counters.forEach(function (el) { cio.observe(el); });
  }

  /* ── 6. FAQ accordion (ARIA) ──────────────────────────────────────────── */
  document.querySelectorAll('.acc__btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var open = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', open ? 'false' : 'true');
      var item = btn.closest('.acc__item');
      if (item) item.classList.toggle('is-open', !open);
    });
  });

  /* ── 7. Contact form (AJAX with no-JS fallback on the server) ─────────── */
  var form = document.getElementById('contact-form');
  var statusBox = document.getElementById('contact-status');
  var KE_PHONE = /^(?:\+?254|0)(?:7|1)\d{8}$/;

  function setError(form_, name, msg) {
    var slot = form_.querySelector('[data-error-for="' + name + '"]');
    if (slot) slot.textContent = msg || '';
    var input = form_.querySelector('[name="' + name + '"]');
    if (input) input.setAttribute('aria-invalid', msg ? 'true' : 'false');
  }

  function validateContact() {
    var ok = true, focusEl = null;
    var name = form.elements.name;
    var phone = form.elements.phone;
    var message = form.elements.message;
    [['name', name], ['phone', phone], ['message', message]].forEach(function (p) { setError(form, p[0], ''); });

    if (!name.value || name.value.trim().length < 2) { setError(form, 'name', 'Please tell us your name.'); ok = false; focusEl = focusEl || name; }
    var digits = phone.value.replace(/[\s\-\(\)\.]/g, '');
    if (!KE_PHONE.test(digits)) { setError(form, 'phone', 'Use a Kenyan number like 07XX or 01XX.'); ok = false; focusEl = focusEl || phone; }
    if (!message.value || message.value.trim().length < 5) { setError(form, 'message', 'Write us a short message.'); ok = false; focusEl = focusEl || message; }
    if (focusEl) focusEl.focus();
    return ok;
  }

  if (form && statusBox) {
    form.elements.ajax.value = '1';
    var submitHandler = function (e) {
      e.preventDefault();
      statusBox.textContent = '';
      statusBox.className = 'form-status';
      if (!validateContact()) return;
      var submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Sending…'; }

      fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { 'Accept': 'application/json' },
        credentials: 'same-origin'
      })
        .then(function (res) { return res.json(); })
        .then(function (data) {
          if (data.ok) {
            statusBox.textContent = data.message || 'Thank you — we will get back to you shortly.';
            statusBox.classList.add('is-ok');
            form.reset();
          } else {
            statusBox.textContent = data.message || 'Something went wrong — please try again.';
            statusBox.classList.add('is-err');
            if (data.errors) {
              Object.keys(data.errors).forEach(function (k) { setError(form, k, data.errors[k]); });
            }
          }
        })
        .catch(function () {
          // Network/JS hiccup → fall back to a normal POST (page reload path).
          form.elements.ajax.value = '0';
          form.removeEventListener('submit', submitHandler);
          form.submit();
        })
        .finally(function () {
          if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = 'Send message'; }
        });
    };
    form.addEventListener('submit', submitHandler);
  }
})();
