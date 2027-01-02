<?php /** @var list<array> $backups */ /** @var bool $hasPassphrase */ /** @var bool $backupEnabled */ ?>
<h1 class="page-title">پشتیبان‌گیری</h1>

<div class="alert alert-warning">
  بکاپ‌ها در حافظه خصوصی سرور (خارج از <code>public_html</code>) ذخیره می‌شوند. دانلود آن‌ها پس از احراز هویت مدیر انجام می‌شود.
  زمان‌بندی خودکار: <?= $backupEnabled ? '<strong>فعال</strong>' : '<span class="badge">غیرفعال — از تنظیمات فعال کنید</span>' ?> (Cron هر ۵ دقیقه، <code>scripts/cron.php</code>).
</div>

<div class="grid-2">
  <div class="card">
    <h2 class="section-title">تهیه پشتیبان دستی</h2>
    <form method="post" action="/admin/backups" class="form-stack">
      <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
      <label class="field checkbox-field"><input type="checkbox" name="include_files" value="1" checked> شامل فایل‌های بارگذاری‌شده (تصاویر و مدارک)</label>
      <label class="field checkbox-field"><input type="checkbox" name="encrypted" value="1" <?= $hasPassphrase ? 'checked' : '' ?>> رمزنگاری‌شده (AES-256)</label>
      <?php if (!$hasPassphrase): ?>
        <p class="hint">ابتدا در فرم روبه‌رو «کلید بازیابی» تعریف کنید تا رمزنگاری فعال شود.</p>
      <?php else: ?>
        <label class="field"><span>کلید بازیابی (برای رمزنگاری)</span><input type="password" name="passphrase" autocomplete="current-password"></label>
      <?php endif; ?>
      <button class="btn btn-primary" type="submit">تهیه پشتیبان</button>
    </form>
  </div>

  <div class="card">
    <h2 class="section-title"><?= $hasPassphrase ? 'تغییر کلید بازیابی' : 'تعریف کلید بازیابی' ?></h2>
    <form method="post" action="/admin/backups/passphrase" class="form-stack">
      <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
      <label class="field"><span>کلید بازیابی جدید (حداقل ۱۲ نویسه)</span><input type="password" name="passphrase" required autocomplete="new-password"></label>
      <label class="field"><span>تکرار کلید</span><input type="password" name="passphrase_confirmation" required autocomplete="new-password"></label>
      <button class="btn btn-secondary" type="submit">ذخیره کلید</button>
    </form>
    <p class="hint">کلید بازیابی جایی ذخیره نمی‌شود؛ فقط تأییدیه آن نگه‌داری می‌شود. بدون آن، بکاپ‌های رمزنگاری‌شده قابل بازیابی نیستند. آن را در جای امن (مدیر رمزها) نگه دارید.</p>
  </div>
</div>

<div class="card">
  <h2 class="section-title">فهرست پشتیبان‌ها</h2>
  <?php if ($backups === []): ?>
    <p class="empty">هنوز پشتیبان تهیه نشده است.</p>
  <?php else: ?>
    <div class="table-wrap" style="border:0;box-shadow:none"><table class="table">
      <thead><tr><th>نام فایل</th><th>نوع تهیه</th><th>رمزنگاری</th><th>حجم</th><th>وضعیت</th><th>زمان تکمیل</th><th>عملیات</th></tr></thead>
      <tbody>
      <?php foreach ($backups as $b): ?>
        <tr>
          <td dir="ltr" style="text-align:right"><code><?= e($b['file_name']) ?></code></td>
          <td><?= e($b['trigger_type'] ?? '') ?></td>
          <td><?= ((int)($b['is_encrypted'] ?? 0) === 1) ? '<span class="badge badge-primary">AES-256</span>' : '<span class="badge">بدون رمز</span>' ?></td>
          <td><?= !empty($b['size_bytes']) ? fa_digits(number_format((int)$b['size_bytes'] / 1024, 1)) . ' KB' : '—' ?></td>
          <td><?= ($b['status'] ?? '') === 'completed' ? '<span class="badge badge-success">موفق</span>' : '<span class="badge badge-danger">' . e($b['status'] ?? '') . '</span>' ?><?php if (!empty($b['error_message'])): ?><br><small class="muted"><?= e($b['error_message']) ?></small><?php endif; ?></td>
          <td><?= !empty($b['completed_at']) ? jalali((string)$b['completed_at'], 'Y/m/d H:i') : '—' ?></td>
          <td><span class="actions">
            <?php if (($b['status'] ?? '') === 'completed'): ?><a class="btn btn-sm btn-secondary" href="/admin/backups/<?= (int)$b['id'] ?>/download">دانلود</a><?php endif; ?>
            <?php if (($b['status'] ?? '') === 'completed'): ?>
            <form method="post" action="/admin/backups/<?= (int)$b['id'] ?>/verify" class="actions">
              <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
              <input type="password" name="passphrase" placeholder="کلید بازیابی (برای رمزنگاری‌شده)" autocomplete="current-password" style="border:1px solid var(--border);border-radius:8px;padding:.3rem .5rem;font-size:.8rem;max-width:190px">
              <button class="btn btn-sm" type="submit">راستی‌آزمایی</button>
            </form>
            <?php endif; ?>
            <form method="post" action="/admin/backups/<?= (int)$b['id'] ?>/delete" data-confirm="این پشتیبان حذف شود؟"><input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>"><button class="btn btn-sm btn-danger" type="submit">حذف</button></form>
          </span></td>
        </tr>
      <?php endforeach; ?>
      </tbody></table></div>
  <?php endif; ?>
  <div class="alert alert-warning">بازیابی از طریق اسکریپت خط فرمان روی سرور انجام می‌شود (برای امنیت، بازیابی تحت وب یک‌کلیکه وجود ندارد). دستور کار:
    <br><code dir="ltr">php /home/USER/petyar_core/scripts/restore.php --file=/home/USER/petyar_core/storage/app/backups/FILE.zip --confirm=RESTORE</code>
    <br>اسکریپت پیش از بازیابی یک بکاپ ایمنی می‌گیرد و بدون <code>--confirm=RESTORE</code> اجرا نمی‌شود. برای فایل رمزنگاری‌شده <code dir="ltr">--passphrase=...</code> لازم است.</div>
</div>
