<?php /** @var array $errors */ ?>
<h2 class="page-title-sm">تغییر رمز عبور</h2>
<p class="hint">رمز فعلی را وارد کنید و رمز جدید (حداقل ۱۰ نویسه شامل حرف و عدد) انتخاب کنید.</p>
<form method="post" action="/change-password" class="form-stack">
  <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
  <label class="field"><span>رمز فعلی</span><input type="password" name="current_password" required autocomplete="current-password"></label>
  <label class="field"><span>رمز جدید</span><input type="password" name="new_password" required autocomplete="new-password"></label>
  <label class="field"><span>تکرار رمز جدید</span><input type="password" name="new_password_confirmation" required autocomplete="new-password"></label>
  <button class="btn btn-primary" type="submit">ذخیره رمز جدید</button>
</form>
