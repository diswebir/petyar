<?php
$todayJ = \Jalali::fromGregorian(...array_map('intval', explode('-', today_local_date())));
$monthName = \Jalali::monthName($jm);
$base = '/' . ($role ?? 'admin') . '/calendar';
$dayBase = '/' . ($role ?? 'admin') . '/day';
?>
<section class="card">
  <div class="card-head">
    <a class="btn btn-sm btn-ghost" href="<?= e(url($base . '?jy=' . $prev[0] . '&jm=' . $prev[1])) ?>">‹ ماه قبل</a>
    <h2>تقویم <?= e($monthName) ?> <?= fa_digits((string)$jy) ?></h2>
    <a class="btn btn-sm btn-ghost" href="<?= e(url($base . '?jy=' . $next[0] . '&jm=' . $next[1])) ?>">ماه بعد ›</a>
  </div>
  <div class="table-wrap"><table class="calendar-table">
    <thead><tr><th>شنبه</th><th>یکشنبه</th><th>دوشنبه</th><th>سه‌شنبه</th><th>چهارشنبه</th><th>پنجشنبه</th><th>جمعه</th></tr></thead>
    <tbody>
    <?php foreach (($grid['weeks'] ?? []) as $week): ?>
      <tr>
      <?php foreach ($week as $d): ?>
        <?php if ($d === null): ?><td class="empty-cell"></td><?php else:
          [$gy, $gm, $gd] = \Jalali::toGregorian($jy, $jm, (int)$d);
          $greg = sprintf('%04d-%02d-%02d', $gy, $gm, $gd);
          $count = $counts[$greg] ?? 0;
          $isToday = ($jy === $todayJ[0] && $jm === $todayJ[1] && (int)$d === $todayJ[2]);
        ?>
          <td class="<?= $isToday ? 'today' : '' ?>">
            <a class="day-num" href="<?= e(url($dayBase . '?date=' . $greg)) ?>"><?= fa_digits((string)$d) ?></a>
            <?php if ($count > 0): ?><br><a class="count-badge" href="<?= e(url($dayBase . '?date=' . $greg)) ?>"><?= fa_digits((string)$count) ?> نوبت</a><?php endif; ?>
          </td>
        <?php endif; ?>
      <?php endforeach; ?>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <p class="muted small">روی هر روز کلیک کنید تا برنامه ساعتی آن روز را ببینید.</p>
</section>
