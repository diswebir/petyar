<form method="post" action="<?= e(url('/login')) ?>" class="form-stack">
  <?= csrf_field() ?>
  <label>نام کاربری یا شماره موبایل
    <input type="text" name="login" value="<?= e(old('login')) ?>" required autocomplete="username" placeholder="مثلاً 09123456789">
  </label>
  <label>رمز عبور
    <input type="password" name="password" required autocomplete="current-password">
  </label>
  <button type="submit" class="btn btn-primary btn-block">ورود به سامانه</button>
</form>
<p class="muted small">رمز عبور را فراموش کرده‌اید؟ با مدیر کلینیک تماس بگیرید.</p>
