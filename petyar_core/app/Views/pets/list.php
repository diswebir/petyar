<?php $base = '/' . ($role ?? 'admin') . '/pets'; ?>
<section class="card">
  <div class="card-head list-head">
    <div>
      <h2><?= e($title ?? 'حیوانات') ?></h2>
      <p class="list-sub"><?= (($q ?? '') !== '') ? 'نتایج جستجو برای «' . e($q) . '»: ' . fa_digits((string)count($pets)) . ' مورد' : fa_digits((string)count($pets)) . ' حیوان ثبت‌شده' ?></p>
    </div>
    <?php if (($role ?? '') === 'admin'): ?><a class="btn btn-primary" href="<?= e(url('/admin/pets/create')) ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>ثبت حیوان جدید</a><?php endif; ?>
    <?php if (($role ?? '') === 'customer'): ?><a class="btn btn-primary" href="<?= e(url('/customer/pets/create')) ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>ثبت حیوان جدید</a><?php endif; ?>
  </div>
  <form method="get" class="filter-bar" role="search">
    <div class="search-box">
      <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
      <input type="search" name="q" value="<?= e($q ?? '') ?>" placeholder="جستجو با نام حیوان یا صاحب…" aria-label="جستجوی حیوان" autocomplete="off">
      <?php if (($q ?? '') !== ''): ?><a class="search-clear" href="<?= e(url($base)) ?>" aria-label="پاک کردن جستجو" title="پاک کردن جستجو">×</a><?php endif; ?>
    </div>
    <button type="submit" class="btn btn-primary">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
      جستجو
    </button>
    <?php if (($q ?? '') !== ''): ?><a class="btn btn-ghost" href="<?= e(url($base)) ?>">حذف فیلتر</a><?php endif; ?>
  </form>
  <div class="table-wrap"><table>
    <thead><tr><th>نام</th><th>صاحب</th><th>نوع / نژاد</th><th>جنسیت</th><th>بیمه تا تاریخ</th><th>وضعیت</th><th>اقدام</th></tr></thead>
    <tbody>
    <?php if (!$pets): ?><tr><td colspan="7"><div class="empty-state"><div class="empty-title"><?= (($q ?? '') !== '') ? 'حیوانی با این جستجو یافت نشد' : 'هنوز حیوانی ثبت نشده است' ?></div><div><?= (($q ?? '') !== '') ? 'عبارت دیگری را امتحان کنید یا فیلتر جستجو را حذف کنید.' : 'از دکمه «ثبت حیوان جدید» برای افزودن اولین حیوان استفاده کنید.' ?></div></div></td></tr><?php endif; ?>
    <?php foreach ($pets as $p): ?>
      <tr>
        <td><div class="cell-user"><span class="avatar"><?= e(mb_substr((string)$p['name'], 0, 1)) ?></span><a href="<?= e(url($base . '/' . $p['id'])) ?>"><?= e($p['name']) ?></a></div></td>
        <td><?= e($p['owner_name'] ?? '') ?></td>
        <td><?= e(trim(($p['type_name'] ?? '') . ' ' . ($p['breed_name'] ?? $p['breed_custom'] ?? ''))) ?></td>
        <td><?= e(['male'=>'نر','female'=>'ماده','unknown'=>'نامشخص'][$p['gender'] ?? ''] ?? '—') ?></td>
        <td><?= $p['insurance_expiry_date'] ? e(fa_date($p['insurance_expiry_date'])) : '—' ?></td>
        <td><span class="badge badge-<?= e($p['status']) ?>"><?= $p['status'] === 'visited' ? 'ویزیت شده' : 'ویزیت نشده' ?></span></td>
        <td><div class="row-actions">
          <a class="btn btn-sm btn-ghost" href="<?= e(url($base . '/' . $p['id'])) ?>">پرونده</a>
          <?php if (($role ?? '') === 'admin'): ?><a class="btn btn-sm btn-ghost" href="<?= e(url('/admin/pets/' . $p['id'] . '/edit')) ?>">ویرایش</a><?php endif; ?>
          <?php if (($role ?? '') === 'customer'): ?><a class="btn btn-sm btn-ghost" href="<?= e(url('/customer/pets/' . $p['id'] . '/edit')) ?>">ویرایش</a><?php endif; ?>
        </div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</section>
