<?php /** @var list<array> $customers */ /** @var int $total */ /** @var int $page */ /** @var int $perPage */ /** @var string $search */ ?>
<h1 class="page-title">مشتریان من</h1>
<form method="get" class="filter-bar">
  <label class="field search-box"><span>جستجو</span><input type="text" name="search" value="<?= e($search) ?>" placeholder="نام یا کد مشتری…"></label>
  <button class="btn btn-primary" type="submit">جستجو</button>
  <a class="btn btn-secondary" href="/doctor/customers">حذف فیلتر</a>
</form>
<div class="table-wrap">
<table class="table">
  <thead><tr><th>کد</th><th>نام</th><th>موبایل</th><th>حیوانات</th><th></th></tr></thead>
  <tbody>
  <?php if ($customers === []): ?><tr><td colspan="5" class="empty">مشتری‌ای یافت نشد.</td></tr><?php endif; ?>
  <?php foreach ($customers as $c): ?>
    <tr>
      <td><code><?= e($c['customer_code'] ?? '') ?></code></td>
      <td><a href="/doctor/customers/<?= (int)$c['id'] ?>"><?= e(($c['first_name'] ?? '') . ' ' . ($c['last_name'] ?? '')) ?></a></td>
      <td><?= fa_digits($c['mobile'] ?? '') ?></td>
      <td><?= fa_digits($c['pets_count'] ?? 0) ?></td>
      <td><a class="btn btn-sm btn-secondary" href="/doctor/customers/<?= (int)$c['id'] ?>">مشاهده</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?= pagination_html($page, $perPage, $total, '/doctor/customers') ?>
