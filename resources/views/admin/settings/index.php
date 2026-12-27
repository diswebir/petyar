<?php
/** @var list<array> $settings */ /** @var array $health */
$byKey = [];
foreach ($settings as $row) { $byKey[(string)$row['setting_key']] = (string)$row['setting_value']; }
$val = static fn(string $k, string $default = '') => $byKey[$k] ?? $default;
$checked = static fn(string $k) => ($val($k) === 'true' || $val($k) === '1') ? 'checked' : '';
$ips = json_decode($val('security.admin_ip_whitelist', '[]'), true);
$ipsText = is_array($ips) ? implode("\n", $ips) : '';
?>
<h1 class="page-title">تنظیمات سامانه</h1>

<div class="card">
  <h2 class="section-title">وضعیت سلامت</h2>
  <div class="actions">
    <?php foreach ($health as $key => $check): ?>
      <span class="badge"><?= e($key) ?>: <?= !empty($check['ok']) ? '<span style="color:#166534">سالم</span>' : '<span style="color:#991B1B">مشکل</span>' ?></span>
    <?php endforeach; ?>
  </div>
</div>

<form method="post" action="/admin/settings" class="form-stack" style="max-width:920px" enctype="multipart/form-data">
  <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">

  <div class="card">
    <h2 class="section-title">کلینیک و برند</h2>
    <div class="form-grid">
      <label class="field"><span>نام کلینیک</span><input type="text" name="clinic_name" value="<?= e($val('clinic.name')) ?>"></label>
      <label class="field"><span>نام برند نمایشی</span><input type="text" name="brand_name" value="<?= e($val('brand.name', 'پتیار')) ?>"></label>
      <label class="field"><span>تلفن کلینیک</span><input type="text" name="clinic_phone" value="<?= e($val('clinic.phone')) ?>"></label>
      <label class="field"><span>ایمیل کلینیک</span><input type="email" name="clinic_email" dir="ltr" value="<?= e($val('clinic.email')) ?>"></label>
      <label class="field"><span>رنگ اصلی برند</span><input type="color" name="brand_primary_color" value="<?= e($val('brand.primary_color', '#0F766E')) ?>"></label>
      <label class="field"><span>لوگو (png/svg/jpg)</span><input type="file" name="logo" accept="image/*,.svg,.ico"></label>
      <label class="field form-grid-span"><span>نشانی کلینیک</span><input type="text" name="clinic_address" value="<?= e($val('clinic.address')) ?>"></label>
    </div>
  </div>

  <div class="card">
    <h2 class="section-title">رزرو و نوبت</h2>
    <div class="form-grid">
      <label class="field"><span>مهلت اعتبار نوبت در انتظار تأیید (ساعت)</span><input type="number" name="booking_pending_expiry_hours" min="1" value="<?= e($val('booking.pending_expiry_hours', '24')) ?>"></label>
      <label class="field"><span>حداقل مهلت ثبت نوبت قبل از شروع (دقیقه)</span><input type="number" name="booking_min_notice_minutes" min="0" value="<?= e($val('booking.min_notice_minutes', '60')) ?>"></label>
      <label class="field"><span>مهلت لغو توسط مشتری (ساعت قبل از نوبت)</span><input type="number" name="booking_customer_cancel_lead_hours" min="0" value="<?= e($val('booking.customer_cancel_lead_hours', '6')) ?>"></label>
      <label class="field"><span>سقف رزرو روزانه هر مشتری</span><input type="number" name="booking_max_daily_per_customer" min="1" value="<?= e($val('booking.max_daily_per_customer', '3')) ?>"></label>
      <label class="field"><span>سقف رزرو هفتگی هر مشتری</span><input type="number" name="booking_max_weekly_per_customer" min="1" value="<?= e($val('booking.max_weekly_per_customer', '7')) ?>"></label>
      <label class="field"><span>سقف رزرو فعال هر مشتری</span><input type="number" name="booking_max_active_per_customer" min="1" value="<?= e($val('booking.max_active_per_customer', '5')) ?>"></label>
      <label class="field checkbox-field"><input type="checkbox" name="booking_allow_non_assigned" value="1" <?= $checked('booking.allow_non_assigned_doctor') ?>> امکان رزرو با پزشک غیراختصاصی برای مشتری</label>
    </div>
  </div>

  <div class="card">
    <h2 class="section-title">حیوانات و تقویم</h2>
    <div class="form-grid">
      <label class="field"><span>سقف حیوان ویزیت‌نشده هر مشتری</span><input type="number" name="pet_max_unvisited_per_customer" min="1" value="<?= e($val('pet.max_unvisited_per_customer', '3')) ?>"></label>
      <label class="field checkbox-field"><input type="checkbox" name="calendar_persian_digits" value="1" <?= $checked('calendar.use_persian_digits') ?>> ارقام فارسی در رابط کاربری</label>
    </div>
  </div>

  <div class="card">
    <h2 class="section-title">امنیت مدیر</h2>
    <div class="form-grid">
      <label class="field checkbox-field"><input type="checkbox" name="admin_ip_whitelist_enabled" value="1" <?= $checked('security.admin_ip_whitelist_enabled') ?>> فعال‌سازی لیست سفید IP برای مدیر</label>
      <label class="field form-grid-span"><span>IPهای مجاز (هر IP در یک خط یا با ویرگول)</span><textarea name="admin_ip_whitelist" rows="3" dir="ltr"><?= e($ipsText) ?></textarea></label>
    </div>
    <p class="hint">IP فعلی شما: <code dir="ltr"><?= e($_SERVER['REMOTE_ADDR'] ?? '—') ?></code> — اگر لیست سفید فعال است، حتماً IP خود را در آن نگه دارید وگرنه قفل می‌شوید.</p>
  </div>

  <div class="card">
    <h2 class="section-title">پشتیبان‌گیری زمان‌بندی‌شده</h2>
    <div class="form-grid">
      <label class="field checkbox-field"><input type="checkbox" name="backup_enabled" value="1" <?= $checked('backup.enabled') ?>> فعال</label>
      <label class="field"><span>برنامه</span>
        <select name="backup_schedule">
          <option value="daily" <?= $val('backup.schedule', 'daily') === 'daily' ? 'selected' : '' ?>>روزانه</option>
          <option value="weekly" <?= $val('backup.schedule') === 'weekly' ? 'selected' : '' ?>>هفتگی</option>
        </select></label>
      <label class="field"><span>ساعت اجرا</span><input type="time" name="backup_time" value="<?= e($val('backup.time', '03:00')) ?>"></label>
      <label class="field"><span>نگه‌داری (روز)</span><input type="number" name="backup_retention_days" min="1" value="<?= e($val('backup.retention_days', '30')) ?>"></label>
      <label class="field"><span>حداکثر تعداد نگه‌داری‌شده</span><input type="number" name="backup_max_retained" min="1" value="<?= e($val('backup.max_retained', '10')) ?>"></label>
    </div>
    <p class="hint">Cron در cPanel (هر ۵ دقیقه): <code dir="ltr">ea-php83 /home/USER/petyar_core/scripts/cron.php</code> — مسیر را با هاست خود تطبیق دهید.</p>
  </div>

  <div class="card">
    <h2 class="section-title">ارسال پشتیبان به پیام‌رسان‌ها</h2>
    <div class="form-grid">
      <label class="field checkbox-field"><input type="checkbox" name="backup_telegram_enabled" value="1" <?= $checked('backup.telegram_enabled') ?>> ارسال به تلگرام فعال است</label>
      <label class="field"><span>توکن ربات تلگرام (خالی = بدون تغییر)</span><input type="password" name="backup_telegram_bot_token" dir="ltr" autocomplete="new-password" placeholder="<?= $val('backup.telegram_bot_token') !== '' ? 'تنظیم شده — برای تغییر وارد کنید' : '' ?>"></label>
      <label class="field"><span>شناسه چت تلگرام</span><input type="text" name="backup_telegram_chat_id" dir="ltr" value="<?= e($val('backup.telegram_chat_id')) ?>"></label>
      <label class="field checkbox-field"><input type="checkbox" name="backup_bale_enabled" value="1" <?= $checked('backup.bale_enabled') ?>> ارسال به بله فعال است</label>
      <label class="field"><span>توکن ربات بله (خالی = بدون تغییر)</span><input type="password" name="backup_bale_bot_token" dir="ltr" autocomplete="new-password" placeholder="<?= $val('backup.bale_bot_token') !== '' ? 'تنظیم شده — برای تغییر وارد کنید' : '' ?>"></label>
      <label class="field"><span>شناسه چت بله</span><input type="text" name="backup_bale_chat_id" dir="ltr" value="<?= e($val('backup.bale_chat_id')) ?>"></label>
      <label class="field"><span>سقف حجم ارسال (مگابایت)</span><input type="number" name="backup_messenger_max_mb" min="1" value="<?= e($val('backup.messenger_max_mb', '45')) ?>"></label>
    </div>
    <p class="hint">بکاپ‌های بزرگ‌تر از سقف با وضعیت «عبور از سقف حجم» ثبت می‌شوند و ارسال نمی‌شوند. توکن‌ها پس از ذخیره فقط برای مدیر قابل مشاهده‌اند و در خروجی‌ها ماسک می‌شوند.</p>
  </div>

  <div class="actions">
    <button class="btn btn-primary" type="submit">ذخیره تنظیمات</button>
  </div>
</form>
