<?php /** @var list<array> $series */ ?>
<?php
$path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
$base = str_contains($path, '/doctor/') ? '/doctor/recurring' : '/admin/recurring';
$typeLabels = ['weekly' => 'هفتگی', 'every_n_weeks' => 'هر چند هفته', 'monthly_jalali' => 'ماهانه (جلالی)', 'every_n_months_jalali' => 'هر چند ماه (جلالی)', 'yearly_jalali' => 'سالانه (جلالی)', 'custom_days' => 'روزهای مشخص'];
$modeLabels = ['confirmed_booking' => 'رزرو قطعی', 'reminder_only' => 'فقط یادآوری'];
?>
<h1 class="page-title">رزروهای دوره‌ای</h1>
<div class="table-wrap">
<table class="table">
  <thead><tr><th>مشتری / حیوان</th><th>پزشک</th><th>الگو</th><th>ساعت ترجیحی</th><th>از تاریخ</th><th>وضعیت</th><th>عملیات</th></tr></thead>
  <tbody>
  <?php if ($series === []): ?><tr><td colspan="7" class="empty">سری دوره‌ای فعالی وجود ندارد.</td></tr><?php endif; ?>
  <?php foreach ($series as $s): ?>
    <tr>
      <td><?= e(($s['customer_first_name'] ?? '') . ' ' . ($s['customer_last_name'] ?? '')) ?> / <?= e($s['pet_name'] ?? '') ?></td>
      <td>دکتر <?= e(($s['doctor_first_name'] ?? '') . ' ' . ($s['doctor_last_name'] ?? '')) ?></td>
      <td><?= e($typeLabels[$s['recurrence_type']] ?? $s['recurrence_type']) ?> — <?= e($modeLabels[$s['series_mode']] ?? $s['series_mode']) ?></td>
      <td><?= fa_digits(substr((string)($s['preferred_start_time'] ?? ''), 0, 5)) ?></td>
      <td><?= jalali((string)($s['start_date'] ?? ''), 'Y/m/d') ?></td>
      <td><?= ($s['status'] ?? '') === 'active' ? '<span class="badge badge-success">فعال</span>' : '<span class="badge">' . e($s['status'] ?? '') . '</span>' ?></td>
      <td>
        <?php if (($s['status'] ?? '') === 'active'): ?>
          <form method="post" action="<?= $base ?>/<?= (int)$s['id'] ?>/cancel" data-confirm="این سری دوره‌ای لغو شود؟ نوبت‌های آینده تاییدنشده آن نیز لغو می‌شوند.">
            <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
            <input type="text" name="reason" placeholder="دلیل (اختیاری)" style="border:1px solid var(--border);border-radius:9px;padding:.4rem .6rem;margin-inline-end:.4rem">
            <button class="btn btn-sm btn-danger" type="submit">لغو سری</button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<p class="hint">سری دوره‌ای از فرم ثبت نوبت (گزینه «تکرار هفتگی») یا فرم رزرو مشتری ایجاد می‌شود.</p>
