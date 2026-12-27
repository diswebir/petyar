// Petyar MVP frontend helpers (no build step, no CDN).
document.addEventListener('DOMContentLoaded', function () {
  var menuBtn = document.getElementById('menuBtn');
  var sidebar = document.getElementById('sidebar');
  if (menuBtn && sidebar) menuBtn.addEventListener('click', function () { sidebar.classList.toggle('open'); });
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!window.confirm(form.getAttribute('data-confirm'))) e.preventDefault();
    });
  });
  // Customer booking availability: fetch busy ranges and mark slots.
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
        // Rebuild time options disabling busy starts.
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
});
