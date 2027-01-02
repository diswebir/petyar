<?php
/** @var int $step */
/** @var string $version */
/** @var array<string,mixed> $state */
/** @var list<array> $checks */
/** @var string $error */
/** @var string $notice */
/** @var bool $allRequiredOk */
/** @var int $existingTables */
/** @var array<string,mixed> $db */
/** @var bool $finished */
/** @var bool $tokenGeneratedNow */
/** @var bool $allOk */
$stepLabels = [1 => 'خوشامد', 2 => 'بررسی محیط', 3 => 'دیتابیس', 4 => 'نصب دیتابیس', 5 => 'حساب مدیر', 6 => 'تنظیمات اولیه', 7 => 'بررسی نهایی', 8 => 'اتمام'];
?>
<ol class="steps-nav">
  <?php for ($i = 1; $i <= 8; $i++): ?>
    <li class="<?= $i < $step ? 'done' : ($i === $step ? 'current' : '') ?>"><?= fa_digits($i) ?>. <?= e($stepLabels[$i]) ?></li>
  <?php endfor; ?>
</ol>

<?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<?php if ($step === 1): ?>
  <h2>مرحله ۱: خوشامد و توکن نصب</h2>
  <p>نسخه سامانه: <strong><?= e($version) ?></strong></p>
  <p class="hint">برای امنیت، نصب فقط با توکن یک‌بارمصرف فایل <code>install.token</code> در پوشه <code>storage/app</code> (خارج از <code>public_html</code>) انجام می‌شود. در cPanel از File Manager آن فایل را باز کنید و مقدارش را اینجا وارد کنید.</p>
  <?php if (!empty($tokenGeneratedNow)): ?>
    <div class="alert alert-warning">فایل توکن در بسته وجود نداشت؛ یک توکن جدید ساخته شد. آن را در File Manager از مسیر <code>petyar_core/storage/app/install.token</code> بردارید.</div>
  <?php endif; ?>
  <form method="post" action="/install/token" class="form-stack">
    <label class="field"><span>توکن نصب</span><input type="text" name="token" required autocomplete="off" dir="ltr" style="text-align:left"></label>
    <button class="btn btn-primary" type="submit">ادامه به بررسی محیط</button>
  </form>

<?php elseif ($step === 2): ?>
  <h2>مرحله ۲: بررسی محیط سرور</h2>
  <table class="table"><thead><tr><th>بررسی</th><th>وضعیت</th><th>جزئیات</th></tr></thead><tbody>
  <?php foreach (($checks ?? []) as $c): ?>
    <tr>
      <td><?= e($c['label']) ?><?= !empty($c['required']) ? ' *' : '' ?></td>
      <td><span class="badge <?= $c['ok'] ? 'badge-success' : ($c['required'] ? 'badge-danger' : 'badge-warning') ?>"><?= $c['ok'] ? 'سالم' : 'مشکل' ?></span></td>
      <td dir="ltr" style="text-align:left"><?= e($c['detail'] ?? '') ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody></table>
  <p class="hint">* موارد ستاره‌دار الزامی هستند.</p>
  <form method="post" action="/install/environment">
    <input type="hidden" name="_install_token" value="<?= e($_COOKIE['petyar_install'] ?? '') ?>">
    <button class="btn btn-primary" type="submit" <?= empty($allRequiredOk) ? 'disabled' : '' ?>>ادامه به تنظیم دیتابیس</button>
  </form>

<?php elseif ($step === 3): ?>
  <h2>مرحله ۳: پیکربندی دیتابیس</h2>
  <p class="hint">در cPanel از بخش MySQL Databases یک دیتابیس و کاربر بسازید و اطلاعاتش را اینجا وارد کنید. برای تست محلی می‌توانید SQLite را انتخاب کنید.</p>
  <form method="post" action="/install/database" class="form-grid">
    <input type="hidden" name="_install_token" value="<?= e($_COOKIE['petyar_install'] ?? '') ?>">
    <label class="field"><span>نوع دیتابیس</span>
      <select name="driver" id="dbDriver">
        <option value="mysql" <?= (($db['driver'] ?? 'mysql') === 'mysql') ? 'selected' : '' ?>>MySQL / MariaDB (پیشنهادی cPanel)</option>
        <option value="sqlite" <?= (($db['driver'] ?? '') === 'sqlite') ? 'selected' : '' ?>>SQLite (فقط تست محلی)</option>
      </select>
    </label>
    <div class="mysql-fields form-grid-span">
      <label class="field"><span>میزبان (Host)</span><input type="text" name="host" value="<?= e($db['host'] ?? '127.0.0.1') ?>" dir="ltr"></label>
      <label class="field"><span>پورت</span><input type="text" name="port" value="<?= e($db['port'] ?? '3306') ?>" dir="ltr"></label>
      <label class="field"><span>نام دیتابیس</span><input type="text" name="name" value="<?= e($db['name'] ?? '') ?>" dir="ltr"></label>
      <label class="field"><span>نام کاربر دیتابیس</span><input type="text" name="user" value="<?= e($db['user'] ?? '') ?>" dir="ltr"></label>
      <label class="field"><span>رمز دیتابیس</span><input type="password" name="pass" value="" dir="ltr" autocomplete="new-password"></label>
    </div>
    <label class="field sqlite-fields"><span>مسیر فایل SQLite (نسبت به هسته)</span><input type="text" name="sqlite_path" value="<?= e($db['sqlite_path'] ?? 'storage/app/database.sqlite') ?>" dir="ltr"></label>
    <label class="field"><span>منطقه زمانی</span>
      <select name="timezone">
        <option value="Asia/Tehran" <?= (($db['timezone'] ?? 'Asia/Tehran') === 'Asia/Tehran') ? 'selected' : '' ?>>تهران (Asia/Tehran)</option>
        <option value="UTC" <?= (($db['timezone'] ?? '') === 'UTC') ? 'selected' : '' ?>>UTC</option>
      </select>
    </label>
    <div class="actions form-grid-span"><button class="btn btn-primary" type="submit">تست اتصال و ذخیره</button></div>
  </form>
  <script>
    (function(){var s=document.getElementById('dbDriver');function t(){var sqlite=s.value==='sqlite';document.querySelectorAll('.sqlite-fields').forEach(function(el){el.style.display=sqlite?'':'none'});document.querySelectorAll('.mysql-fields').forEach(function(el){el.style.display=sqlite?'none':''});}s.addEventListener('change',t);t();})();
  </script>

<?php elseif ($step === 4): ?>
  <h2>مرحله ۴: نصب جداول دیتابیس</h2>
  <?php if (($existingTables ?? 0) > 0): ?>
    <div class="alert alert-warning">در حال حاضر <?= fa_digits($existingTables) ?> جدول پتیار در دیتابیس وجود دارد. نصب مجدد آن‌ها را حذف می‌کند.</div>
  <?php endif; ?>
  <form method="post" action="/install/migrate" class="form-stack">
    <input type="hidden" name="_install_token" value="<?= e($_COOKIE['petyar_install'] ?? '') ?>">
    <?php if (($existingTables ?? 0) > 0): ?>
      <label class="field"><span>برای تأیید حذف و نصب مجدد، عبارت «نصب مجدد» را بنویسید</span><input type="text" name="confirm_clear" autocomplete="off"></label>
    <?php endif; ?>
    <button class="btn btn-primary" type="submit">ایجاد جداول و داده‌های اولیه</button>
  </form>

<?php elseif ($step === 5): ?>
  <h2>مرحله ۵: حساب مدیر سامانه</h2>
  <form method="post" action="/install/admin" class="form-grid">
    <input type="hidden" name="_install_token" value="<?= e($_COOKIE['petyar_install'] ?? '') ?>">
    <label class="field"><span>نام و نام خانوادگی مدیر</span><input type="text" name="full_name" required></label>
    <label class="field"><span>شماره موبایل مدیر (شناسه ورود)</span><input type="tel" name="mobile" required placeholder="۰۹۱۲…"></label>
    <label class="field"><span>نام کاربری (اختیاری)</span><input type="text" name="username" dir="ltr"></label>
    <label class="field"><span>ایمیل (اختیاری)</span><input type="email" name="email" dir="ltr"></label>
    <label class="field"><span>رمز عبور (حداقل ۱۰ نویسه، حرف+عدد)</span><input type="password" name="password" required autocomplete="new-password"></label>
    <label class="field"><span>تکرار رمز عبور</span><input type="password" name="password_confirmation" required autocomplete="new-password"></label>
    <div class="actions form-grid-span"><button class="btn btn-primary" type="submit">ایجاد حساب مدیر</button></div>
  </form>

<?php elseif ($step === 6): ?>
  <h2>مرحله ۶: تنظیمات اولیه کلینیک</h2>
  <form method="post" action="/install/settings" class="form-grid" enctype="multipart/form-data">
    <input type="hidden" name="_install_token" value="<?= e($_COOKIE['petyar_install'] ?? '') ?>">
    <label class="field"><span>نام مجموعه/کلینیک</span><input type="text" name="clinic_name" value="کلینیک دامپزشکی پتیار" required></label>
    <label class="field"><span>نام برند نمایشی</span><input type="text" name="brand_name" value="پتیار" required></label>
    <label class="field"><span>تلفن کلینیک</span><input type="text" name="phone"></label>
    <label class="field"><span>رنگ اصلی برند</span><input type="color" name="primary_color" value="#0F766E"></label>
    <label class="field form-grid-span"><span>نشانی کلینیک</span><input type="text" name="address"></label>
    <label class="field form-grid-span"><span>لوگو (اختیاری؛ png/jpg/svg/webp)</span><input type="file" name="logo" accept=".png,.jpg,.jpeg,.svg,.webp,.ico"></label>
    <div class="actions form-grid-span"><button class="btn btn-primary" type="submit">ذخیره تنظیمات اولیه</button></div>
  </form>

<?php elseif ($step === 7): ?>
  <h2>مرحله ۷: بررسی نهایی</h2>
  <table class="table"><tbody>
  <?php foreach (($checks ?? []) as $c): ?>
    <tr><td><?= e($c['label']) ?></td><td><span class="badge <?= $c['ok'] ? 'badge-success' : 'badge-danger' ?>"><?= $c['ok'] ? 'سالم' : 'مشکل' ?></span></td><td><?= e($c['detail'] ?? '') ?></td></tr>
  <?php endforeach; ?>
  </tbody></table>
  <div class="alert alert-warning">
    <strong>Cron Job در cPanel:</strong> پس از اتمام نصب، در cPanel ← Cron Jobs هر ۵ دقیقه این دستور را اضافه کنید:
    <code dir="ltr">/usr/local/bin/ea-php83 /home/PATH_TO/petyar_core/scripts/cron.php</code>
    <br>مسیر PHP و مسیر هسته را با هاست خود تطبیق دهید (در تنظیمات ← پشتیبان‌گیری راهنما هست).
  </div>
  <form method="post" action="/install/finish">
    <input type="hidden" name="_install_token" value="<?= e($_COOKIE['petyar_install'] ?? '') ?>">
    <button class="btn btn-primary" type="submit" <?= empty($allOk) ? 'disabled' : '' ?>>اتمام نصب و قفل سامانه</button>
  </form>

<?php elseif ($step === 8): ?>
  <h2>مرحله ۸: نصب تکمیل شد</h2>
  <div class="alert alert-success">سامانه پتیار با موفقیت نصب شد. مسیرهای نصب‌کننده (<code>/install</code>) اکنون مسدود هستند.</div>
  <p>گام بعدی: در cPanel یک Cron Job هر ۵ دقیقه برای اجرای <code>scripts/cron.php</code> بسازید (بکاپ زمان‌بندی‌شده و انقضای خودکار نوبت‌ها).</p>
  <a class="btn btn-primary" href="/login">ورود به سامانه</a>
<?php endif; ?>
