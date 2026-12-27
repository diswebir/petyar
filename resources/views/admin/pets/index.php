<?php /** @var list<array> $pets */ /** @var int $total */ /** @var int $page */ /** @var int $perPage */ /** @var array $filters */ /** @var list<array> $types */ ?>
<h1 class="page-title">حیوانات</h1>
<form method="get" class="filter-bar">
  <label class="field search-box"><span>جستجو</span><input type="text" name="search" value="<?= e($filters['search'] ?? '') ?>" placeholder="نام حیوان، کد یا نام صاحب…"></label>
  <label class="field"><span>نوع</span>
    <select name="pet_type_id"><option value="">همه</option>
      <?php foreach ($types as $t): ?><option value="<?= (int)$t['id'] ?>" <?= ((string)($filters['pet_type_id'] ?? '') === (string)$t['id']) ? 'selected' : '' ?>><?= e($t['name_fa']) ?></option><?php endforeach; ?>
    </select></label>
  <label class="field"><span>وضعیت ویزیت</span>
    <select name="visit_status">
      <option value="">همه</option>
      <option value="unvisited" <?= (($filters['visit_status'] ?? '') === 'unvisited') ? 'selected' : '' ?>>ویزیت‌نشده</option>
      <option value="visited" <?= (($filters['visit_status'] ?? '') === 'visited') ? 'selected' : '' ?>>ویزیت‌شده</option>
    </select></label>
  <button class="btn btn-primary" type="submit">جستجو</button>
  <a class="btn btn-secondary" href="/admin/pets">حذف فیلتر</a>
</form>

<div class="table-wrap">
<table class="table">
  <thead><tr><th>نام</th><th>کد</th><th>نوع / نژاد</th><th>صاحب</th><th>وضعیت ویزیت</th><th>عملیات</th></tr></thead>
  <tbody>
  <?php if ($pets === []): ?><tr><td colspan="6" class="empty">حیوانی یافت نشد.</td></tr><?php endif; ?>
  <?php foreach ($pets as $p): ?>
    <tr>
      <td><a href="/admin/pets/<?= (int)$p['id'] ?>"><?= e($p['name']) ?></a></td>
      <td><code><?= e($p['pet_code']) ?></code></td>
      <td><?= e($p['type_name'] ?? '') ?><?= !empty($p['breed_name']) ? ' — ' . e($p['breed_name']) : '' ?></td>
      <td><a href="/admin/customers/<?= (int)$p['customer_id'] ?>"><?= e(($p['customer_first_name'] ?? '') . ' ' . ($p['customer_last_name'] ?? '')) ?></a></td>
      <td><?= ($p['visit_status'] ?? '') === 'visited' ? '<span class="badge badge-success">ویزیت‌شده</span>' : '<span class="badge badge-warning">ویزیت‌نشده</span>' ?></td>
      <td><span class="actions">
        <a class="btn btn-sm btn-secondary" href="/pets/<?= (int)$p['id'] ?>/medical">پرونده پزشکی</a>
        <a class="btn btn-sm" href="/admin/appointments/create?pet_id=<?= (int)$p['id'] ?>">رزرو نوبت</a>
      </span></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?= pagination_html($page, $perPage, $total, '/admin/pets') ?>
<p class="hint">برای ثبت حیوان جدید، از صفحه مشتری وارد شوید: «افزودن حیوان».</p>
