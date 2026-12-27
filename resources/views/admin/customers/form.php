<?php /** @var array|null $customer */ /** @var list<array> $doctors */ /** @var array $oldInput */ $isEdit = $customer !== null; ?>
<h1 class="page-title"><?= $isEdit ? 'ویرایش مشتری' : 'مشتری جدید' ?></h1>
<div class="card">
<form method="post" action="<?= $isEdit ? '/admin/customers/' . (int)$customer['id'] . '/update' : '/admin/customers' ?>" class="form-grid">
  <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
  <label class="field"><span>نام *</span><input type="text" name="first_name" required value="<?= e(old_value($oldInput, 'first_name', (string)($customer['first_name'] ?? ''))) ?>"></label>
  <label class="field"><span>نام خانوادگی *</span><input type="text" name="last_name" required value="<?= e(old_value($oldInput, 'last_name', (string)($customer['last_name'] ?? ''))) ?>"></label>
  <?php if (!$isEdit): ?>
    <label class="field"><span>شماره موبایل *</span><input type="tel" name="mobile" required dir="ltr" placeholder="0912…" value="<?= e(old_value($oldInput, 'mobile', (string)($customer['mobile'] ?? ''))) ?>"></label>
    <label class="field"><span>نام کاربری (اختیاری)</span><input type="text" name="username" dir="ltr" value="<?= e(old_value($oldInput, 'username')) ?>"></label>
    <label class="field"><span>رمز عبور اولیه *</span><input type="password" name="password" required autocomplete="new-password"></label>
    <label class="field"><span>پزشک اختصاصی</span>
      <select name="doctor_id">
        <option value="">— بدون اختصاص —</option>
        <?php foreach ($doctors as $d): ?>
          <option value="<?= (int)$d['id'] ?>" <?= old_value($oldInput, 'doctor_id') === (string)$d['id'] ? 'selected' : '' ?>><?= e($d['first_name'] . ' ' . $d['last_name']) ?> (<?= e($d['specialty']) ?>)</option>
        <?php endforeach; ?>
      </select>
    </label>
  <?php else: ?>
    <label class="field"><span>شماره موبایل</span><input type="tel" name="mobile" dir="ltr" value="<?= e(old_value($oldInput, 'mobile', (string)($customer['mobile'] ?? ''))) ?>"></label>
  <?php endif; ?>
  <label class="field"><span>ایمیل</span><input type="email" name="email" dir="ltr" value="<?= e(old_value($oldInput, 'email', (string)($customer['email'] ?? ''))) ?>"></label>
  <label class="field"><span>تلفن دوم</span><input type="text" name="phone_secondary" value="<?= e(old_value($oldInput, 'phone_secondary', (string)($customer['phone_secondary'] ?? ''))) ?>"></label>
  <label class="field"><span>کد ملی</span><input type="text" name="national_code" value="<?= e(old_value($oldInput, 'national_code', (string)($customer['national_code'] ?? ''))) ?>"></label>
  <label class="field"><span>منبع آشنایی</span><input type="text" name="source" value="<?= e(old_value($oldInput, 'source', (string)($customer['source'] ?? ''))) ?>"></label>
  <label class="field"><span>نام تماس اضطراری</span><input type="text" name="emergency_contact_name" value="<?= e(old_value($oldInput, 'emergency_contact_name', (string)($customer['emergency_contact_name'] ?? ''))) ?>"></label>
  <label class="field"><span>تلفن تماس اضطراری</span><input type="text" name="emergency_contact_phone" value="<?= e(old_value($oldInput, 'emergency_contact_phone', (string)($customer['emergency_contact_phone'] ?? ''))) ?>"></label>
  <label class="field form-grid-span"><span>نشانی</span><textarea name="address" rows="2"><?= e(old_value($oldInput, 'address', (string)($customer['address'] ?? ''))) ?></textarea></label>
  <div class="actions form-grid-span">
    <button class="btn btn-primary" type="submit"><?= $isEdit ? 'ذخیره تغییرات' : 'ایجاد مشتری' ?></button>
    <a class="btn btn-secondary" href="<?= $isEdit ? '/admin/customers/' . (int)$customer['id'] : '/admin/customers' ?>">انصراف</a>
  </div>
</form>
</div>
<p class="hint">پس از ایجاد مشتری، می‌توانید حیوانات او را از صفحه پروفایلش اضافه کنید.</p>
