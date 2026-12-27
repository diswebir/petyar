<?php page_title('حساب کاربری'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">حساب کاربری</h1>
        <p class="page-head__desc">نام نمایشی و رمز عبور خود را مدیریت کنید.</p>
    </div>
</div>

<div class="grid grid--2">
    <div class="card">
        <div class="card__head"><h2 class="card__title">اطلاعات حساب</h2></div>
        <?php include app()->path('resources/views/partials/errors.php'); ?>
        <form method="post" action="<?= e(url('/profile')) ?>">
            <?= csrf_field() ?>
            <div class="stack">
                <div class="field">
                    <label for="full_name">نام و نام خانوادگی</label>
                    <input class="input" id="full_name" name="full_name" value="<?= e((string) ($user['full_name'] ?? '')) ?>" required>
                </div>
                <div class="field">
                    <label>شناسه ورود</label>
                    <input class="input" value="<?= e((string) ($user['mobile'] ?? $user['username'] ?? '')) ?>" disabled dir="ltr">
                </div>
                <div class="field">
                    <label for="current_password">رمز عبور فعلی (برای تغییر رمز)</label>
                    <input class="input" id="current_password" name="current_password" type="password" autocomplete="current-password">
                </div>
                <div class="field">
                    <label for="password">رمز عبور جدید</label>
                    <input class="input" id="password" name="password" type="password" autocomplete="new-password">
                    <small class="hint">حداقل ۸ کاراکتر</small>
                </div>
                <div class="field">
                    <label for="password_confirmation">تکرار رمز عبور جدید</label>
                    <input class="input" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
                </div>
            </div>
            <div class="form-actions">
                <button class="btn" type="submit"><?= icon('save') ?> ذخیره تغییرات</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card__head"><h2 class="card__title">نقش‌های شما</h2></div>
        <div class="row">
            <?php foreach ($roles as $role): ?>
                <span class="badge badge--accent">
                    <?= e($role === 'admin' ? 'مدیر کلینیک' : ($role === 'doctor' ? 'پزشک' : ($role === 'customer' ? 'مشتری' : $role))) ?>
                </span>
            <?php endforeach; ?>
        </div>
        <div class="divider"></div>
        <dl class="kv">
            <dt>آخرین ورود</dt>
            <dd><?= e(jdatetime($user['last_login_at'] ?? null)) ?: '—' ?></dd>
            <dt>نسخه سامانه</dt>
            <dd><?= fa_num(app()->version()) ?></dd>
            <dt>محدوده زمانی</dt>
            <dd><?= e((string) setting('timezone', 'Asia/Tehran')) ?></dd>
        </dl>
    </div>
</div>
