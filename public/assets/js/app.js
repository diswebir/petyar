(function () {
  'use strict';

  // Mobile sidebar
  var menuBtn = document.getElementById('menuBtn');
  var sidebar = document.getElementById('sidebar');
  if (menuBtn && sidebar) {
    menuBtn.addEventListener('click', function () { sidebar.classList.toggle('open'); });
  }

  // Confirm dialogs: forms with data-confirm
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (ev) {
      if (!window.confirm(form.getAttribute('data-confirm'))) ev.preventDefault();
    });
  });

  // Modals: buttons with data-open-modal="dialogId", close buttons with data-close-modal
  document.querySelectorAll('[data-open-modal]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var dlg = document.getElementById(btn.getAttribute('data-open-modal'));
      if (dlg && typeof dlg.showModal === 'function') dlg.showModal();
    });
  });
  document.querySelectorAll('dialog.modal').forEach(function (dlg) {
    dlg.querySelectorAll('[data-close-modal]').forEach(function (btn) {
      btn.addEventListener('click', function () { dlg.close(); });
    });
    dlg.addEventListener('click', function (ev) {
      var rect = dlg.getBoundingClientRect();
      var inside = ev.clientX >= rect.left && ev.clientX <= rect.right && ev.clientY >= rect.top && ev.clientY <= rect.bottom;
      if (!inside) dlg.close();
    });
  });

  // Dynamic breed select: select[data-breeds-for="typeSelectId"] filled from JSON in data-breeds-json element id
  function fillBreeds(typeSelect, breedSelect) {
    var typeId = typeSelect.value;
    var dataEl = document.getElementById(breedSelect.getAttribute('data-breeds-json'));
    var all = {};
    try { all = JSON.parse(dataEl ? dataEl.textContent : '{}'); } catch (e) { all = {}; }
    var current = breedSelect.getAttribute('data-selected') || '';
    breedSelect.innerHTML = '<option value="">انتخاب نژاد (اختیاری)</option>';
    (all[typeId] || []).forEach(function (b) {
      var opt = document.createElement('option');
      opt.value = b.id; opt.textContent = b.name_fa;
      if (String(b.id) === String(current)) opt.selected = true;
      breedSelect.appendChild(opt);
    });
    breedSelect.disabled = !(all[typeId] && all[typeId].length);
  }
  document.querySelectorAll('select[data-breeds-for]').forEach(function (breedSelect) {
    var typeSelect = document.getElementById(breedSelect.getAttribute('data-breeds-for'));
    if (!typeSelect) return;
    fillBreeds(typeSelect, breedSelect);
    typeSelect.addEventListener('change', function () { fillBreeds(typeSelect, breedSelect); });
  });

  // Booking slots loader: form[data-slots-form] containing selects + #slotsBox
  function faDigits(s) {
    return String(s).replace(/[0-9]/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[Number(d)]; });
  }
  document.querySelectorAll('form[data-slots-form]').forEach(function (form) {
    var doctorSel = form.querySelector('[name="doctor_id"]');
    var visitSel = form.querySelector('[name="visit_type_id"]');
    var dateHidden = form.querySelector('[name="appointment_date_gregorian"]');
    var dateInput = form.querySelector('[name="appointment_date"]');
    var slotsBox = form.querySelector('#slotsBox, .slots-box');
    if (!doctorSel || !slotsBox) return;

    function currentDate() {
      if (dateHidden && dateHidden.value) return dateHidden.value;
      if (dateInput && /^\d{4}-\d{2}-\d{2}$/.test(dateInput.value)) return dateInput.value;
      return '';
    }
    function load() {
      var date = currentDate();
      if (!doctorSel.value || !date) {
        slotsBox.innerHTML = '<div class="slots-empty">ابتدا پزشک و تاریخ را انتخاب کنید.</div>';
        return;
      }
      slotsBox.innerHTML = '<div class="slots-empty">در حال بارگذاری زمان‌های آزاد…</div>';
      var url = '/api/slots?doctor_id=' + encodeURIComponent(doctorSel.value)
        + '&date=' + encodeURIComponent(date)
        + (visitSel && visitSel.value ? '&visit_type_id=' + encodeURIComponent(visitSel.value) : '');
      fetch(url, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          if (!data.ok) {
            slotsBox.innerHTML = '<div class="slots-empty">' + (data.message || 'خطا در دریافت زمان‌ها') + '</div>';
            return;
          }
          var slots = data.data.slots || [];
          if (!slots.length) {
            slotsBox.innerHTML = '<div class="slots-empty">برای این تاریخ زمان آزادی وجود ندارد.</div>';
            return;
          }
          var html = '<div class="slots">';
          slots.forEach(function (s, idx) {
            html += '<label class="slot"><input type="radio" name="start_time" value="' + s.start + '"' + (idx === 0 ? '' : '') + '>'
              + '<span>' + faDigits(s.start) + '</span><small>' + faDigits(s.start) + ' تا ' + faDigits(s.end) + '</small></label>';
          });
          html += '</div>';
          slotsBox.innerHTML = html;
        })
        .catch(function () {
          slotsBox.innerHTML = '<div class="slots-empty">اتصال برقرار نشد؛ دوباره تلاش کنید.</div>';
        });
    }
    [doctorSel, visitSel, dateHidden, dateInput].forEach(function (el) {
      if (!el) return;
      el.addEventListener('change', load);
    });
    if (dateInput) dateInput.addEventListener('change', load);
    load();
  });
})();
