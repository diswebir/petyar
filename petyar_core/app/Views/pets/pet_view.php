<?php
$role = current_role();
$back = $role === 'admin' ? '/admin/pets' : ($role === 'doctor' ? '/doctor/pets' : '/customer/pets');
$statusLabel = ($pet['status'] ?? '') === 'visited' ? 'ویزیت شده' : 'ویزیت نشده';
?>
<section class="card">
  <div class="card-head">
    <h2>🐾 <?= e($pet['name']) ?> <span class="badge badge-<?= e($pet['status']) ?>"><?= $statusLabel ?></span></h2>
    <div class="row-actions">
      <?php if ($role === 'admin'): ?><a class="btn btn-sm" href="<?= e(url('/admin/pets/' . $pet['id'] . '/edit')) ?>">ویرایش</a><?php endif; ?>
      <?php if ($role === 'customer'): ?><a class="btn btn-sm" href="<?= e(url('/customer/pets/' . $pet['id'] . '/edit')) ?>">ویرایش</a><?php endif; ?>
      <a class="btn btn-sm btn-ghost" href="<?= e(url($back)) ?>">بازگشت به فهرست</a>
    </div>
  </div>
  <?php if (!empty($pet['photo_path'])): ?>
    <p><img class="pet-photo" src="<?= e(url('/pets/' . $pet['id'] . '/photo')) ?>" alt="<?= e($pet['name']) ?>"></p>
  <?php endif; ?>
  <dl class="detail-grid">
    <div><dt>صاحب</dt><dd><?= e($pet['owner_name'] ?? '') ?> <span class="muted" dir="ltr"><?= e($pet['owner_mobile'] ?? '') ?></span></dd></div>
    <div><dt>نوع / نژاد</dt><dd><?= e(trim(($pet['type_name'] ?? '') . ' ' . ($pet['breed_name'] ?? $pet['breed_custom'] ?? '')) ?: '—') ?></dd></div>
    <div><dt>جنسیت</dt><dd><?= e(['male'=>'نر','female'=>'ماده','unknown'=>'نامشخص'][$pet['gender'] ?? ''] ?? '—') ?></dd></div>
    <div><dt>تاریخ تولد</dt><dd><?= $pet['birth_date'] ? e(fa_date($pet['birth_date'])) : '—' ?></dd></div>
    <div><dt>رنگ / وزن</dt><dd><?= e($pet['color'] ?? '—') ?> <?= !empty($pet['weight_kg']) ? '— ' . e(fa_digits((string)$pet['weight_kg'])) . ' کیلو' : '' ?></dd></div>
    <div><dt>پزشک اختصاصی</dt><dd><?= e($pet['doctor_name'] ?? '—') ?></dd></div>
    <div><dt>بیمه</dt><dd><?= e($pet['insurance_company'] ?? '—') ?> <?= $pet['insurance_policy_no'] ? '(' . e($pet['insurance_policy_no']) . ')' : '' ?></dd></div>
    <div><dt>انقضای بیمه</dt><dd><?= $pet['insurance_expiry_date'] ? e(fa_date($pet['insurance_expiry_date'])) : '—' ?></dd></div>
  </dl>
  <?php if ($role !== 'customer' && !empty($pet['notes_admin'])): ?>
    <div class="notice-box" style="margin-top:12px"><strong>یادداشت مدیریتی:</strong> <?= nl2br(e($pet['notes_admin'])) ?></div>
  <?php endif; ?>
</section>

<?php if (!empty($canAddMedical)): ?>
<section class="card">
  <h3>ثبت ویزیت جدید (پرونده پزشکی — قابل ویرایش نیست)</h3>
  <form method="post" action="<?= e(url('/pets/' . $pet['id'] . '/medical-visits')) ?>" class="form-stack">
    <?= csrf_field() ?>
    <div class="form-grid">
      <?php if ($role === 'admin'): ?>
      <label class="field">پزشک ویزیت‌کننده *
        <select name="doctor_id" required>
          <option value="">— انتخاب پزشک —</option>
          <?php foreach (($doctors ?? []) as $d): ?>
            <option value="<?= (int)$d['id'] ?>" <?= old('doctor_id') === (string)$d['id'] ? 'selected' : '' ?>><?= e($d['full_name']) ?> (<?= e($d['specialty'] ?? '') ?>)</option>
          <?php endforeach; ?>
        </select>
      </label>
      <?php endif; ?>
      <label class="field">تاریخ ویزیت (شمسی)<input type="text" name="visit_date_jalali" data-jalali dir="ltr" required value="<?= e(old('visit_date_jalali', \Jalali::toInputValue(today_local_date()))) ?>"></label>
      <label class="field">ساعت ویزیت<input type="time" name="visit_time" dir="ltr" value="<?= e(old('visit_time', date('H:i'))) ?>"></label>
      <label class="field span-2">شکایت / علت مراجعه<textarea name="chief_complaint"><?= e(old('chief_complaint')) ?></textarea></label>
      <label class="field">تشخیص / بیماری<textarea name="diagnosis"><?= e(old('diagnosis')) ?></textarea></label>
      <label class="field">درمان و تجویز<textarea name="treatment"><?= e(old('treatment')) ?></textarea></label>
      <label class="field span-2">یادداشت ویزیت<textarea name="notes"><?= e(old('notes')) ?></textarea></label>
    </div>
    <button type="submit" class="btn btn-primary">ثبت ویزیت در پرونده</button>
  </form>
  <hr>
  <h3>آپلود مدرک پزشکی (PDF / تصویر — خصوصی)</h3>
  <form method="post" action="<?= e(url('/pets/' . $pet['id'] . '/medical-documents')) ?>" enctype="multipart/form-data" class="form-stack">
    <?= csrf_field() ?>
    <div class="form-grid">
      <label class="field">عنوان مدرک<input type="text" name="title" placeholder="مثلاً نتیجه آزمایش خون"></label>
      <label class="field">فایل (حداکثر ۵ مگابایت)<input type="file" name="document" required accept=".pdf,image/jpeg,image/png,image/webp"></label>
    </div>
    <button type="submit" class="btn">آپلود مدرک</button>
  </form>
</section>
<?php endif; ?>

<section class="card">
  <h3>تاریخچه ویزیت‌ها</h3>
  <?php if (!$visits): ?><p class="empty">هنوز ویزیتی برای این حیوان ثبت نشده است.</p><?php else: ?>
  <div class="timeline">
    <?php foreach ($visits as $v): ?>
    <div class="timeline-item">
      <div class="when"><?= e(fa_datetime($v['visited_at'])) ?> — دکتر <?= e($v['doctor_name']) ?></div>
      <?php if (!empty($v['chief_complaint'])): ?><div><strong>علت مراجعه:</strong> <?= nl2br(e($v['chief_complaint'])) ?></div><?php endif; ?>
      <?php if (!empty($v['diagnosis'])): ?><div><strong>تشخیص:</strong> <?= nl2br(e($v['diagnosis'])) ?></div><?php endif; ?>
      <?php if (!empty($v['treatment'])): ?><div><strong>درمان:</strong> <?= nl2br(e($v['treatment'])) ?></div><?php endif; ?>
      <?php if (!empty($v['notes'])): ?><div class="muted"><?= nl2br(e($v['notes'])) ?></div><?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>

<section class="card">
  <h3>مدارک خصوصی</h3>
  <?php if (!$documents): ?><p class="empty">مدرکی ثبت نشده است.</p><?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>عنوان</th><th>نوع</th><th>حجم</th><th>تاریخ ثبت</th><th>اقدام</th></tr></thead>
    <tbody>
    <?php foreach ($documents as $d): ?>
      <tr>
        <td><?= e($d['title'] ?: 'مدرک پزشکی') ?></td><td><?= e($d['mime_type'] ?? '—') ?></td>
        <td><?= !empty($d['file_size']) ? e(fa_digits(number_format((int)($d['file_size'] / 1024), 0))) . ' KB' : '—' ?></td>
        <td><?= e(fa_datetime($d['created_at'])) ?></td>
        <td><a class="btn btn-sm btn-ghost" href="<?= e(url('/pets/' . $pet['id'] . '/documents/' . $d['id'] . '/download')) ?>">دانلود</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</section>
