<?php
/** @var array $appointment */ /** @var list<array> $history */ /** @var array $statusLabels */ /** @var bool $isCustomerView */
$a = $appointment;
$roles = $authRoles ?? [];
$isAdmin = in_array('admin', $roles, true);
$isDoctor = in_array('doctor', $roles, true);
$base = $isCustomerView ? '/customer/appointments' : ($isDoctor ? '/doctor/appointments' : '/admin/appointments');
$can = static fn(string $slug): bool => !empty($authCan) && ($authCan)($slug);
$status = (string)$a['status'];
?>
<div class="page-head">
  <h1 class="page-title">جزئیات نوبت <code><?= e($a['appointment_code']) ?></code></h1>
  <?= status_badge($status, $statusLabels[$status] ?? null) ?>
  <?php if ((int)($a['is_reminder_only'] ?? 0) === 1): ?><span class="badge badge-info">فقط یادآوری</span><?php endif; ?>
  <span class="spacer"></span>
  <a class="btn btn-ghost" href="<?= $base ?>">بازگشت</a>
  <button type="button" class="btn btn-secondary no-print" onclick="window.print()">چاپ نوبت</button>
</div>

<div class="card">
  <dl class="detail-grid">
    <div><dt>تاریخ</dt><dd><?= jalali((string)$a['appointment_date'], 'Y/m/d') ?></dd></div>
    <div><dt>ساعت</dt><dd><?= fa_digits(substr((string)$a['start_time'], 0, 5)) ?> تا <?= fa_digits(substr((string)$a['end_time'], 0, 5)) ?> (بافر تا <?= fa_digits(substr((string)$a['blocked_until'] ?? '', 0, 5)) ?>)</dd></div>
    <div><dt>مشتری</dt><dd><?= e(($a['customer_first_name'] ?? '') . ' ' . ($a['customer_last_name'] ?? '')) ?> <small class="muted">(<?= e($a['customer_code'] ?? '') ?>)</small></dd></div>
    <div><dt>حیوان</dt><dd><a href="/pets/<?= (int)$a['pet_id'] ?>/medical"><?= e($a['pet_name'] ?? '') ?></a> <small class="muted">(<?= e($a['pet_code'] ?? '') ?>)</small></dd></div>
    <div><dt>پزشک</dt><dd>دکتر <?= e(($a['doctor_first_name'] ?? '') . ' ' . ($a['doctor_last_name'] ?? '')) ?> — <?= e($a['doctor_specialty'] ?? '') ?></dd></div>
    <div><dt>نوع مراجعه</dt><dd><?= e($a['visit_type_name'] ?? '') ?></dd></div>
    <div><dt>مدت ویزیت</dt><dd><?= fa_digits($a['duration_minutes'] ?? 0) ?> دقیقه + <?= fa_digits($a['buffer_minutes'] ?? 0) ?> دقیقه بافر</dd></div>
    <div><dt>منبع ثبت</dt><dd><?= e($a['source'] ?? '') ?></dd></div>
    <?php if (!empty($a['expires_at']) && $status === 'pending'): ?><div><dt>مهلت تأیید</dt><dd><?= jalali((string)$a['expires_at'], 'Y/m/d H:i') ?></dd></div><?php endif; ?>
  </dl>
  <?php if (!empty($a['customer_notes'])): ?><p><strong>یادداشت مشتری:</strong> <?= nl2br(e($a['customer_notes'])) ?></p><?php endif; ?>
  <?php if (!$isCustomerView && !empty($a['internal_notes'])): ?><p><strong>یادداشت داخلی:</strong> <?= nl2br(e($a['internal_notes'])) ?></p><?php endif; ?>
  <?php if (!empty($a['cancellation_reason'])): ?><p class="alert alert-warning">دلیل لغو/رد: <?= e($a['cancellation_reason']) ?></p><?php endif; ?>
</div>

<?php if (!$isCustomerView): ?>
<div class="card">
  <h2 class="section-title">عملیات</h2>
  <div class="actions">
    <?php if ($status === 'pending' && $can('appointments.approve')): ?>
      <form method="post" action="<?= $base ?>/<?= (int)$a['id'] ?>/confirm"><input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>"><button class="btn btn-primary" type="submit">تأیید نوبت</button></form>
      <form method="post" action="<?= $base ?>/<?= (int)$a['id'] ?>/reject" data-confirm="این نوبت رد شود؟"><input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>"><input type="text" name="reason" placeholder="دلیل رد (اختیاری)" style="border:1px solid var(--border);border-radius:9px;padding:.45rem .6rem;margin-inline-end:.4rem"><button class="btn btn-danger" type="submit">رد نوبت</button></form>
    <?php endif; ?>
    <?php if ($status === 'confirmed' && $can('appointments.approve')): ?>
      <form method="post" action="<?= $base ?>/<?= (int)$a['id'] ?>/start"><input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>"><button class="btn btn-primary" type="submit">شروع ویزیت</button></form>
    <?php endif; ?>
    <?php if (($status === 'confirmed' || $status === 'in_progress') && $can('appointments.complete')): ?>
      <a class="btn btn-primary" href="<?= $base ?>/<?= (int)$a['id'] ?>/complete">تکمیل ویزیت و ثبت پرونده</a>
    <?php endif; ?>
    <?php if (in_array($status, ['pending', 'confirmed', 'in_progress'], true) && $can('appointments.cancel')): ?>
      <form method="post" action="<?= $base ?>/<?= (int)$a['id'] ?>/cancel" data-confirm="این نوبت لغو شود؟"><input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>"><input type="text" name="reason" placeholder="دلیل لغو (اختیاری)" style="border:1px solid var(--border);border-radius:9px;padding:.45rem .6rem;margin-inline-end:.4rem"><button class="btn btn-danger" type="submit">لغو نوبت</button></form>
    <?php endif; ?>
    <?php if ($status === 'confirmed' && $can('appointments.mark_no_show')): ?>
      <form method="post" action="<?= $base ?>/<?= (int)$a['id'] ?>/no-show" data-confirm="عدم حضور مشتری ثبت شود؟"><input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>"><button class="btn btn-secondary" type="submit">ثبت عدم حضور</button></form>
    <?php endif; ?>
  </div>
  <?php if ($isAdmin && in_array($status, ['pending', 'confirmed'], true) && $can('appointments.edit')): ?>
  <h3 class="section-title" style="margin-top:1.25rem">تغییر زمان نوبت (مدیر)</h3>
  <form method="post" action="/admin/appointments/<?= (int)$a['id'] ?>/reschedule" data-slots-form data-confirm="زمان نوبت تغییر کند؟">
    <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
    <input type="hidden" name="doctor_id" value="<?= (int)$a['doctor_id'] ?>">
    <input type="hidden" name="visit_type_id" value="<?= (int)$a['visit_type_id'] ?>">
    <div class="form-grid">
      <?= jalali_picker('appointment_date', null, 'تاریخ جدید *', true) ?>
    </div>
    <div style="margin-top:.75rem">
      <strong>ساعت جدید *</strong>
      <div id="slotsBox" class="slots-box"><div class="slots-empty">پس از انتخاب تاریخ، زمان‌های آزاد بارگذاری می‌شوند.</div></div>
    </div>
    <div class="actions" style="margin-top:.75rem"><button class="btn btn-secondary" type="submit">تغییر زمان نوبت</button></div>
    <p class="hint">انتقال به اسلات پر ممکن نیست و نوبت قبلی دست‌نخورده می‌ماند؛ تغییر زمان در تاریخچه و اعلان‌ها ثبت می‌شود.</p>
  </form>
  <?php endif; ?>
  <p class="hint">عملیات حذف فیزیکی نوبت وجود ندارد؛ وضعیت از مسیر قانونی گردش‌کار تغییر می‌کند و در تاریخچه ثبت می‌شود.</p>
</div>
<?php else: ?>
<div class="card">
  <h2 class="section-title">عملیات</h2>
  <?php if (in_array($status, ['pending', 'confirmed'], true)): ?>
    <form method="post" action="/customer/appointments/<?= (int)$a['id'] ?>/cancel" data-confirm="این نوبت لغو شود؟">
      <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
      <input type="text" name="reason" placeholder="دلیل لغو (اختیاری)" style="border:1px solid var(--border);border-radius:9px;padding:.45rem .6rem;margin-inline-end:.4rem">
      <button class="btn btn-danger" type="submit">لغو نوبت</button>
    </form>
    <p class="hint">لغو تا مهلت مقرر کلینیک پیش از زمان نوبت امکان‌پذیر است.</p>
  <?php else: ?>
    <p class="muted">برای این نوبت در وضعیت فعلی عملیاتی در دسترس نیست.</p>
  <?php endif; ?>
</div>
<?php endif; ?>

<div class="card">
  <h2 class="section-title">تاریخچه وضعیت</h2>
  <?php if ($history === []): ?>
    <p class="empty">تاریخچه‌ای ثبت نشده است.</p>
  <?php else: ?>
    <ul class="list-plain">
    <?php foreach ($history as $h): ?>
      <li>
        <?= !empty($h['from_status']) ? (e($statusLabels[$h['from_status']] ?? $h['from_status']) . ' ← ') : '' ?>
        <strong><?= e($statusLabels[$h['to_status']] ?? $h['to_status']) ?></strong>
        <small class="muted">— <?= jalali($h['changed_at'] ?? null, 'Y/m/d H:i') ?> — توسط <?= e($h['changed_by_role'] ?? '') ?><?= !empty($h['reason']) ? ' — «' . e($h['reason']) . '»' : '' ?></small>
      </li>
    <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>
