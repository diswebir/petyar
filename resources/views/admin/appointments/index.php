<?php
/** @var list<array> $appointments */ /** @var int $total */ /** @var int $page */ /** @var int $perPage */
/** @var array $filters */ /** @var array $statusLabels */ /** @var list<array> $doctors */
$path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
$base = str_contains($path, '/doctor/') ? '/doctor/appointments' : '/admin/appointments';
$isAdminList = $base === '/admin/appointments';
?>
<div class="page-head">
  <h1 class="page-title"><?= $isAdminList ? 'همه نوبت‌ها' : 'نوبت‌های من' ?></h1>
  <span class="spacer"></span>
  <a class="btn btn-primary" href="<?= $base ?>/create">+ نوبت جدید</a>
  <?php if ($isAdminList): ?><a class="btn btn-secondary" href="<?= $base ?>?export=csv">خروجی CSV</a><?php endif; ?>
</div>

<form method="get" class="filter-bar">
  <label class="field"><span>وضعیت</span>
    <select name="status"><option value="">همه</option>
      <?php foreach ($statusLabels as $k => $label): ?><option value="<?= e($k) ?>" <?= (($filters['status'] ?? '') === $k) ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
    </select></label>
  <?php if ($isAdminList && !empty($doctors)): ?>
  <label class="field"><span>پزشک</span>
    <select name="doctor_id"><option value="">همه</option>
      <?php foreach ($doctors as $d): ?><option value="<?= (int)$d['id'] ?>" <?= ((string)($filters['doctor_id'] ?? '') === (string)$d['id']) ? 'selected' : '' ?>><?= e(($d['first_name'] ?? '') . ' ' . ($d['last_name'] ?? '')) ?></option><?php endforeach; ?>
    </select></label>
  <?php endif; ?>
  <?= jalali_picker('date_from', ($filters['date_from'] ?? '') !== '' ? $filters['date_from'] : null, 'از تاریخ') ?>
  <?= jalali_picker('date_to', ($filters['date_to'] ?? '') !== '' ? $filters['date_to'] : null, 'تا تاریخ') ?>
  <label class="field search-box"><span>جستجو</span><input type="text" name="search" value="<?= e($filters['search'] ?? '') ?>" placeholder="کد نوبت، حیوان یا مشتری…"></label>
  <button class="btn btn-primary" type="submit">اعمال</button>
  <a class="btn btn-secondary" href="<?= $base ?>">حذف فیلتر</a>
</form>

<div class="table-wrap">
<table class="table">
  <thead><tr><th>کد نوبت</th><th>تاریخ و ساعت</th><th>مشتری / حیوان</th><th>پزشک</th><th>نوع مراجعه</th><th>وضعیت</th><th>عملیات</th></tr></thead>
  <tbody>
  <?php if ($appointments === []): ?><tr><td colspan="7" class="empty">نوبتی یافت نشد.</td></tr><?php endif; ?>
  <?php foreach ($appointments as $a): ?>
    <tr>
      <td><code><?= e($a['appointment_code']) ?></code></td>
      <td><?= jalali((string)$a['appointment_date'], 'Y/m/d') ?> — <?= fa_digits(substr((string)$a['start_time'], 0, 5)) ?></td>
      <td><?= e(($a['customer_first_name'] ?? '') . ' ' . ($a['customer_last_name'] ?? '')) ?> / <?= e($a['pet_name'] ?? '') ?></td>
      <td><?= e(($a['doctor_first_name'] ?? '') . ' ' . ($a['doctor_last_name'] ?? '')) ?></td>
      <td><?= e($a['visit_type_name'] ?? '') ?><?= ((int)($a['is_reminder_only'] ?? 0) === 1) ? ' <span class="badge badge-info">یادآوری</span>' : '' ?></td>
      <td><?= status_badge((string)$a['status'], $statusLabels[$a['status']] ?? null) ?></td>
      <td><a class="btn btn-sm btn-secondary" href="<?= $base ?>/<?= (int)$a['id'] ?>">جزئیات</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?= pagination_html($page, $perPage, $total, $base) ?>
