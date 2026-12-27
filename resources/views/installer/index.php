<?php page_title('نصب سامانه'); ?>
<div class="install-card">
    <div class="install-head">
        <div class="row row--between">
            <div>
                <h1 class="mb-0" style="font-size:1.15rem">نصب سامانه <?= e(setting('brand_name', 'پتیار')) ?></h1>
                <p class="muted text-small mb-0">در چهار گام سامانه را روی هاست cPanel راه‌اندازی کنید.</p>
            </div>
            <?= icon('sparkles') ?>
        </div>
        <div class="steps">
            <?php
            $labels = [1 => 'پیش‌نیازها', 2 => 'پایگاه داده', 3 => 'حساب مدیر', 4 => 'پایان'];
            foreach ($labels as $number => $label):
                $class = $number === $step ? 'is-current' : ($number < $step ? 'is-done' : '');
                ?>
                <div class="steps__item <?= e($class) ?>"><?= fa_num($number) ?>. <?= e($label) ?></div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="install-body">
        <?php include app()->path('resources/views/partials/flash.php'); ?>
        <?php include app()->path('resources/views/partials/errors.php'); ?>

        <?php if ($step === 1): ?>
            <h2>بررسی پیش‌نیازهای سرور</h2>
            <ul class="req-list">
                <?php foreach ($requirements as $check): ?>
                    <li>
                        <span>
                            <?= e($check['label']) ?>
                            <?php if (!$check['required']): ?>
                                <small class="muted">(اختیاری)</small>
                            <?php endif; ?>
                            <small class="muted" style="display:block"><?= e($check['hint']) ?></small>
                        </span>
                        <span class="<?= $check['ok'] ? 'ok' : 'fail' ?>">
                            <?= $check['ok'] ? '✔ آماده' : '✖ ناموفق' ?>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <?php if (!$requirementsPassed): ?>
                <div class="alert alert--error mt-2">
                    <?= icon('alert') ?>
                    <div>تا زمان برطرف شدن موارد ناموفق اجباری، نصب ادامه پیدا نمی‌کند.</div>
                </div>
            <?php endif; ?>

            <div class="token-hint mt-2">
                کد توکن نصب در فایل <code><?= e($environment['token_file']) ?></code> داخل پوشه هسته قرار دارد.
                آن را با File Manager باز کنید و مقدار آن را در کادر زیر وارد کنید.
            </div>

            <form method="post" action="<?= e(url('/install/requirements')) ?>" class="stack mt-2">
                <?= csrf_field() ?>
                <div class="field">
                    <label for="token">توکن نصب</label>
                    <input class="input" id="token" name="token" required autocomplete="off" dir="ltr">
                </div>
                <button class="btn btn--block" type="submit" <?= $requirementsPassed ? '' : 'disabled' ?>>
                    <?= icon('arrow-left') ?> ادامه به تنظیم پایگاه داده
                </button>
            </form>

        <?php elseif ($step === 2): ?>
            <h2>اتصال پایگاه داده MySQL</h2>
            <p class="muted text-small">
                در cPanel بخش MySQL Databases یک دیتابیس و کاربر بسازید و کاربر را با دسترسی
                ALL PRIVILEGES به دیتابیس متصل کنید. نام کامل دیتابیس معمولاً با پیشوند کاربر cPanel است.
            </p>
            <form method="post" action="<?= e(url('/install/database')) ?>">
                <?= csrf_field() ?>
                <div class="form-grid">
                    <div class="field">
                        <label for="db_host">هاست دیتابیس</label>
                        <input class="input" id="db_host" name="db_host" value="<?= e((string) ($old['db_host'] ?? 'localhost')) ?>" required dir="ltr">
                    </div>
                    <div class="field">
                        <label for="db_port">پورت</label>
                        <input class="input" id="db_port" name="db_port" value="<?= e((string) ($old['db_port'] ?? '3306')) ?>" required dir="ltr">
                    </div>
                    <div class="field">
                        <label for="db_name">نام دیتابیس</label>
                        <input class="input" id="db_name" name="db_name" value="<?= e((string) ($old['db_name'] ?? '')) ?>" required dir="ltr" placeholder="cpuser_petyar">
                    </div>
                    <div class="field">
                        <label for="db_user">کاربر دیتابیس</label>
                        <input class="input" id="db_user" name="db_user" value="<?= e((string) ($old['db_user'] ?? '')) ?>" required dir="ltr" placeholder="cpuser_petyar">
                    </div>
                    <div class="field field--full">
                        <label for="db_pass">رمز عبور دیتابیس</label>
                        <input class="input" id="db_pass" name="db_pass" type="password" dir="ltr" autocomplete="new-password">
                    </div>
                </div>
                <button class="btn btn--block mt-2" type="submit"><?= icon('database') ?> تست اتصال و ساخت جدول‌ها</button>
            </form>

        <?php elseif ($step === 3): ?>
            <h2>ساخت حساب مدیر و تنظیمات اولیه</h2>
            <p class="muted text-small">هیچ حساب یا رمز پیش‌فرضی وجود ندارد؛ اولین حساب، مدیر کلینیک خواهد بود.</p>
            <form method="post" action="<?= e(url('/install/admin')) ?>">
                <?= csrf_field() ?>
                <div class="form-grid">
                    <div class="field">
                        <label for="full_name">نام و نام خانوادگی مدیر</label>
                        <input class="input" id="full_name" name="full_name" value="<?= e((string) ($old['full_name'] ?? '')) ?>" required>
                    </div>
                    <div class="field">
                        <label for="mobile">شماره موبایل (شناسه ورود)</label>
                        <input class="input" id="mobile" name="mobile" value="<?= e((string) ($old['mobile'] ?? '')) ?>" inputmode="tel" required dir="ltr" placeholder="09120000000">
                    </div>
                    <div class="field">
                        <label for="password">رمز عبور (حداقل ۸ کاراکتر)</label>
                        <input class="input" id="password" name="password" type="password" required autocomplete="new-password">
                    </div>
                    <div class="field">
                        <label for="password_confirmation">تکرار رمز عبور</label>
                        <input class="input" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
                    </div>
                    <div class="field">
                        <label for="clinic_name">نام کلینیک</label>
                        <input class="input" id="clinic_name" name="clinic_name" value="<?= e((string) ($old['clinic_name'] ?? 'کلینیک دامپزشکی')) ?>" required>
                    </div>
                    <div class="field">
                        <label for="brand_name">نام برند (White Label)</label>
                        <input class="input" id="brand_name" name="brand_name" value="<?= e((string) ($old['brand_name'] ?? 'پتیار')) ?>">
                    </div>
                    <div class="field">
                        <label for="clinic_phone">تلفن کلینیک</label>
                        <input class="input" id="clinic_phone" name="clinic_phone" value="<?= e((string) ($old['clinic_phone'] ?? '')) ?>" dir="ltr">
                    </div>
                    <div class="field">
                        <label for="primary_color">رنگ اصلی برند</label>
                        <input class="input" id="primary_color" name="primary_color" type="color" value="<?= e((string) ($old['primary_color'] ?? '#0f766e')) ?>" style="height:42px;padding:.2rem">
                    </div>
                    <div class="field field--full">
                        <label for="clinic_address">نشانی کلینیک</label>
                        <textarea class="textarea" id="clinic_address" name="clinic_address"><?= e((string) ($old['clinic_address'] ?? '')) ?></textarea>
                    </div>
                </div>
                <button class="btn btn--block mt-2" type="submit"><?= icon('user-plus') ?> ساخت حساب مدیر</button>
            </form>

        <?php else: ?>
            <h2>نصب کامل شد</h2>
            <p class="muted">
                با زدن دکمه زیر، نصب‌کننده برای همیشه غیرفعال و فایل توکن حذف می‌شود.
                پس از آن با شماره موبایل و رمز مدیر وارد شوید.
            </p>
            <ul class="req-list">
                <li><span>ساختار پایگاه داده و داده‌های پایه</span><span class="ok">✔ انجام شد</span></li>
                <li><span>حساب مدیر کلینیک</span><span class="ok">✔ ساخته شد</span></li>
                <li><span>تنظیمات اولیه برند</span><span class="ok">✔ ذخیره شد</span></li>
                <li><span>محافظت از نصب‌کننده</span><span>در انتظار اجرای این گام</span></li>
            </ul>
            <form method="post" action="<?= e(url('/install/finish')) ?>" class="mt-2">
                <?= csrf_field() ?>
                <button class="btn btn--block" type="submit"><?= icon('check-circle') ?> قفل نصب و رفتن به صفحه ورود</button>
            </form>
        <?php endif; ?>
    </div>

    <div class="install-foot">
        <span class="muted text-small">پیش از شروع، از اطلاعات دیتابیس خود نسخه پشتیبان داشته باشید.</span>
    </div>
</div>
