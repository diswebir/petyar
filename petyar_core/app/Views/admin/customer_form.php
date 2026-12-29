<?php $isEdit = ($mode ?? '') === 'edit'; $it = $item ?? null; ?>
<section class="card">
  <h2><?= $isEdit ? 'ویرایش مشتری' : 'مشتری جدید' ?></h2>
  <form method="post" action="<?= e(url($isEdit ? ('/admin/customers/' . $it['id'] . '/update') : '/admin/customers')) ?>" class="form-stack">
    <?= csrf_field() ?>
    <div class="form-grid">
      <label class="field">نام و نام خانوادگی *<input type="text" name="full_name" required value="<?= e(old('full_name', $it['full_name'] ?? '')) ?>"></label>
      <label class="field">شماره موبایل<input type="tel" name="mobile" dir="ltr" value="<?= e(old('mobile', $it['mobile'] ?? '')) ?>" placeholder="09123456789"></label>
      <label class="field">نام کاربری<input type="text" name="username" dir="ltr" value="<?= e(old('username', $it['username'] ?? '')) ?>"></label>
      <label class="field">ایمیل<input type="email" name="email" dir="ltr" value="<?= e(old('email', $it['email'] ?? '')) ?>"></label>
      <label class="field"><?= $isEdit ? 'رمز عبور جدید (خالی = بدون تغییر)' : 'رمز عبور *' ?>
        <input type="password" name="password" <?= $isEdit ? '' : 'required' ?> autocomplete="new-password">
        <span class="muted small">حداقل ۱۰ کاراکتر شامل حرف و عدد</span>
      </label>
      <label class="field">پزشک اختصاصی
        <select name="assigned_doctor_id">
          <option value="">— بدون پزشک اختصاصی —</option>
          <?php foreach (($doctors ?? []) as $d): ?>
            <option value="<?= (int)$d['id'] ?>" <?= ((string)old('assigned_doctor_id', $it['assigned_doctor_id'] ?? '') === (string)$d['id']) ? 'selected' : '' ?>><?= e($d['full_name']) ?> (<?= e($d['specialty'] ?? 'پزشک') ?>)</option>
          <?php endforeach; ?>
        </select>
      </label>
      <?php if ($isEdit): ?>
      <label class="field">وضعیت
        <select name="status">
          <option value="active" <?= old('status', $it['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>فعال</option>
          <option value="inactive" <?= old('status', $it['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>غیرفعال</option>
        </select>
      </label>
      <?php endif; ?>
    </div>
    <div class="row-actions">
      <button type="submit" class="btn btn-primary">ذخیره</button>
      <a class="btn btn-ghost" href="<?= e(url('/admin/customers')) ?>">بازگشت</a>
    </div>
  </form>
</section>
