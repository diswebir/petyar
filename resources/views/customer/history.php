<?php /** @var list<array> $visits */ ?>
<h1 class="page-title">سابقه ویزیت حیوانات من</h1>
<?php if ($visits === []): ?>
  <p class="empty">هنوز ویزیتی ثبت نشده است.</p>
<?php else: ?>
<div class="table-wrap"><table class="table">
  <thead><tr><th>تاریخ ویزیت</th><th>حیوان</th><th>پزشک</th><th>علت مراجعه</th><th>توصیه‌ها</th><th>ویزیت بعدی</th></tr></thead>
  <tbody>
  <?php foreach ($visits as $v): ?>
    <tr>
      <td><?= jalali($v['visited_at'] ?? null, 'Y/m/d') ?></td>
      <td><a href="/customer/pets/<?= (int)$v['pet_id'] ?>"><?= e($v['pet_name'] ?? '') ?></a></td>
      <td>دکتر <?= e(($v['doctor_first_name'] ?? '') . ' ' . ($v['doctor_last_name'] ?? '')) ?></td>
      <td><?= e($v['chief_complaint'] ?? '') ?></td>
      <td><?= e($v['recommendations'] ?? '—') ?></td>
      <td><?= !empty($v['next_visit_date']) ? jalali((string)$v['next_visit_date'], 'Y/m/d') : '—' ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody></table></div>
<?php endif; ?>
