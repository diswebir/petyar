<section class="card">
  <h2>لاگ ممیزی (آخرین ۱۰۰ رکورد)</h2>
  <div class="table-wrap"><table>
    <thead><tr><th>زمان</th><th>کاربر</th><th>عملیات</th><th>شرح</th><th>IP</th></tr></thead>
    <tbody>
    <?php if (!$rows): ?><tr><td colspan="5" class="empty">رکوردی ثبت نشده است.</td></tr><?php endif; ?>
    <?php foreach ($rows as $r): ?>
      <tr><td><?= e(fa_datetime($r['created_at'])) ?></td><td><?= e($r['user_name'] ?? 'سیستم') ?></td><td dir="ltr"><?= e($r['action']) ?></td><td><?= e($r['description'] ?? '') ?></td><td dir="ltr"><?= e($r['ip_address'] ?? '—') ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</section>
