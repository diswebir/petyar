<?php page_title($customer === null ? 'مشتری جدید' : 'ویرایش مشتری'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title"><?= $customer === null ? 'ثبت مشتری جدید' : 'ویرایش مشتری' ?></h1>
        <p class="page-head__desc">اطلاعات تماس، پزشک مسئول و حساب ورود مشتری را تنظیم کنید.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn--ghost" href="<?= e(url('/admin/customers')) ?>">بازگشت</a>
    </div>
</div>

<div class="card">
    <?php include app()->path('resources/views/partials/errors.php'); ?>
    <form method="post" action="<?= e(url($customer === null ? '/admin/customers' : '/admin/customers/' . $customer['id'])) ?>">
        <?= csrf_field() ?>
        <div class="form-grid">
            <div class="field">
                <label for="full_name">نام و نام خانوادگی</label>
                <input class="input" id="full_name" name="full_name" value="<?= e((string) old('full_name', $customer['full_name'] ?? '')) ?>" required>
            </div>
            <div class="field">
                <label for="mobile">شماره موبایل</label>
                <input class="input" id="mobile" name="mobile" value="<?= e((string) old('mobile', $customer['mobile'] ?? '')) ?>" dir="ltr" required inputmode="tel" placeholder="09120000000">
            </div>
            <div class="field">
                <label for="national_code">کد ملی</label>
                <input class="input" id="national_code" name="national_code" value="<?= e((string) old('national_code', $customer['national_code'] ?? '')) ?>" dir="ltr">
            </div>
            <div class="field">
                <label for="phone">تلفن ثابت</label>
                <input class="input" id="phone" name="phone" value="<?= e((string) old('phone', $customer['phone'] ?? '')) ?>" dir="ltr">
            </div>
            <div class="field">
                <label for="doctor_id">پزشک مسئول</label>
                <select class="select" id="doctor_id" name="doctor_id">
                    <option value="">بدون پزشک اختصاصی</option>
                    <?php foreach ($doctors as $doctor): ?>
                        <option value="<?= (int) $doctor['id'] ?>" <?= (int) ($currentDoctorId ?? 0) === (int) $doctor['id'] ? 'selected' : '' ?>>
                            <?= e($doctor['full_name']) ?><?= $doctor['specialty'] ? ' — ' . e($doctor['specialty']) : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="password"><?= $customer === null ? 'رمز ورود مشتری (اختیاری)' : 'بازنشانی رمز ورود مشتری' ?></label>
                <input class="input" id="password" name="password" type="password" autocomplete="new-password">
                <small class="hint">در صورت خالی گذاشتن، دسترسی ورود مشتری تغییر نمی‌کند.</small>
            </div>
            <div class="field">
                <label for="password_confirmation">تکرار رمز</label>
                <input class="input" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
            </div>
            <div class="field field--full">
                <label for="address">نشانی</label>
                <textarea class="textarea" id="address" name="address"><?= e((string) old('address', $customer['address'] ?? '')) ?></textarea>
            </div>
            <div class="field field--full">
                <label for="notes">یادداشت مدیریتی</label>
                <textarea class="textarea" id="notes" name="notes"><?= e((string) old('notes', $customer['notes'] ?? '')) ?></textarea>
            </div>
        </div>
        <div class="form-actions">
            <a class="btn btn--ghost" href="<?= e(url('/admin/customers')) ?>">انصراف</a>
            <button class="btn" type="submit"><?= icon('save') ?> ذخیره</button>
        </div>
    </form>
</div>
