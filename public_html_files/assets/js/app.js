// Petyar frontend helpers (progressive enhancement only; works without JS for core flows).
(function () {
  'use strict';

  // Mobile sidebar
  var toggle = document.getElementById('sidebarToggle');
  var sidebar = document.getElementById('sidebar');
  var backdrop = document.getElementById('sidebarBackdrop');
  if (toggle && sidebar) {
    toggle.addEventListener('click', function () {
      sidebar.classList.toggle('open');
      if (backdrop) backdrop.classList.toggle('show', sidebar.classList.contains('open'));
    });
    if (backdrop) backdrop.addEventListener('click', function () {
      sidebar.classList.remove('open');
      backdrop.classList.remove('show');
    });
  }

  // DB-driver toggle on the installer (MySQL vs SQLite).
  // Hidden panel fields are DISABLED (and un-required): a display:none required
  // field silently blocks form submission in browsers ("nothing happens" on
  // the Next button when SQLite is selected with empty MySQL fields).
  var driverRadios = document.querySelectorAll('input[name="driver"]');
  if (driverRadios.length) {
    var syncDriverPanels = function () {
      var active = null;
      driverRadios.forEach(function (r) { if (r.checked) active = r.value; });
      document.querySelectorAll('[data-driver-panel]').forEach(function (p) {
        var show = p.getAttribute('data-driver-panel') === active;
        p.style.display = show ? '' : 'none';
        p.querySelectorAll('input, select, textarea').forEach(function (el) {
          el.disabled = !show;
          if (show && el.hasAttribute('data-required')) el.required = true;
          if (!show) el.required = false;
        });
      });
    };
    driverRadios.forEach(function (radio) { radio.addEventListener('change', syncDriverPanels); });
    syncDriverPanels();
  }

  // Confirm destructive / important actions
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (ev) {
      if (!window.confirm(form.getAttribute('data-confirm'))) ev.preventDefault();
    });
  });

  // Auto-submit GET filter forms that opt in (appointment booking steps)
  document.querySelectorAll('[data-autosubmit]').forEach(function (el) {
    el.addEventListener('change', function () {
      var f = el.closest('form');
      if (f) f.submit();
    });
  });

  // Light Jalali date input masking: digits with auto slash 1405/10/06
  document.querySelectorAll('input[data-jalali]').forEach(function (input) {
    input.addEventListener('input', function () {
      var fa = '۰۱۲۳۴۵۶۷۸۹', ar = '٠١٢٣٤٥٦٧٨٩', s = input.value;
      s = s.split('').map(function (c) {
        var i = fa.indexOf(c); if (i >= 0) return String(i);
        i = ar.indexOf(c); if (i >= 0) return String(i);
        return c;
      }).join('');
      var digits = s.replace(/\D/g, '').slice(0, 8);
      var out = digits;
      if (digits.length > 4) out = digits.slice(0, 4) + '/' + digits.slice(4);
      if (digits.length > 6) out = digits.slice(0, 4) + '/' + digits.slice(4, 6) + '/' + digits.slice(6);
      input.value = out;
    });
  });
})();
