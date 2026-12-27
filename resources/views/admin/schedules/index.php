<?php
/** @var list<array> $clinicSchedules */ /** @var list<array> $holidays */ /** @var list<array> $visitTypes */ /** @var list<array> $doctors */
$days = [0 => 'شنبه', 1 => 'یک‌شنبه', 2 => 'دوشنبه', 3 => 'سه‌شنبه', 4 => 'چهارشنبه', 5 => 'پنج‌شنبه', 6 => 'جمعه'];
$dayOptions = static function (?int $selected = null) use ($days): string {
    $h = '';
    foreach ($days as $v => $label) {
        $h .= '<option value="' . $v . '"' . ($selected === $v ? ' selected' : '') . '>' . e($label) . '</option>';
    }
    return $h;
};
?>
<h1 class="page-title">ساعات کاری و تنظیمات زمان‌بندی</h1>

<div class="card">
  <h2 class="section-title">ساعات کاری کلینیک</h2>
  <form method="post" action="/admin/schedules/clinic" class="form-grid mb-3">
    <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
    <label class="field"><span>روز هفته</span><select name="day_of_week" required><?= $dayOptions() ?></select></label>
    <label class="field"><span>عنوان شیفت</span><input type="text" name="shift_label" placeholder="صبح"></label>
    <label class="field"><span>شروع</span><input type="time" name="start_time" required></label>
    <label class="field"><span>پایان</span><input type="time" name="end_time" required></label>
    <label class="field checkbox-field"><input type="checkbox" name="is_active" value="1" checked> فعال</label>
    <button class="btn btn-primary" type="submit">افزودن ساعت کلینیک</button>
  </form>
  <?php if ($clinicSchedules === []): ?>
    <p class="empty">ساعت کاری ثبت نشده است.</p>
  <?php else: ?>
    <div class="table-wrap" style="border:0;box-shadow:none"><table class="table">
      <thead><tr><th>روز</th><th>شیفت</th><th>از</th><th>تا</th><th>وضعیت</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($clinicSchedules as $s): ?>
        <tr>
          <td><?= e($days[(int)$s['day_of_week']] ?? $s['day_of_week']) ?></td><td><?= e($s['shift_label'] ?? '') ?></td>
          <td><?= fa_digits(substr((string)$s['start_time'], 0, 5)) ?></td><td><?= fa_digits(substr((string)$s['end_time'], 0, 5)) ?></td>
          <td><?= ((int)($s['is_active'] ?? 1) === 1) ? '<span class="badge badge-success">فعال</span>' : '<span class="badge">غیرفعال</span>' ?></td>
          <td><span class="actions">
            <form method="post" action="/admin/schedules/clinic/<?= (int)$s['id'] ?>/update" class="actions">
              <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
              <select name="day_of_week" style="border:1px solid var(--border);border-radius:8px;padding:.3rem"><?= $dayOptions((int)$s['day_of_week']) ?></select>
              <input type="time" name="start_time" value="<?= e(substr((string)$s['start_time'], 0, 5)) ?>" required style="border:1px solid var(--border);border-radius:8px;padding:.3rem">
              <input type="time" name="end_time" value="<?= e(substr((string)$s['end_time'], 0, 5)) ?>" required style="border:1px solid var(--border);border-radius:8px;padding:.3rem">
              <label class="checkbox-field" style="font-size:.85rem"><input type="checkbox" name="is_active" value="1" <?= ((int)($s['is_active'] ?? 1) === 1) ? 'checked' : '' ?>> فعال</label>
              <button class="btn btn-sm btn-secondary" type="submit">ذخیره</button>
            </form>
            <form method="post" action="/admin/schedules/clinic/<?= (int)$s['id'] ?>/delete" data-confirm="این ساعت کاری حذف شود؟">
              <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>"><button class="btn btn-sm btn-danger" type="submit">حذف</button>
            </form>
          </span></td>
        </tr>
      <?php endforeach; ?>
      </tbody></table></div>
  <?php endif; ?>
</div>

<div class="card">
  <h2 class="section-title">تعطیلات و استثناهای کلینیک</h2>
  <form method="post" action="/admin/schedules/holidays" class="form-grid mb-3">
    <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
    <?= jalali_picker('exception_date', null, 'تاریخ *', true) ?>
    <label class="field"><span>نوع</span>
      <select name="exception_type">
        <option value="closed">تعطیل کامل</option>
        <option value="special_hours">ساعات ویژه</option>
      </select></label>
    <label class="field"><span>عنوان *</span><input type="text" name="title" required placeholder="تعطیلی عید سعید فطر"></label>
    <label class="field"><span>شروع (برای ساعات ویژه)</span><input type="time" name="start_time"></label>
    <label class="field"><span>پایان</span><input type="time" name="end_time"></label>
    <label class="field form-grid-span"><span>یادداشت</span><input type="text" name="notes"></label>
    <button class="btn btn-primary" type="submit">ثبت تعطیلی/استثنا</button>
  </form>
  <?php if ($holidays === []): ?>
    <p class="empty">استثنایی ثبت نشده است.</p>
  <?php else: ?>
    <ul class="list-plain">
    <?php foreach ($holidays as $h): ?>
      <li style="display:flex;justify-content:space-between;gap:1rem;align-items:center">
        <span><strong><?= jalali((string)$h['exception_date'], 'Y/m/d') ?></strong> — <?= e($h['title']) ?> <span class="badge"><?= ($h['exception_type'] ?? '') === 'closed' ? 'تعطیل' : 'ساعات ویژه ' . fa_digits(substr((string)($h['start_time'] ?? ''), 0, 5)) . ' تا ' . fa_digits(substr((string)($h['end_time'] ?? ''), 0, 5)) ?></span></span>
        <form method="post" action="/admin/schedules/holidays/<?= (int)$h['id'] ?>/delete" data-confirm="این مورد حذف شود؟"><input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>"><button class="btn btn-sm btn-ghost" type="submit">حذف</button></form>
      </li>
    <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>

<div class="card">
  <h2 class="section-title">انواع مراجعه</h2>
  <form method="post" action="/admin/schedules/visit-types" class="form-grid mb-3">
    <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
    <label class="field"><span>نام *</span><input type="text" name="name_fa" required></label>
    <label class="field"><span>مدت ویزیت (دقیقه، خالی=پیش‌فرض پزشک)</span><input type="number" name="duration_override_minutes" min="1"></label>
    <label class="field"><span>بافر (دقیقه، خالی=پیش‌فرض پزشک)</span><input type="number" name="buffer_override_minutes" min="0"></label>
    <label class="field"><span>رنگ</span><input type="color" name="color" value="#0284C7"></label>
    <label class="field"><span>ترتیب</span><input type="number" name="sort_order" value="0"></label>
    <label class="field checkbox-field"><input type="checkbox" name="is_clinical" value="1" checked> بالینی</label>
    <label class="field checkbox-field"><input type="checkbox" name="allow_customer_booking" value="1" checked> قابل رزرو توسط مشتری</label>
    <label class="field checkbox-field"><input type="checkbox" name="is_active" value="1" checked> فعال</label>
    <button class="btn btn-primary" type="submit">افزودن نوع مراجعه</button>
  </form>
  <?php if ($visitTypes === []): ?>
    <p class="empty">نوع مراجعه‌ای ثبت نشده است.</p>
  <?php else: ?>
    <div class="table-wrap" style="border:0;box-shadow:none"><table class="table">
      <thead><tr><th>نام</th><th>مدت / بافر</th><th>نوع</th><th>رزرو مشتری</th><th>وضعیت</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($visitTypes as $vt): ?>
        <tr>
          <td><span style="display:inline-block;width:12px;height:12px;border-radius:3px;background:<?= e($vt['color'] ?? '#0284C7') ?>;vertical-align:middle"></span> <?= e($vt['name_fa']) ?></td>
          <td><?= !empty($vt['duration_override_minutes']) ? fa_digits($vt['duration_override_minutes']) . ' دقیقه' : 'پیش‌فرض پزشک' ?><?= !empty($vt['buffer_override_minutes']) ? ' + ' . fa_digits($vt['buffer_override_minutes']) . ' بافر' : '' ?></td>
          <td><?= ((int)($vt['is_clinical'] ?? 1) === 1) ? 'بالینی' : 'غیربالینی' ?></td>
          <td><?= ((int)($vt['allow_customer_booking'] ?? 0) === 1) ? '<span class="badge badge-success">مجاز</span>' : '<span class="badge">فقط پنل تیم</span>' ?></td>
          <td><?= ((int)($vt['is_active'] ?? 1) === 1) ? '<span class="badge badge-success">فعال</span>' : '<span class="badge badge-danger">غیرفعال</span>' ?></td>
          <td><form method="post" action="/admin/schedules/visit-types/<?= (int)$vt['id'] ?>/delete" data-confirm="این نوع مراجعه حذف شود؟"><input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>"><button class="btn btn-sm btn-danger" type="submit">حذف</button></form></td>
        </tr>
      <?php endforeach; ?>
      </tbody></table></div>
  <?php endif; ?>
</div>

<div class="card">
  <h2 class="section-title">برنامه پزشکان</h2>
  <p class="hint">برای افزودن شیفت یا مرخصی یک پزشک، او را انتخاب کنید:</p>
  <div class="actions">
    <?php foreach ($doctors as $d): ?>
      <a class="btn btn-secondary" href="/admin/doctors/<?= (int)$d['id'] ?>/schedule">دکتر <?= e(($d['first_name'] ?? '') . ' ' . ($d['last_name'] ?? '')) ?> — <?= e($d['specialty'] ?? '') ?></a>
    <?php endforeach; ?>
    <?php if ($doctors === []): ?><span class="muted">پزشکی ثبت نشده است.</span><?php endif; ?>
  </div>
</div>
