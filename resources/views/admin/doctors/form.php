<?php page_title($doctor === null ? 'پزشک جدید' : 'ویرایش پزشک'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title"><?= $doctor === null ? 'ثبت پزشک جدید' : 'ویرایش پزشک' ?></h1>
        <p class="page-head__desc">برای پزشک یک حساب ورود با نقش «پزشک» ساخته می‌شود.</p>
    </div>
    <div class="page-actions"><a class="btn btn--ghost" href="<?= e(url('/admin/doctors')) ?>">بازگشت</a></div>
</div>

<div class="card">
    <?php include app()->path('resources/views/partials/errors.php'); ?>
    <form method="post" action="<?= e(url($doctor === null ? '/admin/doctors' : '/admin/doctors/' . $doctor['id'])) ?>">
        <?= csrf_field() ?>
        <div class="form-grid">
            <div class="field">
                <label for="full_name">نام و نام خانوادگی</label>
                <input class="input" id="full_name" name="full_name" value="<?= e((string) old('full_name', $doctor['full_name'] ?? '')) ?>" required>
            </div>
            <?php if ($doctor === null): ?>
                <div class="field">
                    <label for="mobile">شماره موبایل (شناسه ورود)</label>
                    <input class="input" id="mobile" name="mobile" value="<?= e((string) old('mobile')) ?>" dir="ltr" required inputmode="tel">
                </div>
                <div class="field">
                    <label for="password">رمز عبور</label>
                    <input class="input" id="password" name="password" type="password" required autocomplete="new-password">
                </div>
                <div class="field">
                    <label for="password_confirmation">تکرار رمز عبور</label>
                    <input class="input" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
                </div>
            <?php else: ?>
                <div class="field">
                    <label for="password">بازنشانی رمز عبور (اختیاری)</label>
                    <input class="input" id="password" name="password" type="password" autocomplete="new-password">
                    <small class="hint">در صورت خالی بودن تغییر نمی‌کند.</small>
                </div>
                <div class="field">
                    <label for="password_confirmation">تکرار رمز جدید</label>
                    <input class="input" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
                </div>
                <div class="field">
                    <label class="checkbox">
                        <input type="checkbox" name="is_active" value="1" <?= (int) ($doctor['is_active'] ?? 1) === 1 ? 'checked' : '' ?>>
                        حساب پزشک فعال است
                    </label>
                </div>
            <?php endif; ?>
            <div class="field">
                <label for="specialty">تخصص</label>
                <input class="input" id="specialty" name="specialty" value="<?= e((string) old('specialty', $doctor['specialty'] ?? '')) ?>">
            </div>
            <div class="field">
                <label for="medical_code">کد نظام پزشکی</label>
                <input class="input" id="medical_code" name="medical_code" value="<?= e((string) old('medical_code', $doctor['medical_code'] ?? '')) ?>" dir="ltr">
            </div>
            <div class="field">
                <label for="color">رنگ تقویم</label>
                <input class="input" id="color" name="color" type="color" value="<?= e((string) old('color', $doctor['color'] ?? '#0f766e')) ?>" style="height:42px;padding:.2rem">
            </div>
            <div class="field field--full">
                <label for="bio">معرفی کوتاه</label>
                <textarea class="textarea" id="bio" name="bio"><?= e((string) old('bio', $doctor['bio'] ?? '')) ?></textarea>
            </div>
        </div>
        <div class="form-actions">
            <a class="btn btn--ghost" href="<?= e(url('/admin/doctors')) ?>">انصراف</a>
            <button class="btn" type="submit"><?= icon('save') ?> ذخیره</button>
        </div>
    </form>
</div>
