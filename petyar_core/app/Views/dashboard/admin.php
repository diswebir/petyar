<?php if (!empty($schemaOutdated)): ?>
<div class="alert alert-warning">
  نسخه دیتابیس شما (<span dir="ltr"><?= e($schemaVersion ?: '—') ?></span>) با نسخه سامانه هماهنگ نیست.
  برای فعال‌شدن قابلیت‌های جدید (برنامه کاری پزشکان، مرخصی و رزرو دوره‌ای)، دیتابیس را به‌روزرسانی کنید:
  <form method="post" action="<?= e(url('/admin/system/migrate')) ?>" class="inline-form" data-confirm="مایگریشن دیتابیس اجرا شود؟ (افزایشی و بدون حذف داده است)">
    <?= csrf_field() ?>
    <button type="submit" class="btn btn-sm btn-primary">به‌روزرسانی دیتابیس</button>
  </form>
</div>
<?php endif; ?>
<div class="stats-grid">
  <div class="stat-card"><div class="num"><?= fa_digits((string)($stats['customers'] ?? 0)) ?></div><div class="label">مشتری</div></div>
  <div class="stat-card"><div class="num"><?= fa_digits((string)($stats['doctors'] ?? 0)) ?></div><div class="label">پزشک</div></div>
  <div class="stat-card"><div class="num"><?= fa_digits((string)($stats['pets'] ?? 0)) ?></div><div class="label">حیوان ثبت‌شده</div></div>
  <div class="stat-card"><div class="num"><?= fa_digits((string)($stats['today_appointments'] ?? 0)) ?></div><div class="label">نوبت امروز</div></div>
  <div class="stat-card"><div class="num"><?= fa_digits((string)($stats['pending'] ?? 0)) ?></div><div class="label">نوبت در انتظار تأیید</div></div>
  <div class="stat-card"><div class="num"><?= fa_digits((string)($stats['unvisited_pets'] ?? 0)) ?></div><div class="label">حیوان ویزیت‌نشده</div></div>
</div>

<div class="grid-2">
  <section class="card">
    <div class="card-head"><h2>نوبت‌های امروز</h2><a class="btn btn-sm" href="<?= e(url('/admin/appointments')) ?>">همه نوبت‌ها</a></div>
    <?php if (!$todayList): ?><p class="empty">برای امروز نوبتی ثبت نشده است.</p><?php else: ?>
    <div class="table-wrap"><table>
      <thead><tr><th>ساعت</th><th>حیوان</th><th>مشتری</th><th>پزشک</th><th>وضعیت</th></tr></thead>
      <tbody>
      <?php foreach ($todayList as $a): ?>
        <tr>
          <td><?= e(fa_digits(substr(utc_to_local($a['starts_at']) ?? '', 11, 5))) ?></td>
          <td><?= e($a['pet_name']) ?></td><td><?= e($a['customer_name']) ?></td><td><?= e($a['doctor_name']) ?></td>
          <td><span class="badge badge-<?= e($a['status']) ?>"><?= e(['pending'=>'در انتظار تأیید','confirmed'=>'تأییدشده','completed'=>'انجام‌شده','cancelled'=>'لغوشده','no_show'=>'عدم مراجعه'][$a['status']] ?? $a['status']) ?></span></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php endif; ?>
  </section>

  <section class="card">
    <div class="card-head"><h3>نوبت‌های در انتظار تأیید</h3><a class="btn btn-sm btn-primary" href="<?= e(url('/admin/appointments/create')) ?>">ثبت نوبت جدید</a></div>
    <?php if (!$upcomingPending): ?><p class="empty">نوبت در انتظار تأییدی نیست.</p><?php else: ?>
    <div class="table-wrap"><table>
      <thead><tr><th>تاریخ</th><th>حیوان</th><th>مشتری</th><th>پزشک</th></tr></thead>
      <tbody>
      <?php foreach ($upcomingPending as $a): ?>
        <tr><td><?= e(fa_date($a['appointment_date'])) ?></td><td><?= e($a['pet_name']) ?></td><td><?= e($a['customer_name']) ?></td><td><?= e($a['doctor_name']) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php endif; ?>
  </section>
</div>

<?php if (!empty($expiringInsurance)): ?>
<section class="card">
  <h3>⚠ بیمه‌های در آستانه انقضا (۳۰ روز آینده)</h3>
  <div class="table-wrap"><table>
    <thead><tr><th>حیوان</th><th>صاحب</th><th>شرکت بیمه</th><th>تاریخ انقضا</th></tr></thead>
    <tbody>
    <?php foreach ($expiringInsurance as $p): ?>
      <tr><td><a href="<?= e(url('/admin/pets/' . $p['id'])) ?>"><?= e($p['name']) ?></a></td><td><?= e($p['owner_name']) ?></td><td><?= e($p['insurance_company'] ?? '—') ?></td><td><?= e(fa_date($p['insurance_expiry_date'])) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</section>
<?php endif; ?>
