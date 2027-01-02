<?php /** @var list<array> $appointments */ /** @var int $total */ /** @var int $page */ /** @var int $perPage */ /** @var array $statusLabels */ ?>
<div class="page-head">
  <h1 class="page-title">نوبت‌های من</h1>
  <span class="spacer"></span>
  <a class="btn btn-primary" href="/customer/book">+ رزرو نوبت</a>
</div>
<form method="get" class="filter-bar">
  <label class="field"><span>وضعیت</span>
    <select name="status"><option value="">همه</option>
    <?php foreach ($statusLabels as $k => $label): ?><option value="<?= e($k) ?>" <?= (($_GET['status'] ?? '') === $k) ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
    </select></label>
  <button class="btn btn-primary" type="submit">نمایش</button>
  <a class="btn btn-secondary" href="/customer/appointments">همه</a>
</form>
<?php if ($appointments === []): ?>
  <p class="empty">نوبتی یافت نشد.</p>
<?php else: ?>
<div class="table-wrap"><table class="table">
  <thead><tr><th>تاریخ و ساعت</th><th>حیوان</th><th>پزشک</th><th>نوع مراجعه</th><th>وضعیت</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($appointments as $a): ?>
    <tr>
      <td><?= jalali((string)$a['appointment_date'], 'Y/m/d') ?> — <?= fa_digits(substr((string)$a['start_time'], 0, 5)) ?></td>
      <td><?= e($a['pet_name'] ?? '') ?></td>
      <td>دکتر <?= e(($a['doctor_first_name'] ?? '') . ' ' . ($a['doctor_last_name'] ?? '')) ?></td>
      <td><?= e($a['visit_type_name'] ?? '') ?></td>
      <td><?= status_badge((string)$a['status'], $statusLabels[$a['status']] ?? null) ?></td>
      <td><a class="btn btn-sm btn-secondary" href="/customer/appointments/<?= (int)$a['id'] ?>">جزئیات</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody></table></div>
<?php endif; ?>
<?= pagination_html($page, $perPage, $total, '/customer/appointments') ?>
