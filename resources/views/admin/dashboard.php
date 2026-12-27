<?php /** @var array $stats */ /** @var list<array> $todayAppointments */ /** @var array $statusLabels */ ?>
<h1 class="page-title">داشبورد مدیریت</h1>
<div class="stats-grid">
  <div class="stat"><div class="num"><?= fa_digits($stats['customers']) ?></div><div class="lbl">مشتری فعال</div></div>
  <div class="stat"><div class="num"><?= fa_digits($stats['pets']) ?></div><div class="lbl">حیوان ثبت‌شده</div></div>
  <div class="stat"><div class="num"><?= fa_digits($stats['unvisitedPets']) ?></div><div class="lbl">حیوان ویزیت‌نشده</div></div>
  <div class="stat"><div class="num"><?= fa_digits($stats['doctors']) ?></div><div class="lbl">پزشک</div></div>
  <div class="stat"><div class="num"><?= fa_digits($stats['todayAppointments']) ?></div><div class="lbl">نوبت امروز</div></div>
  <div class="stat"><div class="num"><?= fa_digits($stats['pending']) ?></div><div class="lbl">در انتظار تأیید</div></div>
  <div class="stat"><div class="num"><?= fa_digits($stats['expiringInsurances']) ?></div><div class="lbl">بیمه رو به انقضا (۳۰ روز)</div></div>
</div>

<div class="card">
  <h2 class="section-title">نوبت‌های امروز</h2>
  <?php if ($todayAppointments === []): ?>
    <p class="empty">برای امروز نوبتی ثبت نشده است.</p>
  <?php else: ?>
    <div class="table-wrap" style="border:0;box-shadow:none">
    <table class="table">
      <thead><tr><th>ساعت</th><th>مشتری</th><th>حیوان</th><th>پزشک</th><th>نوع مراجعه</th><th>وضعیت</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($todayAppointments as $a): ?>
        <tr>
          <td><?= fa_digits(substr((string)$a['start_time'], 0, 5)) ?></td>
          <td><?= e(($a['customer_first_name'] ?? '') . ' ' . ($a['customer_last_name'] ?? '')) ?></td>
          <td><?= e($a['pet_name'] ?? '') ?></td>
          <td><?= e(($a['doctor_first_name'] ?? '') . ' ' . ($a['doctor_last_name'] ?? '')) ?></td>
          <td><?= e($a['visit_type_name'] ?? '') ?></td>
          <td><?= status_badge((string)$a['status'], $statusLabels[$a['status']] ?? null) ?></td>
          <td><a class="btn btn-sm btn-secondary" href="/admin/appointments/<?= (int)$a['id'] ?>">مشاهده</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  <?php endif; ?>
</div>

<div class="actions">
  <a class="btn btn-primary" href="/admin/appointments/create">ثبت نوبت جدید</a>
  <a class="btn btn-secondary" href="/admin/customers/create">مشتری جدید</a>
  <a class="btn btn-secondary" href="/admin/calendar">تقویم نوبت‌ها</a>
</div>
