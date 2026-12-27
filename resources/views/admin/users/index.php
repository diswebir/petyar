<?php /** @var list<array> $users */ /** @var string $search */ ?>
<div class="page-head">
  <h1 class="page-title">کاربران سامانه</h1>
</div>
<form method="get" class="filter-bar">
  <label class="field search-box"><span>جستجو</span><input type="text" name="search" value="<?= e($search) ?>" placeholder="نام، موبایل یا نام کاربری…"></label>
  <button class="btn btn-primary" type="submit">جستجو</button>
  <a class="btn btn-secondary" href="/admin/users">حذف فیلتر</a>
</form>
<div class="table-wrap">
<table class="table">
  <thead><tr><th>نام</th><th>موبایل</th><th>نام کاربری</th><th>نقش‌ها</th><th>وضعیت</th><th>عملیات</th></tr></thead>
  <tbody>
  <?php if ($users === []): ?><tr><td colspan="6" class="empty">کاربری یافت نشد.</td></tr><?php endif; ?>
  <?php foreach ($users as $u): ?>
    <tr>
      <td><?= e($u['full_name']) ?></td>
      <td><?= fa_digits($u['mobile'] ?? '') ?></td>
      <td dir="ltr" style="text-align:right"><?= e($u['username'] ?? '—') ?></td>
      <td><?= e($u['role_slugs'] ?? '') ?></td>
      <td><?= ((int)($u['is_active'] ?? 1) === 1) ? '<span class="badge badge-success">فعال</span>' : '<span class="badge badge-danger">غیرفعال</span>' ?><?= !empty($u['must_change_password']) ? ' <span class="badge badge-warning">تغییر رمز اجباری</span>' : '' ?></td>
      <td><span class="actions">
        <form method="post" action="/admin/users/<?= (int)$u['id'] ?>/reset-password" data-confirm="رمز عبور این کاربر بازنشانی شود؟ رمز موقت یک‌بار نمایش داده می‌شود.">
          <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>"><button class="btn btn-sm btn-secondary" type="submit">بازنشانی رمز</button>
        </form>
        <form method="post" action="/admin/users/<?= (int)$u['id'] ?>/toggle-active" data-confirm="وضعیت فعال/غیرفعال این کاربر تغییر کند؟">
          <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>"><button class="btn btn-sm" type="submit"><?= ((int)($u['is_active'] ?? 1) === 1) ? 'غیرفعال‌کردن' : 'فعال‌کردن' ?></button>
        </form>
      </span></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<p class="hint">کاربران مشتری و پزشک از صفحات «مشتریان» و «پزشکان» مدیریت ایجاد می‌شوند و در اینجا قابل جستجو/بازنشانی رمز هستند.</p>
