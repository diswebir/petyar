<?php /** @var array $stats */ /** @var list<array> $todayAppointments */ /** @var list<array> $upcoming */ /** @var array $statusLabels */ ?>
<h1 class="page-title">داشبورد پزشک</h1>
<div class="stats-grid">
  <div class="stat"><div class="num"><?= fa_digits($stats['today']) ?></div><div class="lbl">نوبت امروز</div></div>
  <div class="stat"><div class="num"><?= fa_digits($stats['pending']) ?></div><div class="lbl">در انتظار تأیید</div></div>
  <div class="stat"><div class="num"><?= fa_digits($stats['assignedCustomers']) ?></div><div class="lbl">مشتری اختصاص‌یافته</div></div>
  <div class="stat"><div class="num"><?= fa_digits($stats['completedMonth']) ?></div><div class="lbl">ویزیت تکمیل‌شده این ماه</div></div>
</div>

<div class="card">
  <h2 class="section-title">نوبت‌های امروز</h2>
  <?php if ($todayAppointments === []): ?>
    <p class="empty">برای امروز نوبتی ندارید.</p>
  <?php else: ?>
    <div class="table-wrap" style="border:0;box-shadow:none"><table class="table">
      <thead><tr><th>ساعت</th><th>مشتری / حیوان</th><th>نوع مراجعه</th><th>وضعیت</th><th>عملیات</th></tr></thead>
      <tbody>
      <?php foreach ($todayAppointments as $a): ?>
        <tr>
          <td><?= fa_digits(substr((string)$a['start_time'], 0, 5)) ?></td>
          <td><?= e(($a['customer_first_name'] ?? '') . ' ' . ($a['customer_last_name'] ?? '')) ?> / <?= e($a['pet_name'] ?? '') ?></td>
          <td><?= e($a['visit_type_name'] ?? '') ?></td>
          <td><?= status_badge((string)$a['status'], $statusLabels[$a['status']] ?? null) ?></td>
          <td><a class="btn btn-sm btn-secondary" href="/doctor/appointments/<?= (int)$a['id'] ?>">جزئیات</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody></table></div>
  <?php endif; ?>
</div>

<div class="card">
  <h2 class="section-title">نوبت‌های تأییدشده آینده</h2>
  <?php if ($upcoming === []): ?>
    <p class="empty">نوبت تأییدشده آینده‌ای ندارید.</p>
  <?php else: ?>
    <ul class="list-plain">
    <?php foreach ($upcoming as $a): ?>
      <li><a href="/doctor/appointments/<?= (int)$a['id'] ?>"><?= jalali((string)$a['appointment_date'], 'Y/m/d') ?> ساعت <?= fa_digits(substr((string)$a['start_time'], 0, 5)) ?> — <?= e($a['pet_name'] ?? '') ?> (<?= e(($a['customer_first_name'] ?? '') . ' ' . ($a['customer_last_name'] ?? '')) ?>)</a></li>
    <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>
