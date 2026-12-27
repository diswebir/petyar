<?php /** @var list<array> $series */ ?>
<h1 class="page-title">رزروهای دوره‌ای من</h1>
<?php if ($series === []): ?>
  <p class="empty">سری دوره‌ای فعالی ندارید. از فرم رزرو نوبت می‌توانید «تکرار هفتگی» را انتخاب کنید.</p>
<?php else: ?>
<div class="table-wrap"><table class="table">
  <thead><tr><th>حیوان</th><th>پزشک</th><th>شروع</th><th>ساعت</th><th>وضعیت</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($series as $s): ?>
    <tr>
      <td><?= e($s['pet_name'] ?? '') ?></td>
      <td>دکتر <?= e(($s['doctor_first_name'] ?? '') . ' ' . ($s['doctor_last_name'] ?? '')) ?></td>
      <td><?= jalali((string)($s['start_date'] ?? ''), 'Y/m/d') ?></td>
      <td><?= fa_digits(substr((string)($s['preferred_start_time'] ?? ''), 0, 5)) ?></td>
      <td><?= ($s['status'] ?? '') === 'active' ? '<span class="badge badge-success">فعال</span>' : '<span class="badge">' . e($s['status'] ?? '') . '</span>' ?></td>
      <td><?php if (($s['status'] ?? '') === 'active'): ?>
        <form method="post" action="/customer/recurring/<?= (int)$s['id'] ?>/cancel" data-confirm="این رزرو دوره‌ای لغو شود؟"><input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>"><button class="btn btn-sm btn-danger" type="submit">لغو</button></form>
      <?php endif; ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody></table></div>
<?php endif; ?>
