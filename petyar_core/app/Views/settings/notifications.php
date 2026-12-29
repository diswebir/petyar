<?php $channelLabels = ['telegram' => 'تلگرام', 'bale' => 'بله']; ?>
<section class="card">
  <h2>لاگ اعلان‌های پیام‌رسان</h2>
  <p class="muted small">هر تلاش ارسال تلگرام/بله اینجا ثبت می‌شود. توکن ربات در این لاگ نمایش داده نمی‌شود و ارسال ناموفق هرگز رزرو نوبت را متوقف نمی‌کند.</p>
  <?php if (!$rows): ?>
    <p class="empty">هنوز هیچ اعلانی ارسال نشده است. برای شروع، از صفحه تنظیمات کلینیک اعلان تلگرام یا بله را فعال کنید.</p>
  <?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>زمان</th><th>کانال</th><th>رویداد</th><th>شناسه چت</th><th>وضعیت</th><th>خطای ارسال</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= e(fa_datetime((string)$r['created_at'])) ?></td>
        <td><?= e($channelLabels[$r['channel']] ?? $r['channel']) ?></td>
        <td><?= e($eventLabels[$r['event_type']] ?? $r['event_type']) ?></td>
        <td dir="ltr"><?= e($r['chat_id']) ?></td>
        <td><span class="badge <?= $r['status'] === 'sent' ? 'badge-completed' : 'badge-cancelled' ?>"><?= $r['status'] === 'sent' ? 'ارسال شد' : 'ناموفق' ?></span></td>
        <td><?= e($r['error_message'] ?? '—') ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</section>
