<section class="card">
  <div class="card-head list-head">
    <div>
      <h2>پزشکان</h2>
      <p class="list-sub"><?= (($q ?? '') !== '') ? 'نتایج جستجو برای «' . e($q) . '»: ' . fa_digits((string)count($items)) . ' مورد' : fa_digits((string)count($items)) . ' پزشک ثبت‌شده' ?></p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('/admin/doctors/create')) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
      پزشک جدید
    </a>
  </div>
  <form method="get" class="filter-bar" role="search">
    <div class="search-box">
      <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
      <input type="search" name="q" value="<?= e($q ?? '') ?>" placeholder="جستجو بر اساس نام یا موبایل…" aria-label="جستجوی پزشک" autocomplete="off">
      <?php if (($q ?? '') !== ''): ?><a class="search-clear" href="<?= e(url('/admin/doctors')) ?>" aria-label="پاک کردن جستجو" title="پاک کردن جستجو">×</a><?php endif; ?>
    </div>
    <button type="submit" class="btn btn-primary">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
      جستجو
    </button>
    <?php if (($q ?? '') !== ''): ?><a class="btn btn-ghost" href="<?= e(url('/admin/doctors')) ?>">حذف فیلتر</a><?php endif; ?>
  </form>
  <div class="table-wrap"><table>
    <thead><tr><th>نام</th><th>تخصص</th><th>موبایل</th><th>رزروپذیری</th><th>وضعیت حساب</th><th>اقدام</th></tr></thead>
    <tbody>
    <?php if (!$items): ?><tr><td colspan="6"><div class="empty-state"><div class="empty-title"><?= (($q ?? '') !== '') ? 'پزشکی با این جستجو یافت نشد' : 'هنوز پزشکی ثبت نشده است' ?></div><div><?= (($q ?? '') !== '') ? 'عبارت دیگری را امتحان کنید یا فیلتر جستجو را حذف کنید.' : 'با دکمه «پزشک جدید» اولین پزشک کلینیک را اضافه کنید.' ?></div></div></td></tr><?php endif; ?>
    <?php foreach ($items as $d): ?>
      <tr>
        <td><div class="cell-user"><span class="avatar"><?= e(mb_substr((string)$d['full_name'], 0, 1)) ?></span><?= e($d['full_name']) ?></div></td><td><?= e($d['specialty'] ?? '—') ?></td><td dir="ltr"><?= e($d['mobile'] ?? '—') ?></td>
        <td><span class="badge <?= !empty($d['booking_enabled']) ? 'badge-completed' : 'badge-inactive' ?>"><?= !empty($d['booking_enabled']) ? 'فعال' : 'غیرفعال' ?></span></td>
        <td><span class="badge badge-<?= e($d['status']) ?>"><?= $d['status'] === 'active' ? 'فعال' : 'غیرفعال' ?></span></td>
        <td><div class="row-actions"><a class="btn btn-sm btn-ghost" href="<?= e(url('/admin/doctors/' . $d['id'] . '/edit')) ?>">ویرایش</a><a class="btn btn-sm btn-ghost" href="<?= e(url('/admin/doctors/' . $d['id'] . '/schedule')) ?>">برنامه کاری</a></div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</section>
