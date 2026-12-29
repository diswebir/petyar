<?php $stepNum = (int)($step ?? 1); ?>

<?php if ($stepNum === 1): ?>
  <h2>خوش آمدید — گام ۱ از ۸: توکن نصب</h2>
  <p>برای امنیت، نصب فقط با یک <strong>توکن یک‌بارمصرف</strong> انجام می‌شود. این توکن داخل فایل زیر روی هاست شما ساخته شده است:</p>
  <div class="code-box"><?= e($tokenPathDisplay ?? 'storage/app/install.token') ?></div>
  <p>در cPanel وارد <strong>File Manager</strong> شوید، به پوشه بالا بروید (گزینه <em>Show Hidden Files</em> را در صورت نیاز فعال کنید)، فایل <span class="ltr">install.token</span> را باز کنید و کد داخل آن را اینجا وارد کنید. این فایل از بیرون قابل دسترسی نیست.</p>
  <form method="post" action="<?= e(url('/install/token')) ?>" class="form-stack" style="max-width:420px">
    <?= csrf_field() ?>
    <label>توکن نصب
      <input type="text" name="install_token" required class="ltr" autocomplete="off" placeholder="XXXXXX-XXXXXX-XXXXXX">
    </label>
    <button type="submit" class="btn btn-primary">تأیید توکن و شروع نصب</button>
  </form>
  <div class="notice-box">
    <strong>پیش‌نیازها:</strong> PHP نسخه 8.2 یا بالاتر، دیتابیس MySQL (در cPanel از بخش MySQL Databases ساخته می‌شود) و چند دقیقه زمان. هیچ دستور SSH یا ترمینالی لازم نیست.
  </div>

<?php elseif ($stepNum === 2): ?>
  <h2>گام ۲ از ۸: بررسی محیط</h2>
  <p class="muted">موارد قرمز باید حتماً سبز شوند. موارد زرد/اختیاری برای بعضی حالت‌ها لازم‌اند.</p>
  <ul class="check-list">
    <?php foreach (($checks ?? []) as $c): $cls = $c['ok'] ? 'check-ok' : ($c['required'] ? 'check-fail' : 'check-warn'); ?>
      <li class="<?= $cls ?>">
        <span class="check-dot"><?= $c['ok'] ? '✓' : ($c['required'] ? '!' : '•') ?></span>
        <span><strong><?= e($c['label']) ?></strong><br><span class="muted small"><?= e($c['detail']) ?></span></span>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php $requiredOk = true; foreach (($checks ?? []) as $c) { if ($c['required'] && !$c['ok']) $requiredOk = false; } ?>
  <div class="row-actions" style="margin-top:16px">
    <?php if ($requiredOk): ?>
      <a class="btn btn-primary" href="<?= e(url('/install/database')) ?>">ادامه — تنظیم دیتابیس</a>
    <?php else: ?>
      <span class="alert alert-error" style="display:inline-block">ابتدا موارد اجباری بالا را اصلاح کنید و صفحه را تازه‌سازی کنید.</span>
    <?php endif; ?>
  </div>

<?php elseif ($stepNum === 3): $dbSel = $db ?? []; ?>
  <h2>گام ۳ از ۸: تنظیم دیتابیس</h2>
  <p class="muted">در cPanel ابتدا از بخش <strong>MySQL® Databases</strong> یک دیتابیس و کاربر بسازید و هر سه را به هم وصل کنید (ALL PRIVILEGES). سپس اطلاعات را اینجا وارد کنید.</p>
  <form method="post" action="<?= e(url('/install/database')) ?>" class="form-stack">
    <?= csrf_field() ?>
    <div class="radio-cards">
      <label class="radio-card">
        <input type="radio" name="driver" value="mysql" <?= (($dbSel['driver'] ?? 'mysql') === 'mysql') ? 'checked' : '' ?>>
        <strong>MySQL / MariaDB</strong><br><span class="muted small">پیشنهاد اصلی برای cPanel (پایدارترین گزینه)</span>
      </label>
      <label class="radio-card">
        <input type="radio" name="driver" value="sqlite" <?= (($dbSel['driver'] ?? '') === 'sqlite') ? 'checked' : '' ?>>
        <strong>SQLite</strong><br><span class="muted small">بدون دیتابیس جدا؛ مناسب دمو، تست و کلینیک‌های خیلی کوچک</span>
      </label>
    </div>
    <div data-driver-panel="mysql"<?= (($dbSel['driver'] ?? 'mysql') === 'sqlite') ? ' style="display:none"' : '' ?>>
      <div class="form-grid">
        <label class="field">HOST<input type="text" name="db_host" dir="ltr" value="<?= e(old('db_host', $dbSel['host'] ?? '127.0.0.1')) ?>"></label>
        <label class="field">پورت<input type="number" name="db_port" dir="ltr" value="<?= e(old('db_port', $dbSel['port'] ?? '3306')) ?>"></label>
        <label class="field">نام دیتابیس<input type="text" name="db_name" data-required="1" dir="ltr" value="<?= e(old('db_name', $dbSel['dbname'] ?? '')) ?>" placeholder="مثلاً cpaneluser_petyar"></label>
        <label class="field">کاربر دیتابیس<input type="text" name="db_user" data-required="1" dir="ltr" value="<?= e(old('db_user', $dbSel['username'] ?? '')) ?>"></label>
        <label class="field span-2">رمز دیتابیس<input type="password" name="db_pass" dir="ltr" autocomplete="new-password"></label>
      </div>
    </div>
    <div data-driver-panel="sqlite"<?= (($dbSel['driver'] ?? '') === 'sqlite') ? '' : ' style="display:none"' ?>>
      <label class="field">مسیر فایل دیتابیس (روی سرور)
        <input type="text" name="sqlite_path" dir="ltr" value="<?= e(old('sqlite_path', $dbSel['path'] ?? '')) ?>" placeholder="خالی بگذارید تا خودکار ساخته شود">
      </label>
      <p class="muted small">اگر خالی باشد فایل به‌صورت خودکار در <span class="ltr">storage/database.sqlite</span> ساخته می‌شود.</p>
    </div>
    <button type="submit" class="btn btn-primary">تست اتصال و ادامه</button>
  </form>

<?php elseif ($stepNum === 4): ?>
  <h2>گام ۴ از ۸: ایجاد جداول دیتابیس</h2>
  <?php if (($dbSummary['driver'] ?? '') === 'sqlite'): ?>
    <p>دیتابیس SQLite در مسیر زیر آماده نصب است:</p>
    <div class="code-box"><?= e($dbSummary['path'] ?? '') ?></div>
  <?php else: ?>
    <p>جداول در دیتابیس <span dir="ltr"><?= e($dbSummary['dbname'] ?? '') ?></span> روی <span dir="ltr"><?= e($dbSummary['host'] ?? '') ?></span> ساخته می‌شوند.</p>
  <?php endif; ?>
  <?php if (($existingTables ?? 0) > 0): ?>
    <div class="alert alert-warning">این دیتابیس از قبل <?= fa_digits((string)$existingTables) ?> جدول دارد. نصب روی آن جداول پتیار را می‌سازد/به‌روز می‌کند؛ اگر دیتابیس متعلق به سیستم دیگری است، گزینه پاک‌سازی را بزنید (اطلاعات قبلی حذف می‌شود).</div>
  <?php endif; ?>
  <form method="post" action="<?= e(url('/install/migrate')) ?>" class="form-stack" data-confirm="آیا از ایجاد جداول مطمئن هستید؟">
    <?= csrf_field() ?>
    <?php if (($existingTables ?? 0) > 0): ?>
      <label class="field checkbox-line"><input type="checkbox" name="force" value="1"> جداول موجود پتیار پاک‌سازی و نصب تازه انجام شود</label>
    <?php endif; ?>
    <button type="submit" class="btn btn-primary">ایجاد جداول و داده‌های پایه</button>
  </form>

<?php elseif ($stepNum === 5): ?>
  <h2>گام ۵ از ۸: ساخت حساب مدیر</h2>
  <p class="muted">این حساب، مدیر اصلی سامانه است. رمز پیش‌فرضی وجود ندارد؛ قوی انتخاب کنید و آن را نزد خود نگه دارید.</p>
  <form method="post" action="<?= e(url('/install/admin')) ?>" class="form-stack">
    <?= csrf_field() ?>
    <div class="form-grid">
      <label class="field">نام و نام خانوادگی مدیر *<input type="text" name="full_name" required value="<?= e(old('full_name')) ?>"></label>
      <label class="field">شماره موبایل * (برای ورود)<input type="tel" name="mobile" required dir="ltr" value="<?= e(old('mobile')) ?>" placeholder="09123456789"></label>
      <label class="field">نام کاربری (اختیاری)<input type="text" name="username" dir="ltr" value="<?= e(old('username')) ?>"></label>
      <label class="field">ایمیل (اختیاری)<input type="email" name="email" dir="ltr" value="<?= e(old('email')) ?>"></label>
      <label class="field">رمز عبور (حداقل ۱۰ کاراکتر، حرف + عدد)<input type="password" name="password" required autocomplete="new-password"></label>
      <label class="field">تکرار رمز عبور<input type="password" name="password_confirmation" required autocomplete="new-password"></label>
    </div>
    <button type="submit" class="btn btn-primary">ساخت حساب مدیر و ادامه</button>
  </form>

<?php elseif ($stepNum === 6): $cur = $current ?? []; ?>
  <h2>گام ۶ از ۸: تنظیمات اولیه کلینیک</h2>
  <form method="post" action="<?= e(url('/install/settings')) ?>" class="form-stack">
    <?= csrf_field() ?>
    <div class="form-grid">
      <label class="field">نام کلینیک *<input type="text" name="clinic_name" required value="<?= e(old('clinic_name', $cur['clinic_name'] ?? 'کلینیک دامپزشکی پتیار')) ?>"></label>
      <label class="field">نام برند (نمایش در سامانه) *<input type="text" name="brand_name" required value="<?= e(old('brand_name', $cur['brand_name'] ?? 'پتیار')) ?>"></label>
      <label class="field">تلفن کلینیک<input type="text" name="clinic_phone" value="<?= e(old('clinic_phone', $cur['clinic_phone'] ?? '')) ?>"></label>
      <label class="field">منطقه زمانی
        <select name="timezone">
          <option value="Asia/Tehran" <?= (($cur['timezone'] ?? 'Asia/Tehran') === 'Asia/Tehran') ? 'selected' : '' ?>>Asia/Tehran (تهران)</option>
          <option value="UTC" <?= (($cur['timezone'] ?? '') === 'UTC') ? 'selected' : '' ?>>UTC</option>
        </select>
      </label>
      <label class="field span-2">آدرس کلینیک<input type="text" name="clinic_address" value="<?= e(old('clinic_address', $cur['clinic_address'] ?? '')) ?>"></label>
      <label class="field">ساعت شروع کار<input type="time" name="clinic_open_time" value="<?= e(old('clinic_open_time', $cur['clinic_open_time'] ?? '09:00')) ?>"></label>
      <label class="field">ساعت پایان کار<input type="time" name="clinic_close_time" value="<?= e(old('clinic_close_time', $cur['clinic_close_time'] ?? '21:00')) ?>"></label>
      <label class="field">سقف حیوانات ویزیت‌نشده هر مشتری<input type="number" name="max_unvisited_pets" min="0" max="20" value="<?= e(old('max_unvisited_pets', $cur['max_unvisited_pets'] ?? '3')) ?>"></label>
      <label class="field">رنگ اصلی سامانه<input type="color" name="primary_color" value="<?= e(old('primary_color', $cur['primary_color'] ?? '#0f766e')) ?>"></label>
    </div>
    <button type="submit" class="btn btn-primary">ذخیره تنظیمات و ادامه به بررسی نهایی</button>
  </form>

<?php elseif ($stepNum === 7): ?>
  <h2>گام ۷ از ۸: بررسی نهایی</h2>
  <p>با زدن دکمه زیر، فایل تنظیمات امن ساخته می‌شود و سلامت نصب (اتصال دیتابیس، جداول، حساب مدیر و مجوز پوشه‌ها) بررسی می‌گردد.</p>
  <?php if (!empty($checks)): ?>
    <ul class="check-list">
      <?php foreach ($checks as $c): ?>
        <li class="<?= $c['ok'] ? 'check-ok' : 'check-fail' ?>"><span class="check-dot"><?= $c['ok'] ? '✓' : '!' ?></span><span><strong><?= e($c['label']) ?></strong><br><span class="muted small"><?= e($c['detail']) ?></span></span></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
  <form method="post" action="<?= e(url('/install/verify')) ?>" class="form-stack" style="margin-top:14px">
    <?= csrf_field() ?>
    <input type="hidden" name="timezone" value="Asia/Tehran">
    <button type="submit" class="btn btn-primary">نوشتن تنظیمات و اجرای بررسی نهایی</button>
  </form>

<?php elseif ($stepNum === 8): ?>
  <h2>🎉 گام ۸ از ۸: پایان نصب</h2>
  <p>همه بررسی‌ها موفق بود. با پایان نصب:</p>
  <ul>
    <li>نصب‌کننده قفل می‌شود و آدرس <span class="ltr">/install</span> دیگر در دسترس نیست.</li>
    <li>توکن نصب حذف می‌شود.</li>
  </ul>
  <h3>پیشنهاد: تنظیم Cron Job در cPanel</h3>
  <p>برای پاک‌سازی خودکار داده‌های قدیمی ورود، در بخش <strong>Cron Jobs</strong> در cPanel یک کار روزانه با فرمان زیر بسازید (مسیر را با مسیر واقعی روی هاست خودتان جایگزین کنید):</p>
  <div class="code-box">0 3 * * * /usr/local/bin/php /home/USERNAME/<?= e($coreName ?? 'petyar_core') ?>/scripts/cron.php &gt;/dev/null 2&gt;&amp;1</div>
  <form method="post" action="<?= e(url('/install/finish')) ?>" data-confirm="نصب نهایی شود؟">
    <?= csrf_field() ?>
    <button type="submit" class="btn btn-primary btn-block" style="margin-top:14px">پایان نصب و ورود به سامانه</button>
  </form>
<?php endif; ?>
