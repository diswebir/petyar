<?php
/** @var list<array> $logs */ /** @var int $total */ /** @var int $page */ /** @var int $perPage */
/** @var array $filters */ /** @var list<array> $auditLogs */ /** @var array $health */
$healthLabels = [
    'database' => 'اتصال دیتابیس', 'php' => 'نسخه PHP',
    'ext_pdo_mysql' => 'افزونه pdo_mysql', 'ext_mbstring' => 'افزونه mbstring', 'ext_openssl' => 'افزونه openssl',
    'ext_zip' => 'افزونه zip', 'ext_gd' => 'افزونه gd', 'ext_fileinfo' => 'افزونه fileinfo',
    'last_backup' => 'آخرین بکاپ موفق', 'cron_heartbeat' => 'ضربان Cron (۱۵ دقیقه اخیر)',
];
$channelLabels = ['auth' => 'احراز هویت', 'activity' => 'فعالیت', 'booking' => 'رزرو', 'medical' => 'پزشکی', 'backup' => 'بکاپ', 'system' => 'سامانه'];
?>
<h1 class="page-title">لاگ‌ها و سلامت سامانه</h1>

<div class="card">
  <h2 class="section-title">سلامت سامانه</h2>
  <div class="table-wrap" style="border:0;box-shadow:none"><table class="table">
    <thead><tr><th>بررسی</th><th>وضعیت</th><th>جزئیات</th></tr></thead>
    <tbody>
    <?php foreach ($health as $key => $check): ?>
      <tr>
        <td><?= e($healthLabels[$key] ?? $key) ?></td>
        <td><?= !empty($check['ok']) ? '<span class="badge badge-success">سالم</span>' : '<span class="badge badge-danger">مشکل</span>' ?></td>
        <td dir="ltr" style="text-align:left"><?= e((string)($check['detail'] ?? '')) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody></table></div>
  <p class="hint">Cron هر ۵ دقیقه در cPanel: <code dir="ltr">ea-php83 /home/USER/petyar_core/scripts/cron.php</code></p>
</div>

<form method="get" class="filter-bar">
  <label class="field"><span>کانال</span>
    <select name="channel"><option value="">همه</option>
    <?php foreach ($channelLabels as $k => $l): ?><option value="<?= e($k) ?>" <?= (($filters['channel'] ?? '') === $k) ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?>
    </select></label>
  <label class="field"><span>ماژول</span><input type="text" name="module" value="<?= e($filters['module'] ?? '') ?>"></label>
  <label class="field"><span>وضعیت</span><input type="text" name="status" value="<?= e($filters['status'] ?? '') ?>" placeholder="success / failed"></label>
  <label class="field"><span>سطح</span><input type="text" name="level" value="<?= e($filters['level'] ?? '') ?>" placeholder="info / warning / error"></label>
  <?= jalali_picker('date_from', ($filters['date_from'] ?? '') !== '' ? $filters['date_from'] : null, 'از تاریخ') ?>
  <?= jalali_picker('date_to', ($filters['date_to'] ?? '') !== '' ? $filters['date_to'] : null, 'تا تاریخ') ?>
  <label class="field search-box"><span>جستجو</span><input type="text" name="search" value="<?= e($filters['search'] ?? '') ?>"></label>
  <button class="btn btn-primary" type="submit">اعمال</button>
  <a class="btn btn-secondary" href="/admin/logs">حذف فیلتر</a>
  <a class="btn btn-secondary" href="/admin/logs/export?<?= e(http_build_query(array_filter($filters, static fn($v) => $v !== '' && $v !== null))) ?>">خروجی CSV</a>
</form>

<div class="table-wrap">
<table class="table">
  <thead><tr><th>زمان</th><th>کانال</th><th>ماژول</th><th>عملیات</th><th>وضعیت / سطح</th><th>کاربر</th><th>پیام</th></tr></thead>
  <tbody>
  <?php if ($logs === []): ?><tr><td colspan="7" class="empty">لاگی یافت نشد.</td></tr><?php endif; ?>
  <?php foreach ($logs as $l): ?>
    <tr>
      <td><?= jalali($l['created_at'] ?? null, 'Y/m/d H:i:s') ?></td>
      <td><?= e($channelLabels[$l['channel']] ?? $l['channel']) ?></td>
      <td><?= e($l['module'] ?? '') ?></td>
      <td><code><?= e($l['action'] ?? '') ?></code></td>
      <td><?= e($l['status'] ?? '') ?> / <?= e($l['level'] ?? '') ?></td>
      <td><?= e($l['actor_role'] ?? '') ?><?= !empty($l['actor_name']) ? ' — ' . e($l['actor_name']) : '' ?></td>
      <td><?= e($l['message'] ?? '') ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?= pagination_html($page, $perPage, $total, '/admin/logs') ?>

<div class="card mt-3">
  <h2 class="section-title">لاگ حسابرسی تغییرات مهم (۵۰ مورد اخیر)</h2>
  <?php if ($auditLogs === []): ?>
    <p class="empty">رکوردی ثبت نشده است.</p>
  <?php else: ?>
    <ul class="list-plain">
    <?php foreach ($auditLogs as $a): ?>
      <li><code><?= e($a['event'] ?? '') ?></code> — <?= e($a['auditable_type'] ?? '') ?> #<?= fa_digits($a['auditable_id'] ?? '') ?> <small class="muted">— <?= jalali($a['created_at'] ?? null, 'Y/m/d H:i') ?> — <?= e($a['actor_role'] ?? '') ?></small></li>
    <?php endforeach; ?>
    </ul>
  <?php endif; ?>
  <p class="hint">لاگ‌های فعالیت ۹۰ روز و حسابرسی ۳۶۵ روز نگه‌داری می‌شوند (پاک‌سازی خودکار با Cron).</p>
</div>
