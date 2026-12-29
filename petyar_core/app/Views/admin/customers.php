<?php $qVal = (string)($q ?? ''); ?>
<section class="card">
  <div class="card-head list-head">
    <div>
      <h2>مشتریان</h2>
      <p class="list-sub"><?= $qVal !== '' ? 'نتایج جستجو برای «' . e($qVal) . '»: ' . fa_digits((string)count($items)) . ' مورد' : fa_digits((string)count($items)) . ' مشتری ثبت‌شده' ?></p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('/admin/customers/create')) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
      مشتری جدید
    </a>
  </div>
  <form method="get" class="filter-bar" role="search">
    <div class="search-box">
      <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
      <input type="search" name="q" value="<?= e($qVal) ?>" placeholder="جستجو بر اساس نام، موبایل یا نام کاربری…" aria-label="جستجوی مشتری" autocomplete="off">
      <?php if ($qVal !== ''): ?><a class="search-clear" href="<?= e(url('/admin/customers')) ?>" aria-label="پاک کردن جستجو" title="پاک کردن جستجو">×</a><?php endif; ?>
    </div>
    <button type="submit" class="btn btn-primary">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
      جستجو
    </button>
    <?php if ($qVal !== ''): ?><a class="btn btn-ghost" href="<?= e(url('/admin/customers')) ?>">حذف فیلتر</a><?php endif; ?>
  </form>
  <div class="table-wrap"><table>
    <thead><tr><th>نام</th><th>موبایل</th><th>نام کاربری</th><th>وضعیت</th><th>اقدام</th></tr></thead>
    <tbody>
    <?php if (!$items): ?>
      <tr><td colspan="5"><div class="empty-state">
        <div class="empty-title"><?= $qVal !== '' ? 'مشتری‌ای با این جستجو یافت نشد' : 'هنوز مشتری‌ای ثبت نشده است' ?></div>
        <div><?= $qVal !== '' ? 'عبارت دیگری را امتحان کنید یا فیلتر جستجو را حذف کنید.' : 'با دکمه «مشتری جدید» اولین مشتری کلینیک را اضافه کنید.' ?></div>
        <?php if ($qVal !== ''): ?><div style="margin-top:10px"><a class="btn btn-ghost btn-sm" href="<?= e(url('/admin/customers')) ?>">حذف جستجو</a></div><?php endif; ?>
      </div></td></tr>
    <?php endif; ?>
    <?php foreach ($items as $u): ?>
      <tr>
        <td><div class="cell-user"><span class="avatar"><?= e(mb_substr((string)$u['full_name'], 0, 1)) ?></span><a href="<?= e(url('/admin/customers/' . $u['id'])) ?>"><?= e($u['full_name']) ?></a></div></td>
        <td dir="ltr"><?= e($u['mobile'] ?? '—') ?></td><td dir="ltr"><?= e($u['username'] ?? '—') ?></td>
        <td><span class="badge badge-<?= e($u['status']) ?>"><?= $u['status'] === 'active' ? 'فعال' : 'غیرفعال' ?></span></td>
        <td><div class="row-actions"><a class="btn btn-sm btn-ghost" href="<?= e(url('/admin/customers/' . $u['id'] . '/edit')) ?>">ویرایش</a></div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</section>
