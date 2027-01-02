<?php /** @var list<array> $customers */ /** @var int $total */ /** @var int $page */ /** @var int $perPage */ /** @var string $search */ /** @var bool $archived */ ?>
<div class="page-head">
  <h1 class="page-title"><?= $archived ? 'مشتریان آرشیوشده' : 'مشتریان' ?></h1>
  <span class="spacer"></span>
  <?php if (!$archived): ?><a class="btn btn-primary" href="/admin/customers/create">+ مشتری جدید</a><?php endif; ?>
  <?php if ($archived): ?><a class="btn btn-secondary" href="/admin/customers">بازگشت به فهرست</a><?php else: ?><a class="btn btn-ghost" href="/admin/customers?archived=1">آرشیوشده‌ها</a><?php endif; ?>
</div>

<form method="get" class="filter-bar">
  <?php if ($archived): ?><input type="hidden" name="archived" value="1"><?php endif; ?>
  <label class="field search-box"><span>جستجو</span><input type="text" name="search" value="<?= e($search) ?>" placeholder="نام، کد مشتری یا موبایل…"></label>
  <button class="btn btn-primary" type="submit">جستجو</button>
  <a class="btn btn-secondary" href="/admin/customers<?= $archived ? '?archived=1' : '' ?>">حذف فیلتر</a>
  <?php if (!$archived): ?><a class="btn btn-secondary" href="/admin/customers/export">خروجی CSV</a> <a class="btn btn-secondary" href="/admin/customers/export?format=xlsx">خروجی Excel</a><?php endif; ?>
</form>

<div class="table-wrap">
<table class="table">
  <thead><tr><th>کد مشتری</th><th>نام</th><th>موبایل</th><th>حیوانات</th><th>وضعیت حساب</th><th>عملیات</th></tr></thead>
  <tbody>
  <?php if ($customers === []): ?>
    <tr><td colspan="6" class="empty">مشتری‌ای یافت نشد.</td></tr>
  <?php endif; ?>
  <?php foreach ($customers as $c): ?>
    <tr>
      <td><code><?= e($c['customer_code']) ?></code></td>
      <td><a href="/admin/customers/<?= (int)$c['id'] ?>"><?= e($c['first_name'] . ' ' . $c['last_name']) ?></a></td>
      <td dir="ltr" style="text-align:right"><?= fa_digits($c['mobile'] ?? '') ?></td>
      <td><?= fa_digits($c['pets_count'] ?? 0) ?></td>
      <td><?= ((int)($c['user_is_active'] ?? 1) === 1) ? '<span class="badge badge-success">فعال</span>' : '<span class="badge badge-danger">غیرفعال</span>' ?></td>
      <td>
        <span class="actions">
          <a class="btn btn-sm btn-secondary" href="/admin/customers/<?= (int)$c['id'] ?>">مشاهده</a>
          <?php if (!$archived): ?>
            <a class="btn btn-sm" href="/admin/customers/<?= (int)$c['id'] ?>/edit">ویرایش</a>
            <form method="post" action="/admin/customers/<?= (int)$c['id'] ?>/archive" data-confirm="این مشتری آرشیو شود؟">
              <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
              <button class="btn btn-sm btn-danger" type="submit">آرشیو</button>
            </form>
          <?php else: ?>
            <form method="post" action="/admin/customers/<?= (int)$c['id'] ?>/restore">
              <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
              <button class="btn btn-sm btn-primary" type="submit">بازگردانی</button>
            </form>
          <?php endif; ?>
        </span>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?= pagination_html($page, $perPage, $total, $archived ? '/admin/customers' : '/admin/customers') ?>
