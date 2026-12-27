import Alpine from 'alpinejs';
import * as jalaali from 'jalaali-js';

window.Alpine = Alpine;
window.jalaali = jalaali;
Alpine.start();

// Petyar frontend helpers (sidebar, confirms, availability, modal/drawer/dropdown/tabs/toast/chart).
document.addEventListener('DOMContentLoaded', function () {
  var menuBtn = document.getElementById('menuBtn');
  var sidebar = document.getElementById('sidebar');
  if (menuBtn && sidebar) menuBtn.addEventListener('click', function () { sidebar.classList.toggle('open'); });

  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!window.confirm(form.getAttribute('data-confirm'))) e.preventDefault();
    });
  });

  // Customer booking availability.
  var doctorSel = document.getElementById('doctor_id');
  var dateInp = document.getElementById('appointment_date');
  var timeSel = document.getElementById('start_time');
  var availBox = document.getElementById('availabilityBox');
  function loadAvailability() {
    if (!doctorSel || !doctorSel.value || !dateInp || !dateInp.value || !timeSel) return;
    fetch('/customer/appointments/availability?doctor_id=' + encodeURIComponent(doctorSel.value) + '&date=' + encodeURIComponent(dateInp.value), { headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        var busy = (data.busy || []).map(function (b) { return b.start + '-' + b.end; }).join(' ، ');
        if (availBox) availBox.textContent = busy ? ('ساعت‌های پر پزشک در این روز: ' + busy) : 'در این روز برای این پزشک نوبت ثبت‌شده‌ای نیست.';
        var duration = parseInt(timeSel.getAttribute('data-duration') || '30', 10);
        Array.prototype.forEach.call(timeSel.options, function (opt) {
          var t = opt.value; if (!t) return;
          var end = new Date('1970-01-01T' + t + ':00'); end.setMinutes(end.getMinutes() + duration);
          var endStr = ('0' + end.getHours()).slice(-2) + ':' + ('0' + end.getMinutes()).slice(-2);
          opt.disabled = (data.busy || []).some(function (b) { return t < b.end && endStr > b.start; });
        });
      }).catch(function () {});
  }
  if (doctorSel) doctorSel.addEventListener('change', loadAvailability);
  if (dateInp) dateInp.addEventListener('change', loadAvailability);
  if (doctorSel && dateInp && doctorSel.value && dateInp.value) loadAvailability();

  // Generic overlays: modal, drawer, dropdown, tabs (data-attribute driven, no framework needed).
  function closeOverlay(el) { if (el) el.hidden = true; }
  document.querySelectorAll('[data-modal-open]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var el = document.getElementById(btn.getAttribute('data-modal-open')); if (el) el.hidden = false;
    });
  });
  document.querySelectorAll('[data-drawer-open]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var el = document.getElementById(btn.getAttribute('data-drawer-open')); if (el) el.hidden = false;
    });
  });
  document.querySelectorAll('[data-overlay-close]').forEach(function (btn) {
    btn.addEventListener('click', function () { closeOverlay(btn.closest('[data-overlay]')); });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    document.querySelectorAll('[data-overlay]:not([hidden])').forEach(closeOverlay);
    document.querySelectorAll('.dropdown-menu').forEach(function (m) { m.hidden = true; });
  });
  document.querySelectorAll('[data-dropdown-btn]').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var menu = btn.parentElement.querySelector('.dropdown-menu');
      var willOpen = menu.hidden;
      document.querySelectorAll('.dropdown-menu').forEach(function (m) { m.hidden = true; });
      menu.hidden = !willOpen;
    });
  });
  document.addEventListener('click', function () {
    document.querySelectorAll('.dropdown-menu').forEach(function (m) { m.hidden = true; });
  });
  document.querySelectorAll('[data-tabs]').forEach(function (wrap) {
    var tabs = wrap.querySelectorAll('[data-tab]');
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        tabs.forEach(function (t) { t.setAttribute('aria-selected', 'false'); });
        tab.setAttribute('aria-selected', 'true');
        wrap.querySelectorAll('[data-tab-panel]').forEach(function (p) {
          p.hidden = p.getAttribute('data-tab-panel') !== tab.getAttribute('data-tab');
        });
      });
    });
  });
  document.querySelectorAll('[data-toast-root]').forEach(function (root) {
    setTimeout(function () { root.remove(); }, 5000);
  });
  // File dropzone styling + name preview.
  document.querySelectorAll('[data-dropzone]').forEach(function (zone) {
    var input = zone.querySelector('input[type=file]');
    if (!input) return;
    zone.addEventListener('click', function () { input.click(); });
    ['dragover','dragenter'].forEach(function (ev) { zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.add('dragover'); }); });
    ['dragleave','drop'].forEach(function (ev) { zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.remove('dragover'); }); });
    zone.addEventListener('drop', function (e) { if (e.dataTransfer && e.dataTransfer.files.length) input.files = e.dataTransfer.files; });
    input.addEventListener('change', function () {
      var label = zone.querySelector('[data-dropzone-name]');
      if (label && input.files.length) label.textContent = input.files[0].name;
    });
  });
  // Chart.js lazy-loaded only when a chart canvas exists.
  var chartCanvas = document.querySelector('canvas[data-chart]');
  if (chartCanvas) {
    import('chart.js/auto').then(function (mod) {
      var Chart = mod.default;
      document.querySelectorAll('canvas[data-chart]').forEach(function (canvas) {
        try {
          var cfg = JSON.parse(canvas.getAttribute('data-chart') || '{}');
          new Chart(canvas, cfg);
        } catch (err) { /* invalid chart config is non-fatal */ }
      });
    });
  }
  // Double-submit guard for forms marked data-guard.
  document.querySelectorAll('form[data-guard]').forEach(function (form) {
    form.addEventListener('submit', function () {
      form.querySelectorAll('button[type=submit]').forEach(function (b) { b.disabled = true; b.setAttribute('aria-busy', 'true'); });
    });
  });
});

// Jalali picker sync: text display follows the (Gregorian) date input value.
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-jalali-picker]').forEach(function (root) {
    var hidden = root.querySelector('[data-jalali-hidden]');
    var text = root.querySelector('[data-jalali-text]');
    var display = root.querySelector('[data-jalali-display]');
    function sync() {
      if (!hidden || !hidden.value) { if (text) text.value = ''; if (display) display.textContent = ''; return; }
      var parts = hidden.value.split('-').map(function (x) { return parseInt(x, 10); });
      if (parts.length !== 3 || !window.jalaali || !window.jalaali.toJalaali) return;
      var j = window.jalaali.toJalaali(parts[0], parts[1], parts[2]);
      var str = j.jy + '/' + ('0' + j.jm).slice(-2) + '/' + ('0' + j.jd).slice(-2);
      if (text) text.value = str;
      if (display) display.textContent = 'معادل شمسی: ' + str;
    }
    if (hidden) hidden.addEventListener('change', sync);
    sync();
  });
});
