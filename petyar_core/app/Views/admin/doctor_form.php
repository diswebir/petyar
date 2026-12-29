<?php $isEdit = ($mode ?? '') === 'edit'; $it = $item ?? null; $pr = $profile ?? []; ?>
<section class="card">
  <h2><?= $isEdit ? 'ویرایش پزشک' : 'پزشک جدید' ?></h2>
  <form method="post" action="<?= e(url($isEdit ? ('/admin/doctors/' . $it['id'] . '/update') : '/admin/doctors')) ?>" class="form-stack">
    <?= csrf_field() ?>
    <div class="form-grid">
      <label class="field">نام و نام خانوادگی *<input type="text" name="full_name" required value="<?= e(old('full_name', $it['full_name'] ?? '')) ?>"></label>
      <label class="field">شماره موبایل<input type="tel" name="mobile" dir="ltr" value="<?= e(old('mobile', $it['mobile'] ?? '')) ?>" placeholder="09123456789"></label>
      <label class="field">نام کاربری<input type="text" name="username" dir="ltr" value="<?= e(old('username', $it['username'] ?? '')) ?>"></label>
      <label class="field">ایمیل<input type="email" name="email" dir="ltr" value="<?= e(old('email', $it['email'] ?? '')) ?>"></label>
      <label class="field"><?= $isEdit ? 'رمز عبور جدید (خالی = بدون تغییر)' : 'رمز عبور *' ?><input type="password" name="password" <?= $isEdit ? '' : 'required' ?> autocomplete="new-password"></label>
      <?php if ($isEdit): ?>
      <label class="field">وضعیت حساب
        <select name="status">
          <option value="active" <?= old('status', $it['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>فعال</option>
          <option value="inactive" <?= old('status', $it['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>غیرفعال</option>
        </select>
      </label>
      <?php endif; ?>
      <label class="field">تخصص<input type="text" name="specialty" value="<?= e(old('specialty', $pr['specialty'] ?? '')) ?>" placeholder="مثلاً داخلی، پوست و مو"></label>
      <label class="field">شماره نظام / مجوز<input type="text" name="license_no" value="<?= e(old('license_no', $pr['license_no'] ?? '')) ?>"></label>
      <label class="field">استراحت بین ویزیت‌ها (دقیقه)<input type="number" name="buffer_minutes" min="0" value="<?= e(old('buffer_minutes', $pr['buffer_minutes'] ?? '0')) ?>"></label>
      <label class="field checkbox-line">
        <input type="hidden" name="booking_enabled" value="0">
        <input type="checkbox" name="booking_enabled" value="1" <?= old('booking_enabled', isset($pr['booking_enabled']) ? (string)$pr['booking_enabled'] : '1') === '1' ? 'checked' : '' ?>>
        امکان رزرو نوبت برای این پزشک فعال باشد
      </label>
      <label class="field span-2">معرفی کوتاه<textarea name="bio"><?= e(old('bio', $pr['bio'] ?? '')) ?></textarea></label>
    </div>
    <div class="row-actions">
      <button type="submit" class="btn btn-primary">ذخیره</button>
      <a class="btn btn-ghost" href="<?= e(url('/admin/doctors')) ?>">بازگشت</a>
    </div>
  </form>
</section>
