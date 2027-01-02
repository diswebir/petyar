<?php /** @var array $doctor */ /** @var int $assignedCount */ /** @var int $upcomingCount */ ?>
<div class="page-head">
  <h1 class="page-title">دکتر <?= e($doctor['first_name'] . ' ' . $doctor['last_name']) ?></h1>
  <span class="badge"><?= e($doctor['specialty']) ?></span>
  <span class="spacer"></span>
  <a class="btn btn-secondary" href="/admin/doctors/<?= (int)$doctor['id'] ?>/schedule">مدیریت شیفت و مرخصی</a>
  <?php if (empty($doctor['deleted_at'])): ?><a class="btn btn-secondary" href="/admin/doctors/<?= (int)$doctor['id'] ?>/edit">ویرایش</a><?php endif; ?>
  <a class="btn btn-ghost" href="/admin/doctors">بازگشت</a>
</div>
<div class="card">
  <dl class="detail-grid">
    <div><dt>کد پزشک</dt><dd><code><?= e($doctor['doctor_code'] ?? '') ?></code></dd></div>
    <div><dt>موبایل</dt><dd><?= fa_digits($doctor['mobile'] ?? '') ?></dd></div>
    <div><dt>ایمیل</dt><dd><?= e($doctor['email'] ?? '—') ?></dd></div>
    <div><dt>شماره مجوز</dt><dd><?= e($doctor['license_number'] ?? '—') ?></dd></div>
    <div><dt>مدت ویزیت پیش‌فرض</dt><dd><?= fa_digits($doctor['default_visit_duration_minutes'] ?? 30) ?> دقیقه</dd></div>
    <div><dt>فاصله استراحت</dt><dd><?= fa_digits($doctor['default_buffer_minutes'] ?? 10) ?> دقیقه</dd></div>
    <div><dt>مشتریان اختصاص‌یافته</dt><dd><?= fa_digits($assignedCount) ?> نفر</dd></div>
    <div><dt>نوبت‌های آینده</dt><dd><?= fa_digits($upcomingCount) ?></dd></div>
  </dl>
  <?php if (!empty($doctor['deleted_at'])): ?>
    <form method="post" action="/admin/doctors/<?= (int)$doctor['id'] ?>/restore"><input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>"><button class="btn btn-primary" type="submit">بازگردانی از آرشیو</button></form>
  <?php else: ?>
    <form method="post" action="/admin/doctors/<?= (int)$doctor['id'] ?>/archive" data-confirm="این پزشک آرشیو شود؟"><input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>"><button class="btn btn-danger" type="submit">آرشیو پزشک</button></form>
  <?php endif; ?>
</div>
