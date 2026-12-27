<?php
/** @var list<array> $rows */ /** @var array $filters */ /** @var array $statusCounts */ /** @var array $statusLabels */ /** @var list<array> $doctors */
$isDoctorMode = false;
$path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
if (str_contains($path, '/doctor/')) { $isDoctorMode = true; }
?>
<h1 class="page-title"><?= $isDoctorMode ? 'گزارش عملکرد من' : 'گزارش نوبت‌ها' ?></h1>

<div class="stats-grid">
  <?php foreach ($statusLabels as $k => $label): if (!isset($statusCounts[$k])) continue; ?>
    <div class="stat"><div class="num"><?= fa_digits($statusCounts[$k]) ?></div><div class="lbl"><?= e($label) ?></div></div>
  <?php endforeach; ?>
</div>

<form method="get" class="filter-bar" action="<?= $isDoctorMode ? '/doctor/reports' : '/admin/reports' ?>">
  <label class="field"><span>وضعیت</span>
    <select name="status"><option value="">همه</option>
    <?php foreach ($statusLabels as $k => $label): ?><option value="<?= e($k) ?>" <?= (($filters['status'] ?? '') === $k) ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
    </select></label>
  <?php if (!$isDoctorMode && !empty($doctors)): ?>
  <label class="field"><span>پزشک</span>
    <select name="doctor_id"><option value="">همه</option>
    <?php foreach ($doctors as $d): ?><option value="<?= (int)$d['id'] ?>" <?= ((string)($filters['doctor_id'] ?? '') === (string)$d['id']) ? 'selected' : '' ?>><?= e(($d['first_name'] ?? '') . ' ' . ($d['last_name'] ?? '')) ?></option><?php endforeach; ?>
    </select></label>
  <?php endif; ?>
  <?= jalali_picker('date_from', ($filters['date_from'] ?? '') !== '' ? $filters['date_from'] : null, 'از تاریخ') ?>
  <?= jalali_picker('date_to', ($filters['date_to'] ?? '') !== '' ? $filters['date_to'] : null, 'تا تاریخ') ?>
  <button class="btn btn-primary" type="submit">تهیه گزارش</button>
  <a class="btn btn-secondary" href="<?= $isDoctorMode ? '/doctor/reports/export' : '/admin/reports/export' ?>?<?= e(http_build_query(array_filter($filters, static fn($v) => $v !== '' && $v !== null))) ?>">خروجی CSV</a>
  <a class="btn btn-secondary" href="<?= $isDoctorMode ? '/doctor/reports/export' : '/admin/reports/export' ?>?<?= e(http_build_query(array_merge(array_filter($filters, static fn($v) => $v !== '' && $v !== null), ['format' => 'xlsx']))) ?>">خروجی Excel</a>
  <button type="button" class="btn btn-secondary no-print" onclick="window.print()">چاپ گزارش</button>
</form>

<div class="table-wrap">
<table class="table">
  <thead><tr><th>کد نوبت</th><th>تاریخ</th><th>ساعت</th><th>مشتری</th><th>حیوان</th><th>پزشک</th><th>نوع مراجعه</th><th>منبع</th><th>وضعیت</th></tr></thead>
  <tbody>
  <?php if ($rows === []): ?><tr><td colspan="9" class="empty">داده‌ای یافت نشد.</td></tr><?php endif; ?>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><code><?= e($r['appointment_code']) ?></code></td>
      <td><?= jalali((string)$r['appointment_date'], 'Y/m/d') ?></td>
      <td><?= fa_digits(substr((string)$r['start_time'], 0, 5)) ?></td>
      <td><?= e(($r['customer_first_name'] ?? '') . ' ' . ($r['customer_last_name'] ?? '')) ?></td>
      <td><?= e($r['pet_name'] ?? '') ?></td>
      <td><?= e(($r['doctor_first_name'] ?? '') . ' ' . ($r['doctor_last_name'] ?? '')) ?></td>
      <td><?= e($r['visit_type_name'] ?? '') ?></td>
      <td><?= e($r['source'] ?? '') ?></td>
      <td><?= status_badge((string)$r['status'], $statusLabels[$r['status']] ?? null) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<p class="hint">نمایش حداکثر ۲۰۰ ردیف اخیر؛ خروجی CSV تا ۵۰۰۰ ردیف صادر می‌شود.</p>
