<section class="card">
  <div class="card-head"><h2><?= e($item['full_name']) ?></h2><a class="btn btn-sm" href="<?= e(url('/admin/customers/' . $item['id'] . '/edit')) ?>">ویرایش مشتری</a></div>
  <dl class="detail-grid">
    <div><dt>موبایل</dt><dd dir="ltr"><?= e($item['mobile'] ?? '—') ?></dd></div>
    <div><dt>نام کاربری</dt><dd dir="ltr"><?= e($item['username'] ?? '—') ?></dd></div>
    <div><dt>ایمیل</dt><dd><?= e($item['email'] ?? '—') ?></dd></div>
    <div><dt>وضعیت</dt><dd><span class="badge badge-<?= e($item['status']) ?>"><?= $item['status'] === 'active' ? 'فعال' : 'غیرفعال' ?></span></dd></div>
    <div><dt>عضویت</dt><dd><?= e(fa_date(substr((string)$item['created_at'], 0, 10))) ?></dd></div>
  </dl>
</section>
<section class="card">
  <div class="card-head"><h3>حیوانات این مشتری</h3><a class="btn btn-sm btn-primary" href="<?= e(url('/admin/pets/create')) ?>">ثبت حیوان جدید</a></div>
  <?php if (!$pets): ?><p class="empty">حیوانی ثبت نشده است.</p><?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>نام</th><th>نوع / نژاد</th><th>بیمه</th><th>وضعیت</th></tr></thead>
    <tbody>
    <?php foreach ($pets as $p): ?>
      <tr><td><a href="<?= e(url('/admin/pets/' . $p['id'])) ?>"><?= e($p['name']) ?></a></td><td><?= e(trim(($p['type_name'] ?? '') . ' ' . ($p['breed_name'] ?? $p['breed_custom'] ?? ''))) ?></td><td><?= e($p['insurance_company'] ?? '—') ?> <?= $p['insurance_expiry_date'] ? '(' . e(fa_date($p['insurance_expiry_date'])) . ')' : '' ?></td><td><span class="badge badge-<?= e($p['status']) ?>"><?= $p['status'] === 'visited' ? 'ویزیت شده' : 'ویزیت نشده' ?></span></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</section>
<section class="card">
  <h3>آخرین نوبت‌ها</h3>
  <?php if (!$appointments): ?><p class="empty">نوبتی ثبت نشده است.</p><?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>تاریخ</th><th>حیوان</th><th>پزشک</th><th>خدمت</th><th>وضعیت</th></tr></thead>
    <tbody>
    <?php foreach ($appointments as $a): ?>
      <tr><td><?= e(fa_date($a['appointment_date'])) ?></td><td><?= e($a['pet_name']) ?></td><td><?= e($a['doctor_name']) ?></td><td><?= e($a['service_title']) ?></td><td><span class="badge badge-<?= e($a['status']) ?>"><?= e($a['status']) ?></span></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</section>
