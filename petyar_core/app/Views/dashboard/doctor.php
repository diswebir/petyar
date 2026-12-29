<div class="stats-grid">
  <div class="stat-card"><div class="num"><?= fa_digits((string)count($todayList)) ?></div><div class="label">نوبت امروز من</div></div>
  <div class="stat-card"><div class="num"><?= fa_digits((string)($customersCount ?? 0)) ?></div><div class="label">مشتری در دسترس من</div></div>
  <div class="stat-card"><div class="num"><?= fa_digits((string)($petsCount ?? 0)) ?></div><div class="label">حیوان بیماران من</div></div>
</div>
<section class="card">
  <div class="card-head"><h2>برنامه امروز</h2><a class="btn btn-sm btn-primary" href="<?= e(url('/doctor/appointments/create')) ?>">ثبت نوبت جدید</a></div>
  <?php if (!$todayList): ?><p class="empty">امروز نوبتی ندارید.</p><?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>ساعت</th><th>حیوان</th><th>مشتری</th><th>خدمت</th><th>وضعیت</th></tr></thead>
    <tbody>
    <?php foreach ($todayList as $a): ?>
      <tr>
        <td><?= e(fa_digits(substr(utc_to_local($a['starts_at']) ?? '', 11, 5))) ?></td>
        <td><a href="<?= e(url('/doctor/pets/' . $a['pet_id'])) ?>"><?= e($a['pet_name']) ?></a></td>
        <td><?= e($a['customer_name']) ?></td><td><?= e($a['service_title']) ?></td>
        <td><span class="badge badge-<?= e($a['status']) ?>"><?= e(['pending'=>'در انتظار تأیید','confirmed'=>'تأییدشده','completed'=>'انجام‌شده','cancelled'=>'لغوشده'][$a['status']] ?? $a['status']) ?></span></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</section>
<section class="card">
  <h3>نوبت‌های پیش رو</h3>
  <?php if (!$upcoming): ?><p class="empty">نوبت پیش‌رویی نیست.</p><?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>تاریخ</th><th>ساعت</th><th>حیوان</th><th>مشتری</th><th>وضعیت</th></tr></thead>
    <tbody>
    <?php foreach ($upcoming as $a): ?>
      <tr><td><?= e(fa_date($a['appointment_date'])) ?></td><td><?= e(fa_digits(substr(utc_to_local($a['starts_at']) ?? '', 11, 5))) ?></td><td><?= e($a['pet_name']) ?></td><td><?= e($a['customer_name']) ?></td><td><span class="badge badge-<?= e($a['status']) ?>"><?= e($a['status']) ?></span></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</section>
