<?php
/** @var array|null $doctor */ /** @var list<array> $schedules */ /** @var list<array> $leaves */ /** @var list<array> $clinicSchedules */
$days = [0 => 'شنبه', 1 => 'یک‌شنبه', 2 => 'دوشنبه', 3 => 'سه‌شنبه', 4 => 'چهارشنبه', 5 => 'پنج‌شنبه', 6 => 'جمعه'];
?>
<h1 class="page-title">برنامه و مرخصی من</h1>

<?php if (!empty($clinicSchedules)): ?>
<div class="card">
  <h2 class="section-title">ساعات کاری کلینیک</h2>
  <ul class="list-plain">
  <?php foreach ($clinicSchedules as $s): ?>
    <li><?= e($days[(int)$s['day_of_week']] ?? '') ?> — <?= fa_digits(substr((string)$s['start_time'], 0, 5)) ?> تا <?= fa_digits(substr((string)$s['end_time'], 0, 5)) ?><?= !empty($s['shift_label']) ? ' (' . e($s['shift_label']) . ')' : '' ?></li>
  <?php endforeach; ?>
  </ul>
</div>
<?php endif; ?>

<div class="card">
  <h2 class="section-title">شیفت‌های هفتگی من</h2>
  <form method="post" action="/doctor/schedule" class="form-grid mb-3">
    <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
    <label class="field"><span>روز هفته</span>
      <select name="day_of_week" required><?php foreach ($days as $v => $l): ?><option value="<?= $v ?>"><?= e($l) ?></option><?php endforeach; ?></select></label>
    <label class="field"><span>عنوان شیفت</span><input type="text" name="shift_label"></label>
    <label class="field"><span>شروع</span><input type="time" name="start_time" required></label>
    <label class="field"><span>پایان</span><input type="time" name="end_time" required></label>
    <label class="field"><span>شروع استراحت</span><input type="time" name="break_start_time"></label>
    <label class="field"><span>پایان استراحت</span><input type="time" name="break_end_time"></label>
    <label class="field checkbox-field"><input type="checkbox" name="is_active" value="1" checked> فعال</label>
    <button class="btn btn-primary" type="submit">افزودن شیفت</button>
  </form>
  <?php if ($schedules === []): ?>
    <p class="empty">شیفتی ثبت نشده است.</p>
  <?php else: ?>
    <div class="table-wrap" style="border:0;box-shadow:none"><table class="table">
      <thead><tr><th>روز</th><th>شیفت</th><th>ساعت کاری</th><th>استراحت</th><th>تأیید</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($schedules as $s): ?>
        <tr>
          <td><?= e($days[(int)$s['day_of_week']] ?? '') ?></td><td><?= e($s['shift_label'] ?? '') ?></td>
          <td><?= fa_digits(substr((string)$s['start_time'], 0, 5)) ?> تا <?= fa_digits(substr((string)$s['end_time'], 0, 5)) ?></td>
          <td><?= !empty($s['break_start_time']) ? fa_digits(substr((string)$s['break_start_time'], 0, 5)) . ' تا ' . fa_digits(substr((string)($s['break_end_time'] ?? ''), 0, 5)) : '—' ?></td>
          <td><?= ($s['approval_status'] ?? '') === 'approved' ? '<span class="badge badge-success">تأییدشده</span>' : '<span class="badge badge-warning">در انتظار تأیید مدیریت</span>' ?></td>
          <td><form method="post" action="/doctor/schedule/<?= (int)$s['id'] ?>/delete" data-confirm="این شیفت حذف شود؟"><input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>"><button class="btn btn-sm btn-danger" type="submit">حذف</button></form></td>
        </tr>
      <?php endforeach; ?>
      </tbody></table></div>
  <?php endif; ?>
</div>

<div class="card">
  <h2 class="section-title">ثبت مرخصی / استثنا</h2>
  <form method="post" action="/doctor/leaves" class="form-grid mb-3">
    <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
    <?= jalali_picker('start_date', null, 'از تاریخ *', true) ?>
    <?= jalali_picker('end_date', null, 'تا تاریخ *', true) ?>
    <label class="field"><span>نوع</span>
      <select name="exception_type"><option value="leave">مرخصی</option><option value="day_off">روز تعطیل</option><option value="special_hours">ساعات ویژه</option></select></label>
    <label class="field"><span>شروع (ساعات ویژه)</span><input type="time" name="start_time"></label>
    <label class="field"><span>پایان</span><input type="time" name="end_time"></label>
    <label class="field"><span>دلیل</span><input type="text" name="reason"></label>
    <button class="btn btn-primary" type="submit">ثبت مرخصی</button>
  </form>
  <?php if ($leaves === []): ?>
    <p class="empty">مرخصی ثبت‌شده‌ای ندارید.</p>
  <?php else: ?>
    <ul class="list-plain">
    <?php foreach ($leaves as $l): ?>
      <li style="display:flex;justify-content:space-between;gap:1rem;align-items:center">
        <span><strong><?= jalali((string)$l['start_date'], 'Y/m/d') ?> تا <?= jalali((string)$l['end_date'], 'Y/m/d') ?></strong> — <?= e($l['exception_type'] ?? '') ?> <?= !empty($l['reason']) ? '— ' . e($l['reason']) : '' ?> <?= ($l['approval_status'] ?? '') === 'approved' ? '<span class="badge badge-success">تأییدشده</span>' : '<span class="badge badge-warning">در انتظار</span>' ?></span>
        <form method="post" action="/doctor/leaves/<?= (int)$l['id'] ?>/delete" data-confirm="این مرخصی حذف شود؟"><input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>"><button class="btn btn-sm btn-ghost" type="submit">حذف</button></form>
      </li>
    <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>
