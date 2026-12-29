<?php
$typeLabels = ['leave' => 'مرخصی پزشک', 'holiday' => 'تعطیل کلینیک', 'extra_shift' => 'شیفت اضافه'];
$isAdmin = current_role() === 'admin';
?>
<section class="card">
  <h2>برنامه کاری هفتگی — <?= e($doctor['full_name'] ?? '') ?></h2>
  <?php if (!$weekly): ?>
    <div class="notice-box">برای این پزشک هنوز برنامه هفتگی ثبت نشده است؛ تا وقتی برنامه ثبت شود، <strong>ساعات کاری کلینیک</strong> ملاک رزرو است.</div>
  <?php endif; ?>
  <form method="post" action="<?= e(url($manageUrl)) ?>" class="form-stack">
    <?= csrf_field() ?>
    <div class="table-wrap"><table>
      <thead><tr><th>روز هفته</th><th>فعال</th><th>ساعت شروع</th><th>ساعت پایان</th></tr></thead>
      <tbody>
      <?php foreach (($weekdayNames ?? []) as $wd => $dayName): $row = $weekly[$wd] ?? null; ?>
        <tr>
          <td><strong><?= e($dayName) ?></strong></td>
          <td><input type="checkbox" name="weekday_<?= $wd ?>_enabled" value="1" <?= $row ? 'checked' : '' ?> aria-label="فعال بودن <?= e($dayName) ?>"></td>
          <td><input type="time" name="weekday_<?= $wd ?>_start" dir="ltr" value="<?= e($row['start_time'] ?? '09:00') ?>"></td>
          <td><input type="time" name="weekday_<?= $wd ?>_end" dir="ltr" value="<?= e($row['end_time'] ?? '18:00') ?>"></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <p class="muted small">برنامه هفتگی با ساعات کاری کلینیک تلاقی داده می‌شود؛ یعنی رزرو فقط داخل هر دو بازه مجاز است. برای چند بازه در یک روز، از «شیفت اضافه» در تاریخ مشخص استفاده کنید.</p>
    <div class="row-actions"><button type="submit" class="btn btn-primary">ذخیره برنامه هفتگی</button></div>
  </form>
</section>

<section class="card">
  <h3>استثناهای پیش‌رو (مرخصی، تعطیلی کلینیک، شیفت اضافه)</h3>
  <?php if (!$exceptions): ?><p class="empty">استثنای پیش‌رویی ثبت نشده است.</p><?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>تاریخ</th><th>نوع</th><th>پزشک / دامنه</th><th>بازه</th><th>عنوان</th><th>اقدام</th></tr></thead>
    <tbody>
    <?php foreach ($exceptions as $ex): ?>
      <tr>
        <td><?= e(fa_date($ex['exception_date'])) ?></td>
        <td><span class="badge"><?= e($typeLabels[$ex['exception_type']] ?? $ex['exception_type']) ?></span></td>
        <td><?= e($ex['doctor_name'] ?? 'کلینیک (همه پزشکان)') ?></td>
        <td><?= !empty($ex['start_time']) ? e(fa_digits(substr((string)$ex['start_time'], 0, 5))) . ' تا ' . e(fa_digits(substr((string)$ex['end_time'], 0, 5))) : 'تمام‌روز' ?></td>
        <td><?= e($ex['title'] ?? '—') ?></td>
        <td>
          <form method="post" action="<?= e(url('/schedule-exceptions/' . $ex['id'] . '/delete')) ?>" data-confirm="این مورد از برنامه کاری حذف شود؟" class="inline-form">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-sm btn-danger">حذف</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>

  <h3 style="margin-top:20px">ثبت استثنای جدید</h3>
  <form method="post" action="<?= e(url('/schedule-exceptions')) ?>" class="form-stack">
    <?= csrf_field() ?>
    <div class="form-grid">
      <?php if ($isAdmin): ?>
      <label class="field">پزشک / دامنه
        <select name="doctor_user_id">
          <option value="">کلینیک — همه پزشکان (تعطیلی)</option>
          <?php foreach (($doctorsForException ?? []) as $d): ?>
            <option value="<?= (int)$d['id'] ?>" <?= ((int)$doctor['id'] === (int)$d['id']) ? 'selected' : '' ?>><?= e($d['full_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <?php endif; ?>
      <label class="field">نوع استثنا
        <select name="exception_type" required>
          <option value="leave">مرخصی پزشک</option>
          <?php if ($isAdmin): ?><option value="holiday">تعطیلی کلینیک (همه پزشکان)</option><?php endif; ?>
          <option value="extra_shift">شیفت اضافه (فقط این بازه)</option>
        </select>
      </label>
      <label class="field">تاریخ (شمسی) *<input type="text" name="exception_date_jalali" data-jalali dir="ltr" required placeholder="1405/10/15" value="<?= e(old('exception_date_jalali', \Jalali::toInputValue(today_local_date()))) ?>"></label>
      <label class="field checkbox-line"><input type="checkbox" name="all_day" value="1" checked> تمام‌روز (بدون ساعت شروع/پایان)</label>
      <label class="field">ساعت شروع<input type="time" name="start_time" dir="ltr"></label>
      <label class="field">ساعت پایان<input type="time" name="end_time" dir="ltr"></label>
      <label class="field">عنوان<input type="text" name="title" placeholder="مثلاً مرخصی تابستانی"></label>
      <label class="field">یادداشت<input type="text" name="notes"></label>
    </div>
    <div class="row-actions"><button type="submit" class="btn btn-primary">ثبت استثنا</button></div>
  </form>
</section>
