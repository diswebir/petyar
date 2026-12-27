<?php page_title('پشتیبان‌گیری'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">پشتیبان‌گیری</h1>
        <p class="page-head__desc">پشتیبان کامل پایگاه داده با موتور Pure-PHP (بدون mysqldump و exec).</p>
    </div>
    <div class="page-actions">
        <form method="post" action="<?= e(url('/admin/backups')) ?>">
            <?= csrf_field() ?>
            <button class="btn" type="submit"><?= icon('database') ?> ایجاد پشتیبان جدید</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card__head"><h2 class="card__title">پشتیبان‌های موجود</h2></div>
    <?php if ($backups === []): ?>
        <div class="empty"><?= icon('database') ?><div>هنوز پشتیبانی ایجاد نشده است.</div></div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>فایل</th><th>حجم</th><th>وضعیت</th><th>چکسام</th><th>تاریخ</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($backups as $backup): ?>
                    <tr>
                        <td dir="ltr" class="text-small"><?= e($backup['filename']) ?></td>
                        <td><?= fa_num(number_format(((int) $backup['size_bytes']) / 1024, 1)) ?> KB</td>
                        <td><span class="badge badge--success"><?= e((string) $backup['status']) ?></span></td>
                        <td class="text-small" dir="ltr"><?= e(substr((string) ($backup['checksum'] ?? ''), 0, 12)) ?></td>
                        <td class="nowrap"><?= e(jdatetime($backup['created_at'])) ?></td>
                        <td><a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/backups/' . $backup['id'] . '/download')) ?>"><?= icon('download', 'icon icon--sm') ?> دانلود</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card__head"><h2 class="card__title">پشتیبان‌گیری خودکار با Cron</h2></div>
    <p class="text-small muted">
        برای پشتیبان‌گیری خودکار، در cPanel بخش Cron Jobs یک وظیفه روزانه با دستور زیر بسازید
        (مسیرها را با مسیر واقعی هاست جایگزین کنید):
    </p>
    <pre class="text-small" dir="ltr" style="background:#0b3b34;color:#d5f5ee;padding:.8rem;border-radius:10px;overflow:auto">/usr/local/bin/php -q /home/USER/petyar_core/bin/console cron:run</pre>
    <p class="text-small muted mb-0">
        این دستور هم نوبت‌های منقضی را به‌روزرسانی می‌کند و هم در صورت فعال بودن، پشتیبان جدید می‌سازد.
        فایل‌ها در پوشه <code><?= e($directory) ?></code> ذخیره می‌شوند و مستقیماً قابل دانلود هستند.
    </p>
</div>
