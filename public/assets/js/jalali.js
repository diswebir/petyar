/* Jalali calendar conversion (Borkowski algorithm, same as jalaali-js MIT) + month picker. */
(function () {
  'use strict';
  var BREAKS = [-61, 9, 38, 199, 426, 686, 756, 818, 1111, 1181, 1210, 1635, 2060, 2097, 2192, 2262, 2324, 2394, 2456, 3178];
  function div(a, b) { return Math.trunc(a / b); }
  function mod(a, b) { return a - Math.trunc(a / b) * b; }
  function jalCalCore(jy) {
    var gy = jy + 621, leapJ = -14, jp = BREAKS[0], jump = 0, jm = 0, i;
    for (i = 1; i < BREAKS.length; i++) {
      jm = BREAKS[i]; jump = jm - jp;
      if (jy < jm) break;
      leapJ = leapJ + div(jump, 33) * 8 + div(mod(jump, 33), 4); jp = jm;
    }
    var n = jy - jp;
    leapJ = leapJ + div(n, 33) * 8 + div(mod(n, 33) + 3, 4);
    if (mod(jump, 33) === 4 && jump - n === 4) leapJ += 1;
    var leapG = div(gy, 4) - div((div(gy, 100) + 1) * 3, 4) - 150;
    return { gy: gy, march: 20 + leapJ - leapG, jump: jump, n: n };
  }
  function leapFromCycle(jump, n) {
    var adjusted = n;
    if (jump - n < 6) adjusted = n - jump + div(jump + 4, 33) * 33;
    var leap = mod(mod(adjusted + 1, 33) - 1, 4);
    if (leap === -1) leap = 4;
    return leap;
  }
  function isLeap(jy) {
    var jp = BREAKS[0], jump = 0, i;
    for (i = 1; i < BREAKS.length; i++) {
      var jm = BREAKS[i]; jump = jm - jp;
      if (jy < jm) break;
      jp = jm;
    }
    return leapFromCycle(jump, jy - jp) === 0;
  }
  function monthLength(jy, jm) {
    if (jm <= 6) return 31;
    if (jm <= 11) return 30;
    return isLeap(jy) ? 30 : 29;
  }
  function g2d(gy, gm, gd) {
    var d = div((gy + div(gm - 8, 6) + 100100) * 1461, 4) + div(153 * mod(gm + 9, 12) + 2, 5) + gd - 34840408;
    return d - div(div(gy + 100100 + div(gm - 8, 6), 100) * 3, 4) + 752;
  }
  function d2g(jdn) {
    var j = 4 * jdn + 139361631;
    j = j + div(div(4 * jdn + 183187720, 146097) * 3, 4) * 4 - 3908;
    var i = div(mod(j, 1461), 4) * 5 + 308;
    var gd = div(mod(i, 153), 5) + 1;
    var gm = mod(div(i, 153), 12) + 1;
    var gy = div(j, 1461) - 100100 + div(8 - gm, 6);
    return { gy: gy, gm: gm, gd: gd };
  }
  function j2d(jy, jm, jd) {
    var r = jalCalCore(jy);
    return g2d(r.gy, 3, r.march) + (jm - 1) * 31 - div(jm, 7) * (jm - 7) + jd - 1;
  }
  function d2j(jdn) {
    var gy = d2g(jdn).gy;
    var jy = Math.min(gy - 621, 3177);
    var r = jalCalCore(jy);
    var leap = leapFromCycle(r.jump, r.n);
    var jdn1f = g2d(r.gy, 3, r.march);
    var k = jdn - jdn1f;
    if (k >= 0) {
      if (k <= 185) return { jy: jy, jm: 1 + div(k, 31), jd: mod(k, 31) + 1 };
      k -= 186;
    } else {
      jy -= 1; k += 179;
      if (leap === 1) k += 1;
    }
    return { jy: jy, jm: 7 + div(k, 30), jd: mod(k, 30) + 1 };
  }
  function toJalaali(gy, gm, gd) { return d2j(g2d(gy, gm, gd)); }
  function toGregorian(jy, jm, jd) { return d2g(j2d(jy, jm, jd)); }
  function pad(n) { return String(n).padStart(2, '0'); }
  function faDigits(s) {
    return String(s).replace(/[0-9]/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[Number(d)]; });
  }
  function weekdaySaturdayFirst(gy, gm, gd) {
    var w = new Date(Date.UTC(gy, gm - 1, gd)).getUTCDay(); // 0=Sun..6=Sat
    return (w + 1) % 7;
  }
  window.PetyarJalali = {
    toJalaali: toJalaali, toGregorian: toGregorian, isLeap: isLeap, monthLength: monthLength,
    formatGregorian: function (iso) { // YYYY-MM-DD -> fa jalali text
      var p = iso.split('-'); if (p.length !== 3) return '';
      var j = toJalaali(Number(p[0]), Number(p[1]), Number(p[2]));
      return faDigits(j.jy + '/' + pad(j.jm) + '/' + pad(j.jd));
    },
    gregorianFromJalali: function (jy, jm, jd) {
      var g = toGregorian(jy, jm, jd);
      return g.gy + '-' + pad(g.gm) + '-' + pad(g.gd);
    },
    todayJalaali: function () {
      var now = new Date();
      return toJalaali(now.getFullYear(), now.getMonth() + 1, now.getDate());
    }
  };

  var MONTH_NAMES = ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'];
  var DOW_NAMES = ['ش', 'ی', 'د', 'س', 'چ', 'پ', 'ج'];

  function parseJalaliText(text) {
    if (!text) return null;
    var en = text.replace(/[۰-۹]/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'.indexOf(d); });
    var parts = en.split(/[\/\-.]/).map(function (x) { return parseInt(x, 10); });
    if (parts.length !== 3 || parts.some(function (n) { return isNaN(n); })) return null;
    var jy = parts[0], jm = parts[1], jd = parts[2];
    if (jm < 1 || jm > 12 || jd < 1 || jd > monthLength(jy, jm)) return null;
    return { jy: jy, jm: jm, jd: jd };
  }

  function buildCalendar(mount, state, onPick) {
    mount.innerHTML = '';
    var head = document.createElement('div');
    head.className = 'jalali-cal-head';
    var prevBtn = document.createElement('button'); prevBtn.type = 'button'; prevBtn.className = 'jalali-nav-btn'; prevBtn.textContent = '›';
    var nextBtn = document.createElement('button'); nextBtn.type = 'button'; nextBtn.className = 'jalali-nav-btn'; nextBtn.textContent = '‹';
    var title = document.createElement('span');
    title.textContent = faDigits(state.jy) + ' ' + MONTH_NAMES[state.jm - 1];
    head.appendChild(prevBtn); head.appendChild(title); head.appendChild(nextBtn);
    mount.appendChild(head);

    var grid = document.createElement('div');
    grid.className = 'jalali-cal-grid';
    DOW_NAMES.forEach(function (d) {
      var el = document.createElement('div'); el.className = 'dow'; el.textContent = d; grid.appendChild(el);
    });
    var firstGreg = toGregorian(state.jy, state.jm, 1);
    var firstOffset = weekdaySaturdayFirst(firstGreg.gy, firstGreg.gm, firstGreg.gd);
    var i;
    for (i = 0; i < firstOffset; i++) { grid.appendChild(document.createElement('span')); }
    var today = window.PetyarJalali.todayJalaali();
    var len = monthLength(state.jy, state.jm);
    for (var d = 1; d <= len; d++) {
      (function (day) {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.textContent = faDigits(day);
        if (today.jy === state.jy && today.jm === state.jm && today.jd === day) btn.className = 'today';
        if (state.selected && state.selected.jy === state.jy && state.selected.jm === state.jm && state.selected.jd === day) {
          btn.classList.add('selected');
        }
        btn.addEventListener('click', function () { onPick({ jy: state.jy, jm: state.jm, jd: day }); });
        grid.appendChild(btn);
      })(d);
    }
    mount.appendChild(grid);

    function shift(months) {
      var jm = state.jm + months;
      while (jm > 12) { jm -= 12; state.jy++; }
      while (jm < 1) { jm += 12; state.jy--; }
      state.jm = jm;
      buildCalendar(mount, state, onPick);
    }
    prevBtn.addEventListener('click', function () { shift(-1); });
    nextBtn.addEventListener('click', function () { shift(1); });
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-jalali-picker]').forEach(function (wrap) {
      // Convention: wrap contains input.jalali-input (text, Jalali) + input.jalali-gregorian (hidden ISO) + div.jalali-calendar
      var input = wrap.querySelector('.jalali-input');
      var hidden = wrap.querySelector('.jalali-gregorian');
      var cal = wrap.querySelector('.jalali-calendar');
      if (!input || !cal) return;
      function currentState() {
        var fromText = parseJalaliText(input.value);
        if (fromText) return { jy: fromText.jy, jm: fromText.jm, jd: fromText.jd, selected: fromText };
        if (hidden && hidden.value) {
          var p = hidden.value.split('-');
          if (p.length === 3) {
            var j = toJalaali(Number(p[0]), Number(p[1]), Number(p[2]));
            return { jy: j.jy, jm: j.jm, jd: j.jd, selected: j };
          }
        }
        var t = window.PetyarJalali.todayJalaali();
        return { jy: t.jy, jm: t.jm, jd: t.jd, selected: null };
      }
      function pick(j) {
        input.value = faDigits(j.jy + '/' + pad(j.jm) + '/' + pad(j.jd));
        if (hidden) hidden.value = window.PetyarJalali.gregorianFromJalali(j.jy, j.jm, j.jd);
        cal.hidden = true;
        input.dispatchEvent(new Event('change', { bubbles: true }));
      }
      input.addEventListener('focus', function () {
        var st = currentState();
        cal.hidden = false;
        buildCalendar(cal, st, pick);
      });
      input.addEventListener('blur', function () {
        // Sync hidden from typed Jalali text (allow a tick for calendar clicks).
        setTimeout(function () {
          var parsed = parseJalaliText(input.value);
          if (!parsed) { cal.hidden = true; return; }
          if (hidden) hidden.value = window.PetyarJalali.gregorianFromJalali(parsed.jy, parsed.jm, parsed.jd);
          input.value = faDigits(parsed.jy + '/' + pad(parsed.jm) + '/' + pad(parsed.jd));
          cal.hidden = true;
        }, 180);
      });
    });
  });
})();
