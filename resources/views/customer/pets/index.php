<?php /** @var list<array> $pets */ /** @var list<array> $types */ /** @var array $breedsByType */ /** @var int $unvisitedCount */ /** @var int $maxUnvisited */ ?>
<div class="page-head">
  <h1 class="page-title">حیوانات من</h1>
  <span class="spacer"></span>
  <a class="btn btn-primary" href="/customer/pets/create">+ افزودن حیوان</a>
</div>
<?php if ($unvisitedCount >= $maxUnvisited): ?>
  <div class="alert alert-warning">سقف حیوانات ویزیت‌نشده شما تکمیل است (<?= fa_digits($unvisitedCount) ?> از <?= fa_digits($maxUnvisited) ?>). پس از ویزیت یکی از آن‌ها می‌توانید حیوان جدید اضافه کنید.</div>
<?php endif; ?>
<?php if ($pets === []): ?>
  <p class="empty">هنوز حیوانی ثبت نشده است.</p>
<?php else: ?>
<div class="table-wrap"><table class="table">
  <thead><tr><th>نام</th><th>کد</th><th>نوع / نژاد</th><th>وضعیت ویزیت</th><th>عملیات</th></tr></thead>
  <tbody>
  <?php foreach ($pets as $p): ?>
    <tr>
      <td><a href="/customer/pets/<?= (int)$p['id'] ?>"><?= e($p['name']) ?></a></td>
      <td><code><?= e($p['pet_code']) ?></code></td>
      <td><?= e($p['type_name'] ?? '') ?><?= !empty($p['breed_name']) ? ' — ' . e($p['breed_name']) : '' ?></td>
      <td><?= ($p['visit_status'] ?? '') === 'visited' ? '<span class="badge badge-success">ویزیت‌شده</span>' : '<span class="badge badge-warning">ویزیت‌نشده</span>' ?></td>
      <td><span class="actions">
        <a class="btn btn-sm btn-secondary" href="/customer/pets/<?= (int)$p['id'] ?>">سوابق پزشکی</a>
        <a class="btn btn-sm" href="/customer/pets/<?= (int)$p['id'] ?>/edit">ویرایش</a>
        <a class="btn btn-sm btn-primary" href="/customer/book?pet_id=<?= (int)$p['id'] ?>">رزرو نوبت</a>
      </span></td>
    </tr>
  <?php endforeach; ?>
  </tbody></table></div>
<?php endif; ?>
