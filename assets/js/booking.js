/* ═══════════════════════════════════════════════════════════════════════════
   ROCK GYM — booking.js
   Live booking summary, client-side validation and AJAX submission with a
   styled confirmation state. Server-side validation lives in
   actions/submit-booking.php (this is convenience, not security).
   ═══════════════════════════════════════════════════════════════════════════ */
(function () {
  'use strict';

  var form = document.getElementById('booking-form');
  if (!form) return;

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var KE_PHONE = /^(?:\+?254|0)(?:7|1)\d{8}$/;

  var summaryEls = {
    plan:  document.getElementById('sum-plan'),
    when:  document.getElementById('sum-when'),
    slot:  document.getElementById('sum-slot'),
    total: document.getElementById('sum-total')
  };
  var confirmBox = document.getElementById('booking-confirm');
  var formWrap = document.getElementById('booking-formwrap');
  var statusBox = document.getElementById('booking-status');

  /* ── Dates: no past dates, cap 90 days out ────────────────────────────── */
  var dateInput = form.elements.date;
  if (dateInput) {
    var now = new Date();
    var iso = function (d) {
      return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
    };
    var max = new Date(now.getTime() + 90 * 24 * 60 * 60 * 1000);
    dateInput.min = iso(now);
    dateInput.max = iso(max);
  }

  /* ── Live summary ─────────────────────────────────────────────────────── */
  function selectedPlanRow() {
    var checked = form.querySelector('input[name="plan"]:checked');
    return checked ? checked : null; // the radio carries the data-* attributes
  }

  function prettyDate(value) {
    if (!value) return null;
    var d = new Date(value + 'T00:00:00');
    if (isNaN(d)) return null;
    return d.toLocaleDateString('en-KE', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
  }

  function refreshSummary() {
    var row = selectedPlanRow();
    if (row && summaryEls.plan) {
      summaryEls.plan.textContent = row.getAttribute('data-plan-label');
    }
    var price = row ? row.getAttribute('data-plan-price') : '';
    if (row && summaryEls.total) {
      summaryEls.total.textContent = price;
    }
    if (summaryEls.when) {
      summaryEls.when.textContent = prettyDate(form.elements.date.value) || '—';
    }
    if (summaryEls.slot) {
      summaryEls.slot.textContent = form.elements.slot.value || '—';
    }
  }
  form.addEventListener('change', refreshSummary);
  form.addEventListener('input', function (e) {
    if (e.target.name === 'date') refreshSummary();
  });
  refreshSummary();

  /* ── Validation helpers ───────────────────────────────────────────────── */
  function setError(name, msg) {
    var slot = form.querySelector('[data-error-for="' + name + '"]');
    if (slot) slot.textContent = msg || '';
    var input = form.elements[name];
    if (input && input.setAttribute) input.setAttribute('aria-invalid', msg ? 'true' : 'false');
  }

  function validate() {
    var firstBad = null;
    function bad(name, msg, el) {
      setError(name, msg);
      if (!firstBad) firstBad = el;
    }
    ['plan', 'date', 'slot', 'name', 'phone'].forEach(function (n) { setError(n, ''); });
    setError('email', '');

    var plan = form.querySelector('input[name="plan"]:checked');
    if (!plan) bad('plan', 'Pick a plan to continue.', form.querySelector('.plan-rows'));
    if (!form.elements.date.value) bad('date', 'Choose your preferred start date.', form.elements.date);
    if (!form.elements.slot.value) bad('slot', 'Choose a time slot.', form.elements.slot);

    var name = form.elements.name;
    if (!name.value || name.value.trim().length < 2) bad('name', 'Please tell us your name.', name);

    var digits = form.elements.phone.value.replace(/[\s\-\(\)\.]/g, '');
    if (!KE_PHONE.test(digits)) bad('phone', 'Use a Kenyan number, e.g. 0712 345 678 or 0110 000 111.', form.elements.phone);

    var email = form.elements.email.value.trim();
    if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) bad('email', 'That email doesn\u2019t look right — or leave it empty.', form.elements.email);

    if (firstBad) {
      firstBad.focus();
      firstBad.scrollIntoView({ block: 'center', behavior: reduceMotion ? 'auto' : 'smooth' });
      return false;
    }
    return true;
  }

  /* ── Confirmation state ───────────────────────────────────────────────── */
  function showConfirmation(data, fromServer) {
    var put = function (id, value) {
      var el = document.getElementById(id);
      if (el) el.textContent = value;
    };
    var row = selectedPlanRow();
    var planLabel = row ? row.getAttribute('data-plan-label') : '';
    var price = row ? row.getAttribute('data-plan-price') : '';    var when = prettyDate(form.elements.date.value) || '';
    if (fromServer) { // values passed back from the no-JS redirect
      planLabel = data.planLabel || planLabel;
      price = data.price || price;
      when = data.when || when;
    }
    put('cf-name', (data.name || form.elements.name.value || '').trim());
    put('cf-plan', planLabel);
    put('cf-when', when);
    put('cf-slot', data.slot || form.elements.slot.value || '');
    put('cf-price', price);
    put('cf-ref', data.ref || '');

    formWrap.hidden = true;
    confirmBox.hidden = false;
    if (!reduceMotion) {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    } else {
      window.scrollTo(0, 0);
    }
    var heading = document.getElementById('cf-heading');
    if (heading) heading.focus();
  }

  var params = new URLSearchParams(window.location.search);
  if (params.get('booking') === 'success') {
    // no-JS fallback: server redirected back with the details
    showConfirmation({
      name: params.get('name') || '',
      planLabel: params.get('plan_label') || '',
      price: params.get('price') || '',
      when: params.get('when') || '',
      slot: params.get('slot') || '',
      ref: params.get('ref') || ''
    }, true);
    // tidy the address bar
    window.history.replaceState({}, document.title, window.location.pathname);
  }

  /* ── Submit (AJAX, fallback to normal POST) ───────────────────────────── */
  var submitHandler = function (e) {
    e.preventDefault();
    if (statusBox) { statusBox.textContent = ''; statusBox.className = 'form-status'; }
    if (!validate()) return;

    var submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Sending…'; }

    form.elements.ajax.value = '1';
    fetch(form.action, {
      method: 'POST',
      body: new FormData(form),
      headers: { 'Accept': 'application/json' },
      credentials: 'same-origin'
    })
      .then(function (res) { return res.json(); })
      .then(function (data) {
        if (data.ok) {
          showConfirmation({ name: data.name || '', ref: data.ref || '' }, false);
        } else {
          if (data.errors) {
            Object.keys(data.errors).forEach(function (k) { setError(k, data.errors[k]); });
            var firstBad = form.querySelector('[aria-invalid="true"]');
            if (firstBad) firstBad.focus();
          }
          if (statusBox) {
            statusBox.textContent = data.message || 'Something went wrong — please try again.';
            statusBox.className = 'form-status is-err';
          }
        }
      })
      .catch(function () {
        form.elements.ajax.value = '0';
        form.removeEventListener('submit', submitHandler);
        form.submit();
      })
      .finally(function () {
        if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = 'Confirm booking'; }
      });
  };
  form.addEventListener('submit', submitHandler);
})();
