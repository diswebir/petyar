<?php /** @var array $errors */ /** @var array $oldInput */ ?>
<?php if (!empty($flashError)): ?><div class="alert alert-danger"><?= e($flashError) ?></div><?php endif; ?>
<form method="post" action="/login" class="form-stack" autocomplete="on">
  <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
  <label class="field">
    <span>نام کاربری یا شماره موبایل</span>
    <input type="text" name="identifier" value="<?= e($oldInput['identifier'] ?? '') ?>" required autofocus autocomplete="username" placeholder="۰۹۱۲… یا نام کاربری">
  </label>
  <label class="field">
    <span>رمز عبور</span>
    <input type="password" name="password" required autocomplete="current-password">
  </label>
  <?php if (!empty($errors['identifier'])): ?><div class="field-error"><?= e($errors['identifier'][0]) ?></div><?php endif; ?>
  <button class="btn btn-primary btn-block" type="submit">ورود به سامانه</button>
</form>
<p class="hint">این سامانه خصوصی است و حساب کاربری فقط توسط مدیریت کلینیک ایجاد می‌شود.</p>
