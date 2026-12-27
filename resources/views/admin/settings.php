<?php page_title('تنظیمات'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">تنظیمات سامانه</h1>
        <p class="page-head__desc">نام کلینیک، برند (White Label) و قوانین عملیاتی رزرو.</p>
    </div>
</div>

<div class="grid grid--sidebar">
    <div class="card">
        <?php include app()->path('resources/views/partials/errors.php'); ?>
        <form method="post" action="<?= e(url('/admin/settings')) ?>">
            <?= csrf_field() ?>
            <fieldset class="stack">
                <legend>هویت کلینیک</legend>
                <div class="form-grid">
                    <div class="field">
                        <label for="clinic_name">نام کلینیک</label>
                        <input class="input" id="clinic_name" name="clinic_name" value="<?= e((string) old('clinic_name', $settings['clinic_name'] ?? '')) ?>" required>
                    </div>
                    <div class="field">
                        <label for="brand_name">نام برند</label>
                        <input class="input" id="brand_name" name="brand_name" value="<?= e((string) old('brand_name', $settings['brand_name'] ?? 'پتیار')) ?>" required>
                    </div>
                    <div class="field">
                        <label for="clinic_phone">تلفن</label>
                        <input class="input" id="clinic_phone" name="clinic_phone" value="<?= e((string) old('clinic_phone', $settings['clinic_phone'] ?? '')) ?>" dir="ltr">
                    </div>
                    <div class="field">
                        <label for="primary_color">رنگ اصلی</label>
                        <input class="input" id="primary_color" name="primary_color" type="color" value="<?= e((string) old('primary_color', $settings['primary_color'] ?? '#0f766e')) ?>" style="height:42px;padding:.2rem">
                    </div>
                    <div class="field field--full">
                        <label for="clinic_address">نشانی</label>
                        <textarea class="textarea" id="clinic_address" name="clinic_address"><?= e((string) old('clinic_address', $settings['clinic_address'] ?? '')) ?></textarea>
                    </div>
                </div>
            </fieldset>

            <div class="divider"></div>

            <fieldset class="stack">
                <legend>قوانین رزرو</legend>
                <div class="form-grid">
                    <div class="field">
                        <label for="slot_duration">مدت پیش‌فرض هر نوبت (دقیقه)</label>
                        <input class="input" id="slot_duration" name="slot_duration" type="number" min="5" max="180" value="<?= e((string) old('slot_duration', $settings['slot_duration'] ?? 30)) ?>" dir="ltr">
                    </div>
                    <div class="field">
                        <label for="buffer_minutes">استراحت بین نوبت‌ها (دقیقه)</label>
                        <input class="input" id="buffer_minutes" name="buffer_minutes" type="number" min="0" max="60" value="<?= e((string) old('buffer_minutes', $settings['buffer_minutes'] ?? 5)) ?>" dir="ltr">
                    </div>
                    <div class="field">
                        <label for="max_unvisited_pets">سقف حیوانات ویزیت‌نشده هر مشتری</label>
                        <input class="input" id="max_unvisited_pets" name="max_unvisited_pets" type="number" min="1" max="20" value="<?= e((string) old('max_unvisited_pets', $settings['max_unvisited_pets'] ?? 3)) ?>" dir="ltr">
                    </div>
                    <div class="field">
                        <label for="min_notice_minutes">حداقل فاصله رزرو (دقیقه)</label>
                        <input class="input" id="min_notice_minutes" name="min_notice_minutes" type="number" min="0" max="1440" value="<?= e((string) old('min_notice_minutes', $settings['min_notice_minutes'] ?? 60)) ?>" dir="ltr">
                    </div>
                    <div class="field">
                        <label for="max_advance_days">حداکثر رزرو آینده (روز)</label>
                        <input class="input" id="max_advance_days" name="max_advance_days" type="number" min="1" max="365" value="<?= e((string) old('max_advance_days', $settings['max_advance_days'] ?? 60)) ?>" dir="ltr">
                    </div>
                    <div class="field">
                        <label for="pending_expiry_hours">انقضای نوبت در انتظار (ساعت)</label>
                        <input class="input" id="pending_expiry_hours" name="pending_expiry_hours" type="number" min="1" max="168" value="<?= e((string) old('pending_expiry_hours', $settings['pending_expiry_hours'] ?? 24)) ?>" dir="ltr">
                    </div>
                    <div class="field field--full">
                        <label class="checkbox">
                            <input type="checkbox" name="auto_confirm_customer_bookings" value="1" <?= !empty($settings['auto_confirm_customer_bookings']) && (string) $settings['auto_confirm_customer_bookings'] === '1' ? 'checked' : '' ?>>
                            نوبت‌های ثبت‌شده توسط مشتری به‌صورت خودکار تأیید شوند
                        </label>
                    </div>
                    <div class="field">
                        <label for="backup_retention_days">نگهداری پشتیبان‌های خودکار (روز)</label>
                        <input class="input" id="backup_retention_days" name="backup_retention_days" type="number" min="1" max="365" value="<?= e((string) old('backup_retention_days', $settings['backup_retention_days'] ?? 14)) ?>" dir="ltr">
                    </div>
                    <div class="field field--full">
                        <label class="checkbox">
                            <input type="checkbox" name="auto_backup_enabled" value="1" <?= (string) ($settings['auto_backup_enabled'] ?? '0') === '1' ? 'checked' : '' ?>>
                            پشتیبان‌گیری خودکار روزانه در اجرای Cron (حداکثر یک نسخه در روز)
                        </label>
                    </div>
                    <div class="field">
                        <label for="timezone">منطقه زمانی</label>
                        <input class="input" id="timezone" name="timezone" value="<?= e((string) old('timezone', $settings['timezone'] ?? 'Asia/Tehran')) ?>" dir="ltr">
                    </div>
                    <div class="field field--full">
                        <label for="walk_in_note">یادداشت نمایش‌داده‌شده به مشتری هنگام رزرو</label>
                        <textarea class="textarea" id="walk_in_note" name="walk_in_note"><?= e((string) old('walk_in_note', $settings['walk_in_note'] ?? '')) ?></textarea>
                    </div>
                </div>
            </fieldset>

            <div class="form-actions">
                <button class="btn" type="submit"><?= icon('save') ?> ذخیره تنظیمات</button>
            </div>
        </form>
    </div>

    <div>
        <div class="card">
            <div class="card__head"><h2 class="card__title">اطلاعات سیستم</h2></div>
            <dl class="kv">
                <dt>نسخه پتیار</dt><dd><?= fa_num($system['version'] ?? app()->version()) ?></dd>
                <dt>نسخه PHP</dt><dd dir="ltr"><?= e((string) ($system['php'] ?? PHP_VERSION)) ?></dd>
                <dt>پایگاه داده</dt><dd dir="ltr"><?= e((string) ($system['driver'] ?? 'n/a')) ?></dd>
                <dt>زمان نصب</dt><dd><?= !empty($system['installed_at']) ? e(jdatetime($system['installed_at'])) : '—' ?></dd>
            </dl>
        </div>
        <div class="card">
            <div class="card__head"><h2 class="card__title">امنیت</h2></div>
            <ul class="text-small muted" style="padding-inline-start:1.1rem;margin:0">
                <li>تمام رمزها با bcrypt ذخیره می‌شوند.</li>
                <li>فرم‌ها با توکن CSRF محافظت می‌شوند.</li>
                <li>کنترل دسترسی در سرور و با سیاست Default-Deny اجرا می‌شود.</li>
                <li>پشتیبان‌گیری بدون اجرای دستور سیستمی انجام می‌شود.</li>
            </ul>
        </div>
    </div>
</div>
