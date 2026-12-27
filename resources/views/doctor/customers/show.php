<?php /** @var array $customer */ /** @var list<array> $pets */ /** @var list<array> $notes */ ?>
<div class="page-head">
  <h1 class="page-title"><?= e(($customer['first_name'] ?? '') . ' ' . ($customer['last_name'] ?? '')) ?></h1>
  <span class="badge"><?= e($customer['customer_code'] ?? '') ?></span>
  <span class="spacer"></span>
  <a class="btn btn-ghost" href="/doctor/customers">بازگشت</a>
</div>
<div class="card">
  <dl class="detail-grid">
    <div><dt>موبایل</dt><dd><?= fa_digits($customer['mobile'] ?? '') ?></dd></div>
    <div><dt>ایمیل</dt><dd><?= e($customer['email'] ?? '—') ?></dd></div>
    <div><dt>تلفن دوم</dt><dd><?= fa_digits($customer['phone_secondary'] ?? '') ?: '—' ?></dd></div>
  </dl>
</div>
<div class="card">
  <h2 class="section-title">حیوانات</h2>
  <?php if ($pets === []): ?><p class="empty">حیوانی ثبت نشده است.</p>
  <?php else: ?>
    <div class="table-wrap" style="border:0;box-shadow:none"><table class="table">
      <thead><tr><th>نام</th><th>کد</th><th>نوع</th><th>وضعیت ویزیت</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($pets as $p): ?>
        <tr><td><?= e($p['name']) ?></td><td><code><?= e($p['pet_code']) ?></code></td><td><?= e($p['type_name'] ?? '') ?></td>
        <td><?= ($p['visit_status'] ?? '') === 'visited' ? '<span class="badge badge-success">ویزیت‌شده</span>' : '<span class="badge badge-warning">ویزیت‌نشده</span>' ?></td>
        <td><a class="btn btn-sm btn-secondary" href="/pets/<?= (int)$p['id'] ?>/medical">پرونده پزشکی</a></td></tr>
      <?php endforeach; ?>
      </tbody></table></div>
  <?php endif; ?>
</div>
<?php if ($notes !== []): ?>
<div class="card">
  <h2 class="section-title">یادداشت‌های داخلی پذیرش</h2>
  <ul class="list-plain">
  <?php foreach ($notes as $n): ?><li><?= nl2br(e($n['body'])) ?> <small class="muted">— <?= e($n['author_name'] ?? '') ?>، <?= jalali($n['created_at'] ?? null, 'Y/m/d H:i') ?></small></li><?php endforeach; ?>
  </ul>
</div>
<?php endif; ?>
