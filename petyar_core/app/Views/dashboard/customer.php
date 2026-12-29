<div class="grid-2">
  <section class="card">
    <div class="card-head"><h2>حیوانات من</h2><a class="btn btn-sm btn-primary" href="<?= e(url('/customer/pets/create')) ?>">ثبت حیوان جدید</a></div>
    <p class="muted small">حیوانات ویزیت‌نشده: <?= fa_digits((string)$unvisited) ?> از سقف <?= fa_digits((string)$maxUnvisited) ?></p>
    <?php if (!$pets): ?><p class="empty">هنوز حیوانی ثبت نکرده‌اید.</p><?php else: ?>
    <div class="table-wrap"><table>
      <thead><tr><th>نام</th><th>نوع / نژاد</th><th>وضعیت</th></tr></thead>
      <tbody>
      <?php foreach ($pets as $p): ?>
        <tr><td><a href="<?= e(url('/customer/pets/' . $p['id'])) ?>"><?= e($p['name']) ?></a></td><td><?= e(($p['type_name'] ?? '') . ' ' . ($p['breed_name'] ?? $p['breed_custom'] ?? '')) ?></td><td><span class="badge badge-<?= e($p['status']) ?>"><?= $p['status'] === 'visited' ? 'ویزیت شده' : 'ویزیت نشده' ?></span></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php endif; ?>
  </section>
  <section class="card">
    <div class="card-head"><h3>نوبت‌های پیش روی من</h3><a class="btn btn-sm btn-primary" href="<?= e(url('/customer/appointments/create')) ?>">رزرو نوبت</a></div>
    <?php if (!$upcoming): ?><p class="empty">نوبت پیش‌رویی ندارید.</p><?php else: ?>
    <div class="table-wrap"><table>
      <thead><tr><th>تاریخ</th><th>ساعت</th><th>حیوان</th><th>پزشک</th><th>وضعیت</th></tr></thead>
      <tbody>
      <?php foreach ($upcoming as $a): ?>
        <tr><td><?= e(fa_date($a['appointment_date'])) ?></td><td><?= e(fa_digits(substr(utc_to_local($a['starts_at']) ?? '', 11, 5))) ?></td><td><?= e($a['pet_name']) ?></td><td><?= e($a['doctor_name']) ?></td><td><span class="badge badge-<?= e($a['status']) ?>"><?= e(['pending'=>'در انتظار تأیید','confirmed'=>'تأییدشده','completed'=>'انجام‌شده','cancelled'=>'لغوشده'][$a['status']] ?? $a['status']) ?></span></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php endif; ?>
  </section>
</div>
