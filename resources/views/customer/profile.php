<?php /** @var array $customer */ /** @var array $oldInput */ ?>
<h1 class="page-title">پروفایل من</h1>
<div class="card">
  <dl class="detail-grid">
    <div><dt>کد مشتری</dt><dd><code><?= e($customer['customer_code'] ?? '') ?></code></dd></div>
    <div><dt>موبایل (شناسه ورود)</dt><dd><?= fa_digits($customer['mobile'] ?? '') ?></dd></div>
    <div><dt>نام کاربری</dt><dd><?= e($customer['username'] ?? '—') ?></dd></div>
  </dl>
  <form method="post" action="/customer/profile" class="form-grid">
    <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
    <label class="field"><span>نام</span><input type="text" name="first_name" value="<?= e(old_value($oldInput, 'first_name', (string)($customer['first_name'] ?? ''))) ?>"></label>
    <label class="field"><span>نام خانوادگی</span><input type="text" name="last_name" value="<?= e(old_value($oldInput, 'last_name', (string)($customer['last_name'] ?? ''))) ?>"></label>
    <label class="field"><span>تلفن دوم</span><input type="text" name="phone_secondary" value="<?= e(old_value($oldInput, 'phone_secondary', (string)($customer['phone_secondary'] ?? ''))) ?>"></label>
    <label class="field"><span>نام تماس اضطراری</span><input type="text" name="emergency_contact_name" value="<?= e(old_value($oldInput, 'emergency_contact_name', (string)($customer['emergency_contact_name'] ?? ''))) ?>"></label>
    <label class="field"><span>تلفن تماس اضطراری</span><input type="text" name="emergency_contact_phone" value="<?= e(old_value($oldInput, 'emergency_contact_phone', (string)($customer['emergency_contact_phone'] ?? ''))) ?>"></label>
    <label class="field form-grid-span"><span>نشانی</span><textarea name="address" rows="2"><?= e(old_value($oldInput, 'address', (string)($customer['address'] ?? ''))) ?></textarea></label>
    <div class="actions form-grid-span"><button class="btn btn-primary" type="submit">ذخیره تغییرات</button></div>
  </form>
  <p class="hint">تغییر شماره موبایل فقط توسط مدیریت کلینیک انجام می‌شود.</p>
</div>
