<?php /** @var list<array> $pets */ /** @var list<array> $upcoming */ /** @var array|null $assignedDoctor */ /** @var int $expiringInsurances */ /** @var int $maxUnvisited */ /** @var array $statusLabels */ ?>
<h1 class="page-title">داشبورد من</h1>
<?php if ($assignedDoctor): ?>
  <div class="alert alert-success">پزشک اختصاصی شما: <strong>دکتر <?= e(($assignedDoctor['first_name'] ?? '') . ' ' . ($assignedDoctor['last_name'] ?? '')) ?></strong> — <?= e($assignedDoctor['specialty'] ?? '') ?></div>
<?php else: ?>
  <div class="alert alert-warning">هنوز پزشک اختصاصی برای شما تعیین نشده است؛ می‌توانید از بخش رزرو نوبت، پزشک دلخواه را انتخاب کنید.</div>
<?php endif; ?>
<?php if ($expiringInsurances > 0): ?>
  <div class="alert alert-warning"><?= fa_digits($expiringInsurances) ?> بیمه حیوان شما در ۳۰ روز آینده منقضی می‌شود.</div>
<?php endif; ?>

<div class="stats-grid">
  <div class="stat"><div class="num"><?= fa_digits(count($pets)) ?></div><div class="lbl">حیوان من</div></div>
  <div class="stat"><div class="num"><?= fa_digits($maxUnvisited) ?></div><div class="lbl">سقف حیوان ویزیت‌نشده هم‌زمان</div></div>
</div>

<div class="page-head">
  <h2 class="page-title" style="font-size:1.1rem">حیوانات من</h2>
  <span class="spacer"></span>
  <a class="btn btn-primary btn-sm" href="/customer/pets/create">+ افزودن حیوان</a>
  <a class="btn btn-secondary btn-sm" href="/customer/book">رزرو نوبت</a>
</div>
<?php if ($pets === []): ?>
  <p class="empty">هنوز حیوانی ثبت نشده است. ابتدا حیوان خود را اضافه کنید.</p>
<?php else: ?>
<div class="table-wrap mb-3"><table class="table">
  <thead><tr><th>نام</th><th>کد</th><th>وضعیت ویزیت</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($pets as $p): ?>
    <tr><td><?= e($p['name']) ?></td><td><code><?= e($p['pet_code']) ?></code></td>
    <td><?= ($p['visit_status'] ?? '') === 'visited' ? '<span class="badge badge-success">ویزیت‌شده</span>' : '<span class="badge badge-warning">ویزیت‌نشده</span>' ?></td>
    <td><a class="btn btn-sm btn-secondary" href="/customer/pets/<?= (int)$p['id'] ?>">پرونده و سوابق</a></td></tr>
  <?php endforeach; ?>
  </tbody></table></div>
<?php endif; ?>

<h2 class="section-title">نوبت‌های پیش رو</h2>
<?php if ($upcoming === []): ?>
  <p class="empty">نوبت آینده‌ای ندارید.</p>
<?php else: ?>
<div class="table-wrap"><table class="table">
  <thead><tr><th>تاریخ</th><th>ساعت</th><th>حیوان</th><th>پزشک</th><th>وضعیت</th></tr></thead>
  <tbody>
  <?php foreach ($upcoming as $a): ?>
    <tr>
      <td><a href="/customer/appointments/<?= (int)$a['id'] ?>"><?= jalali((string)$a['appointment_date'], 'Y/m/d') ?></a></td>
      <td><?= fa_digits(substr((string)$a['start_time'], 0, 5)) ?></td>
      <td><?= e($a['pet_name'] ?? '') ?></td>
      <td>دکتر <?= e(($a['doctor_first_name'] ?? '') . ' ' . ($a['doctor_last_name'] ?? '')) ?></td>
      <td><?= status_badge((string)$a['status'], $statusLabels[$a['status']] ?? null) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody></table></div>
<?php endif; ?>
