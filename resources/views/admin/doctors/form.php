<?php /** @var array|null $doctor */ /** @var array $oldInput */ $isEdit = $doctor !== null; $val = static fn(string $k) => e(old_value($oldInput, $k, (string)($doctor[$k] ?? ''))); ?>
<h1 class="page-title"><?= $isEdit ? 'ویرایش پزشک' : 'پزشک جدید' ?></h1>
<div class="card">
<form method="post" action="<?= $isEdit ? '/admin/doctors/' . (int)$doctor['id'] . '/update' : '/admin/doctors' ?>" class="form-grid">
  <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
  <label class="field"><span>نام *</span><input type="text" name="first_name" required value="<?= $val('first_name') ?>"></label>
  <label class="field"><span>نام خانوادگی *</span><input type="text" name="last_name" required value="<?= $val('last_name') ?>"></label>
  <label class="field"><span>تخصص *</span><input type="text" name="specialty" required value="<?= $val('specialty') ?>"></label>
  <label class="field"><span>شماره نظام / مجوز</span><input type="text" name="license_number" value="<?= $val('license_number') ?>"></label>
  <?php if (!$isEdit): ?>
    <label class="field"><span>شماره موبایل *</span><input type="tel" name="mobile" required dir="ltr" value="<?= $val('mobile') ?>"></label>
    <label class="field"><span>نام کاربری (اختیاری)</span><input type="text" name="username" dir="ltr" value="<?= $val('username') ?>"></label>
    <label class="field"><span>رمز عبور اولیه *</span><input type="password" name="password" required autocomplete="new-password"></label>
  <?php endif; ?>
  <label class="field"><span>مدت پیش‌فرض ویزیت (دقیقه)</span><input type="number" name="default_visit_duration_minutes" min="5" max="480" value="<?= $val('default_visit_duration_minutes') ?: '30' ?>"></label>
  <label class="field"><span>فاصله استراحت (دقیقه)</span><input type="number" name="default_buffer_minutes" min="0" max="180" value="<?= $val('default_buffer_minutes') !== '' ? $val('default_buffer_minutes') : '10' ?>"></label>
  <label class="field"><span>رنگ تقویم</span><input type="color" name="calendar_color" value="<?= e($doctor['calendar_color'] ?? '#0F766E') ?>"></label>
  <label class="field checkbox-field"><input type="checkbox" name="is_accepting_bookings" value="1" <?= (($doctor['is_accepting_bookings'] ?? 1) == 1) ? 'checked' : '' ?>> پذیرش رزرو آنلاین فعال است</label>
  <label class="field form-grid-span"><span>درباره پزشک (بیوگرافی)</span><textarea name="bio" rows="3"><?= $val('bio') ?></textarea></label>
  <div class="actions form-grid-span">
    <button class="btn btn-primary" type="submit"><?= $isEdit ? 'ذخیره تغییرات' : 'ایجاد پزشک' ?></button>
    <a class="btn btn-secondary" href="<?= $isEdit ? '/admin/doctors/' . (int)$doctor['id'] : '/admin/doctors' ?>">انصراف</a>
  </div>
</form>
</div>
