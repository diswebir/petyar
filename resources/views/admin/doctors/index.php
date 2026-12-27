<?php /** @var list<array> $doctors */ /** @var bool $archived */ ?>
<div class="page-head">
  <h1 class="page-title"><?= $archived ? 'پزشکان آرشیوشده' : 'پزشکان' ?></h1>
  <span class="spacer"></span>
  <?php if (!$archived): ?><a class="btn btn-primary" href="/admin/doctors/create">+ پزشک جدید</a><?php endif; ?>
  <?php if ($archived): ?><a class="btn btn-secondary" href="/admin/doctors">بازگشت</a><?php else: ?><a class="btn btn-ghost" href="/admin/doctors?archived=1">آرشیوشده‌ها</a><?php endif; ?>
</div>
<div class="table-wrap">
<table class="table">
  <thead><tr><th>کد</th><th>نام پزشک</th><th>تخصص</th><th>موبایل</th><th>رزروپذیری</th><th>عملیات</th></tr></thead>
  <tbody>
  <?php if ($doctors === []): ?><tr><td colspan="6" class="empty">پزشکی یافت نشد.</td></tr><?php endif; ?>
  <?php foreach ($doctors as $d): ?>
    <tr>
      <td><code><?= e($d['doctor_code'] ?? '') ?></code></td>
      <td><a href="/admin/doctors/<?= (int)$d['id'] ?>"><?= e(($d['first_name'] ?? '') . ' ' . ($d['last_name'] ?? '')) ?></a></td>
      <td><?= e($d['specialty'] ?? '') ?></td>
      <td><?= fa_digits($d['mobile'] ?? '') ?></td>
      <td><?= ((int)($d['is_accepting_bookings'] ?? 0) === 1) ? '<span class="badge badge-success">پذیرش فعال</span>' : '<span class="badge badge-warning">غیرفعال</span>' ?></td>
      <td>
        <span class="actions">
          <a class="btn btn-sm btn-secondary" href="/admin/doctors/<?= (int)$d['id'] ?>">مشاهده</a>
          <?php if (!$archived): ?>
            <a class="btn btn-sm" href="/admin/doctors/<?= (int)$d['id'] ?>/edit">ویرایش</a>
            <a class="btn btn-sm" href="/admin/doctors/<?= (int)$d['id'] ?>/schedule">شیفت‌ها</a>
            <form method="post" action="/admin/doctors/<?= (int)$d['id'] ?>/archive" data-confirm="این پزشک آرشیو شود؟">
              <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
              <button class="btn btn-sm btn-danger" type="submit">آرشیو</button>
            </form>
          <?php else: ?>
            <form method="post" action="/admin/doctors/<?= (int)$d['id'] ?>/restore">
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
