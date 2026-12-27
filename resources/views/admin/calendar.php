<?php
/** @var int $jy */ /** @var int $jm */ /** @var string $monthName */ /** @var int $monthLength */
/** @var array $counts */ /** @var array $prev */ /** @var array $next */ /** @var array $todayJalali */
/** @var list<array> $doctors */ /** @var int|null $selectedDoctorId */ /** @var int $firstWeekday */
$path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
$base = str_contains($path, '/doctor/') ? '/doctor/calendar' : '/admin/calendar';
$dow = ['شنبه', 'یک‌شنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنج‌شنبه', 'جمعه'];
?>
<div class="page-head">
  <h1 class="page-title"><?= str_contains($path, '/doctor/') ? 'تقویم من' : 'تقویم نوبت‌ها' ?></h1>
  <span class="spacer"></span>
  <?php if (!empty($doctors)): ?>
  <form method="get" class="actions">
    <input type="hidden" name="jy" value="<?= (int)$jy ?>"><input type="hidden" name="jm" value="<?= (int)$jm ?>">
    <select name="doctor_id" style="border:1px solid var(--border);border-radius:9px;padding:.45rem .6rem;font-family:inherit">
      <option value="">همه پزشکان</option>
      <?php foreach ($doctors as $d): ?><option value="<?= (int)$d['id'] ?>" <?= ($selectedDoctorId === (int)$d['id']) ? 'selected' : '' ?>><?= e(($d['first_name'] ?? '') . ' ' . ($d['last_name'] ?? '')) ?></option><?php endforeach; ?>
    </select>
    <button class="btn btn-secondary btn-sm" type="submit">نمایش</button>
  </form>
  <?php endif; ?>
</div>

<div class="month-nav">
  <a class="btn btn-secondary btn-sm" href="<?= $base ?>?jy=<?= (int)$prev['jy'] ?>&jm=<?= (int)$prev['jm'] ?><?= $selectedDoctorId ? '&doctor_id=' . (int)$selectedDoctorId : '' ?>">‹ ماه قبل</a>
  <span class="mtitle"><?= fa_digits($jy) ?> <?= e($monthName) ?></span>
  <a class="btn btn-secondary btn-sm" href="<?= $base ?>?jy=<?= (int)$next['jy'] ?>&jm=<?= (int)$next['jm'] ?><?= $selectedDoctorId ? '&doctor_id=' . (int)$selectedDoctorId : '' ?>">ماه بعد ›</a>
</div>

<div class="month-grid">
  <?php foreach ($dow as $d): ?><div class="dow"><?= e($d) ?></div><?php endforeach; ?>
  <?php for ($i = 0; $i < $firstWeekday; $i++): ?><div class="month-day empty"></div><?php endfor; ?>
  <?php for ($day = 1; $day <= $monthLength; $day++): $greg = \App\Core\Jalali::jalaliToGregorianString($jy, $jm, $day); $count = (int)($counts[$greg] ?? 0); $isToday = ((int)$todayJalali['jy'] === $jy && (int)$todayJalali['jm'] === $jm && (int)$todayJalali['jd'] === $day); ?>
    <div class="month-day<?= $isToday ? ' today' : '' ?>">
      <span class="dnum"><?= fa_digits($day) ?></span>
      <?php if ($count > 0): ?>
        <span class="cnt"><span class="badge badge-primary"><?= fa_digits($count) ?> نوبت</span></span>
      <?php endif; ?>
    </div>
  <?php endfor; ?>
</div>
<p class="hint">برای مشاهده جزئیات یک روز، از فهرست نوبت‌ها با فیلتر تاریخ استفاده کنید.</p>
