<section class="card">
  <h2>تنظیمات کلینیک و White Label</h2>
  <p class="muted small">این تنظیمات بدون تغییر کد، در کل سامانه اعمال می‌شود.</p>
  <form method="post" action="<?= e(url('/admin/settings')) ?>" class="form-stack">
    <?= csrf_field() ?>
    <div class="form-grid">
      <label class="field">نام کلینیک *<input type="text" name="clinic_name" required value="<?= e(old('clinic_name', $current['clinic_name'] ?? '')) ?>"></label>
      <label class="field">نام برند<input type="text" name="brand_name" value="<?= e(old('brand_name', $current['brand_name'] ?? '')) ?>"></label>
      <label class="field">تلفن کلینیک<input type="text" name="clinic_phone" value="<?= e(old('clinic_phone', $current['clinic_phone'] ?? '')) ?>"></label>
      <label class="field">آدرس<input type="text" name="clinic_address" value="<?= e(old('clinic_address', $current['clinic_address'] ?? '')) ?>"></label>
      <label class="field">منطقه زمانی
        <select name="timezone">
          <option value="Asia/Tehran" <?= (($current['timezone'] ?? 'Asia/Tehran') === 'Asia/Tehran') ? 'selected' : '' ?>>Asia/Tehran</option>
          <option value="UTC" <?= (($current['timezone'] ?? '') === 'UTC') ? 'selected' : '' ?>>UTC</option>
        </select>
      </label>
      <label class="field">رنگ اصلی<input type="color" name="primary_color" value="<?= e(old('primary_color', $current['primary_color'] ?? '#0f766e')) ?>"></label>
      <label class="field">ساعت شروع کار<input type="time" name="clinic_open_time" value="<?= e(old('clinic_open_time', $current['clinic_open_time'] ?? '09:00')) ?>"></label>
      <label class="field">ساعت پایان کار<input type="time" name="clinic_close_time" value="<?= e(old('clinic_close_time', $current['clinic_close_time'] ?? '21:00')) ?>"></label>
      <label class="field">سقف حیوانات ویزیت‌نشده هر مشتری<input type="number" name="max_unvisited_pets" min="0" max="20" value="<?= e(old('max_unvisited_pets', $current['max_unvisited_pets'] ?? '3')) ?>"></label>
    </div>
    <button type="submit" class="btn btn-primary">ذخیره تنظیمات</button>
  </form>
</section>

<section class="card">
  <h2>اعلان‌های پیام‌رسان (تلگرام / بله)</h2>
  <p class="muted small">با فعال‌سازی، رویدادهای نوبت به چت‌های تعیین‌شده ارسال می‌شود: ثبت نوبت جدید، تأیید، لغو و تکمیل. توکن ربات فقط روی سرور ذخیره می‌شود و در لاگ اعلان‌ها نمایش داده نمی‌شود. چند شناسه چت را با ویرگول جدا کنید (مثلاً چت مدیر کلینیک و هر پزشک).</p>
  <?php $eventsSet = array_map('trim', explode(',', (string)($current['notify_events'] ?? ''))); $eventsDefault = (($current['notify_events'] ?? '') === '' || ($current['notify_events'] ?? '') === null); ?>
  <form method="post" action="<?= e(url('/admin/settings/notifications')) ?>" class="form-stack">
    <?= csrf_field() ?>
    <div class="form-grid">
      <label class="field checkbox-line"><input type="checkbox" name="notify_telegram_enabled" value="1" <?= (($current['notify_telegram_enabled'] ?? '0') === '1') ? 'checked' : '' ?>> فعال‌سازی اعلان تلگرام</label>
      <label class="field">توکن ربات تلگرام<input type="password" name="notify_telegram_bot_token" dir="ltr" autocomplete="off" value="<?= e(old('notify_telegram_bot_token', $current['notify_telegram_bot_token'] ?? '')) ?>" placeholder="123456789:AA..."></label>
      <label class="field">شناسه چت تلگرام (با ویرگول)<input type="text" name="notify_telegram_chat_ids" dir="ltr" value="<?= e(old('notify_telegram_chat_ids', $current['notify_telegram_chat_ids'] ?? '')) ?>" placeholder="-1001234567890, 123456789"></label>
      <label class="field checkbox-line"><input type="checkbox" name="notify_bale_enabled" value="1" <?= (($current['notify_bale_enabled'] ?? '0') === '1') ? 'checked' : '' ?>> فعال‌سازی اعلان بله</label>
      <label class="field">توکن ربات بله<input type="password" name="notify_bale_bot_token" dir="ltr" autocomplete="off" value="<?= e(old('notify_bale_bot_token', $current['notify_bale_bot_token'] ?? '')) ?>" placeholder="..."></label>
      <label class="field">شناسه چت بله (با ویرگول)<input type="text" name="notify_bale_chat_ids" dir="ltr" value="<?= e(old('notify_bale_chat_ids', $current['notify_bale_chat_ids'] ?? '')) ?>"></label>
    </div>
    <div class="field">
      <span>رویدادهای اعلان:</span>
      <?php foreach (['created' => 'ثبت نوبت', 'confirmed' => 'تأیید نوبت', 'cancelled' => 'لغو نوبت', 'completed' => 'تکمیل نوبت'] as $ev => $lbl): ?>
        <label class="checkbox-line" style="display:inline-flex;margin-left:16px"><input type="checkbox" name="event_<?= $ev ?>" value="1" <?= ($eventsDefault || in_array($ev, $eventsSet, true)) ? 'checked' : '' ?>> <?= e($lbl) ?></label>
      <?php endforeach; ?>
    </div>
    <div class="row-actions"><button type="submit" class="btn btn-primary">ذخیره تنظیمات اعلان</button></div>
  </form>
  <div class="row-actions" style="margin-top:12px">
    <form method="post" action="<?= e(url('/admin/settings/notifications/test')) ?>" class="inline-form">
      <?= csrf_field() ?><input type="hidden" name="channel" value="telegram">
      <button type="submit" class="btn btn-sm btn-ghost">ارسال پیام تست تلگرام</button>
    </form>
    <form method="post" action="<?= e(url('/admin/settings/notifications/test')) ?>" class="inline-form">
      <?= csrf_field() ?><input type="hidden" name="channel" value="bale">
      <button type="submit" class="btn btn-sm btn-ghost">ارسال پیام تست بله</button>
    </form>
    <a class="btn btn-sm btn-ghost" href="<?= e(url('/admin/notifications')) ?>">مشاهده لاگ اعلان‌ها</a>
  </div>
</section>
