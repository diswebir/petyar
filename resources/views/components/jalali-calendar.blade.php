@props(['jy' => null, 'jm' => null])
@php
$nowJ = \App\Support\Jalali::fromGregorian((int) now()->format('Y'), (int) now()->format('n'), (int) now()->format('j'));
$jy = $jy ?? $nowJ[0]; $jm = $jm ?? $nowJ[1];
$months = ['فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور','مهر','آبان','آذر','دی','بهمن','اسفند'];
$daysInMonth = $jm <= 6 ? 31 : ($jm === 12 ? (\App\Support\Jalali::isLeapJalaliYear($jy) ? 30 : 29) : 30);
[$gy1, $gm1, $gd1] = \App\Support\Jalali::toGregorian($jy, $jm, 1);
$firstWeekday = ((int) date('w', mktime(0, 0, 0, $gm1, $gd1, $gy1)) + 1) % 7;
$prev = $jm === 1 ? [$jy - 1, 12] : [$jy, $jm - 1];
$next = $jm === 12 ? [$jy + 1, 1] : [$jy, $jm + 1];
@endphp
<div {{ $attributes }}>
<div class="actions" style="justify-content:space-between;margin-bottom:10px">
<a class="btn secondary small" href="?jy={{ $prev[0] }}&jm={{ $prev[1] }}">‹ ماه قبل</a>
<strong>{{ $months[$jm - 1] }} {{ \App\Support\Fa::digits($jy) }}</strong>
<a class="btn secondary small" href="?jy={{ $next[0] }}&jm={{ $next[1] }}">ماه بعد ›</a></div>
<table><thead><tr><th>شنبه</th><th>یکشنبه</th><th>دوشنبه</th><th>سه‌شنبه</th><th>چهارشنبه</th><th>پنجشنبه</th><th>جمعه</th></tr></thead><tbody>
<tr>@for($i = 0; $i < $firstWeekday; $i++)<td></td>@endfor
@for($d = 1; $d <= $daysInMonth; $d++)
<td>{{ \App\Support\Fa::digits($d) }}</td>
@if(($firstWeekday + $d) % 7 === 0 && $d < $daysInMonth)</tr><tr>@endif
@endfor</tr></tbody></table></div>
