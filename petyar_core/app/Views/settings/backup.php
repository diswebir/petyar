<section class="card">
  <div class="card-head">
    <h2>پشتیبان‌گیری از دیتابیس</h2>
    <form method="post" action="<?= e(url('/admin/backup/create')) ?>" class="inline-form" data-confirm="نسخه پشتیبان تازه ساخته شود؟">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-primary">ساخت نسخه پشتیبان جدید (SQL)</button>
    </form>
  </div>
  <p class="muted small">بکاپ با موتور داخلی PHP ساخته می‌شود (بدون mysqldump یا SSH). فایل در پوشه خصوصی سرور نگه‌داری می‌شود و فقط مدیر دانلود می‌کند. برای بازیابی، فایل SQL را در phpMyAdmin روی یک دیتابیس خالی وارد کنید (راهنما در README).</p>
  <div class="table-wrap"><table>
    <thead><tr><th>فایل</th><th>حجم</th><th>تاریخ ساخت</th><th>ساخته‌شده توسط</th><th>دانلود</th></tr></thead>
    <tbody>
    <?php if (!$runs): ?><tr><td colspan="5" class="empty">هنوز بکاپی ساخته نشده است.</td></tr><?php endif; ?>
    <?php foreach ($runs as $b): ?>
      <tr>
        <td dir="ltr"><?= e($b['filename']) ?></td>
        <td><?= !empty($b['file_size']) ? e(fa_digits(number_format((int)($b['file_size'] / 1024), 1))) . ' KB' : '—' ?></td>
        <td><?= e(fa_datetime($b['created_at'])) ?></td>
        <td><?= e($b['created_by_name'] ?? 'سیستم') ?></td>
        <td><a class="btn btn-sm btn-ghost" href="<?= e(url('/admin/backup/' . $b['id'] . '/download')) ?>">دانلود</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</section>
