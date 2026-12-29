<?php
$mode = $mode ?? 'admin_create';
$isAdmin = str_starts_with($mode, 'admin');
$isEdit = str_ends_with($mode, '_edit');
$it = $item ?? null;
$action = $isAdmin ? ($isEdit ? '/admin/pets/' . $it['id'] . '/update' : '/admin/pets')
                    : ($isEdit ? '/customer/pets/' . $it['id'] . '/update' : '/customer/pets');
$val = function ($field, $col = null) use ($it) {
    $k = $col ?? $field;
    if (isset($_SESSION['_old'][$field])) return old($field);
    return $it[$k] ?? '';
};
?>
<section class="card">
  <h2><?= $isEdit ? 'ویرایش حیوان' : 'ثبت حیوان جدید' ?></h2>
  <form method="post" action="<?= e(url($action)) ?>" enctype="multipart/form-data" class="form-stack">
    <?= csrf_field() ?>
    <div class="form-grid">
      <label class="field">نام حیوان *<input type="text" name="name" required value="<?= e($val('name')) ?>"></label>
      <?php if ($isAdmin): ?>
      <label class="field">صاحب حیوان (مشتری) *
        <select name="owner_user_id" required>
          <option value="">— انتخاب مشتری —</option>
          <?php foreach (($customers ?? []) as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= ((string)$val('owner_user_id', 'owner_user_id') === (string)$c['id']) ? 'selected' : '' ?>><?= e($c['full_name']) ?> — <?= e($c['mobile'] ?? '') ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="field">پزشک اختصاصی حیوان
        <select name="assigned_doctor_id">
          <option value="">— پیش‌فرض: پزشک مشتری —</option>
          <?php foreach (($doctors ?? []) as $d): ?>
            <option value="<?= (int)$d['id'] ?>" <?= ((string)$val('assigned_doctor_id') === (string)$d['id']) ? 'selected' : '' ?>><?= e($d['full_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="field">وضعیت ویزیت
        <select name="status">
          <option value="unvisited" <?= $val('status') === 'unvisited' || (!$isEdit && $val('status') === '') ? 'selected' : '' ?>>ویزیت نشده</option>
          <option value="visited" <?= $val('status') === 'visited' ? 'selected' : '' ?>>ویزیت شده</option>
        </select>
      </label>
      <?php endif; ?>
      <label class="field">نوع حیوان
        <select name="pet_type_id">
          <option value="">— انتخاب نوع —</option>
          <?php foreach (($types ?? []) as $t): ?>
            <option value="<?= (int)$t['id'] ?>" <?= ((string)$val('pet_type_id') === (string)$t['id']) ? 'selected' : '' ?>><?= e($t['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="field">نژاد
        <select name="breed_id">
          <option value="">— انتخاب نژاد —</option>
          <?php foreach (($types ?? []) as $t): ?>
            <optgroup label="<?= e($t['name']) ?>">
            <?php foreach (($breeds ?? []) as $b): if ((int)$b['pet_type_id'] !== (int)$t['id']) continue; ?>
              <option value="<?= (int)$b['id'] ?>" <?= ((string)$val('breed_id') === (string)$b['id']) ? 'selected' : '' ?>><?= e($b['name']) ?></option>
            <?php endforeach; ?>
            </optgroup>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="field">نژاد دیگر (آزاد)<input type="text" name="breed_custom" value="<?= e($val('breed_custom')) ?>"></label>
      <label class="field">جنسیت
        <select name="gender">
          <option value="">— نامشخص —</option>
          <option value="male" <?= $val('gender') === 'male' ? 'selected' : '' ?>>نر</option>
          <option value="female" <?= $val('gender') === 'female' ? 'selected' : '' ?>>ماده</option>
          <option value="unknown" <?= $val('gender') === 'unknown' ? 'selected' : '' ?>>نامشخص</option>
        </select>
      </label>
      <label class="field">تاریخ تولد (شمسی)<input type="text" name="birth_date_jalali" data-jalali dir="ltr" placeholder="1400/05/10" value="<?= e(old('birth_date_jalali', $it ? \Jalali::toInputValue($it['birth_date'] ?? null) : '')) ?>"></label>
      <label class="field">رنگ<input type="text" name="color" value="<?= e($val('color')) ?>"></label>
      <label class="field">وزن (کیلوگرم)<input type="text" name="weight_kg" dir="ltr" value="<?= e($val('weight_kg')) ?>"></label>
      <label class="field">عکس حیوان (اختیاری، حداکثر ۵ مگابایت)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
      <?php if ($isAdmin): ?>
        <label class="field span-2">شرکت بیمه<input type="text" name="insurance_company" value="<?= e($val('insurance_company')) ?>"></label>
        <label class="field">شماره بیمه‌نامه<input type="text" name="insurance_policy_no" dir="ltr" value="<?= e($val('insurance_policy_no')) ?>"></label>
        <label class="field">تاریخ انقضای بیمه (شمسی)<input type="text" name="insurance_expiry_date_jalali" data-jalali dir="ltr" placeholder="1406/01/01" value="<?= e(old('insurance_expiry_date_jalali', $it ? \Jalali::toInputValue($it['insurance_expiry_date'] ?? null) : '')) ?>"></label>
        <label class="field span-2">یادداشت مدیریتی (خصوصی)<textarea name="notes_admin"><?= e($val('notes_admin')) ?></textarea></label>
      <?php endif; ?>
    </div>
    <div class="row-actions">
      <button type="submit" class="btn btn-primary">ذخیره حیوان</button>
      <a class="btn btn-ghost" href="<?= e(url($isAdmin ? '/admin/pets' : '/customer/pets')) ?>">بازگشت</a>
    </div>
  </form>
</section>
