<?php /** @var array $customer */ /** @var list<array> $pets */ /** @var array|null $assignment */ /** @var list<array> $history */ /** @var list<array> $doctors */ /** @var list<array> $notes */ ?>
<div class="page-head">
  <h1 class="page-title"><?= e($customer['first_name'] . ' ' . $customer['last_name']) ?></h1>
  <span class="badge"><?= e($customer['customer_code']) ?></span>
  <span class="spacer"></span>
  <a class="btn btn-secondary" href="/admin/customers/<?= (int)$customer['id'] ?>/edit">ویرایش</a>
  <a class="btn btn-ghost" href="/admin/customers">بازگشت به فهرست</a>
</div>

<div class="grid-2">
  <div class="card">
    <h2 class="section-title">مشخصات مشتری</h2>
    <dl class="detail-grid">
      <div><dt>موبایل</dt><dd><?= fa_digits($customer['mobile'] ?? '') ?></dd></div>
      <div><dt>نام کاربری</dt><dd><?= e($customer['username'] ?? '—') ?></dd></div>
      <div><dt>ایمیل</dt><dd><?= e($customer['email'] ?? '—') ?></dd></div>
      <div><dt>تلفن دوم</dt><dd><?= fa_digits($customer['phone_secondary'] ?? '') ?: '—' ?></dd></div>
      <div><dt>کد ملی</dt><dd><?= fa_digits($customer['national_code'] ?? '') ?: '—' ?></dd></div>
      <div><dt>منبع آشنایی</dt><dd><?= e($customer['source'] ?? '—') ?></dd></div>
      <div><dt>تماس اضطراری</dt><dd><?= e(($customer['emergency_contact_name'] ?? '') !== '' ? $customer['emergency_contact_name'] . ' — ' . ($customer['emergency_contact_phone'] ?? '') : '—') ?></dd></div>
      <div><dt>نشانی</dt><dd><?= e($customer['address'] ?? '—') ?></dd></div>
      <div><dt>پزشک اختصاصی فعلی</dt><dd><?= $assignment ? e(($assignment['doctor_first_name'] ?? $assignment['first_name'] ?? '') . ' ' . ($assignment['doctor_last_name'] ?? $assignment['last_name'] ?? '')) : 'اختصاص داده نشده' ?></dd></div>
    </dl>
    <?php if (!empty($customer['deleted_at'])): ?>
      <form method="post" action="/admin/customers/<?= (int)$customer['id'] ?>/restore">
        <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
        <button class="btn btn-primary" type="submit">بازگردانی از آرشیو</button>
      </form>
    <?php else: ?>
      <form method="post" action="/admin/customers/<?= (int)$customer['id'] ?>/archive" data-confirm="این مشتری آرشیو شود؟ (در صورت نوبت آینده، ابتدا باید لغو شوند)">
        <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
        <button class="btn btn-danger" type="submit">آرشیو مشتری</button>
      </form>
    <?php endif; ?>
  </div>

  <div class="card">
    <h2 class="section-title">پزشک اختصاصی</h2>
    <form method="post" action="/admin/customers/<?= (int)$customer['id'] ?>/assign-doctor" class="form-stack">
      <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
      <label class="field"><span>پزشک جدید</span>
        <select name="doctor_id" required>
          <option value="">انتخاب کنید…</option>
          <?php foreach ($doctors as $d): ?>
            <option value="<?= (int)$d['id'] ?>" <?= ($assignment && (int)$assignment['doctor_id'] === (int)$d['id']) ? 'selected' : '' ?>><?= e($d['first_name'] . ' ' . $d['last_name']) ?> — <?= e($d['specialty']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="field"><span>دلیل تغییر (اختیاری)</span><input type="text" name="reason"></label>
      <button class="btn btn-primary" type="submit">تغییر پزشک اختصاصی</button>
    </form>
    <?php if ($history !== []): ?>
      <h3 class="section-title">تاریخچه اختصاص</h3>
      <ul class="list-plain">
      <?php foreach ($history as $h): ?>
        <li><?= e(($h['doctor_first_name'] ?? '') . ' ' . ($h['doctor_last_name'] ?? '')) ?> — از <?= jalali($h['assigned_at'] ?? null, 'Y/m/d') ?> <?= !empty($h['ended_at']) ? 'تا ' . jalali($h['ended_at'], 'Y/m/d') : '<span class="badge badge-success">فعال</span>' ?></li>
      <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <div class="page-head">
    <h2 class="section-title" style="border:0;margin:0">حیوانات این مشتری</h2>
    <span class="spacer"></span>
    <?php if (empty($customer['deleted_at'])): ?><a class="btn btn-primary btn-sm" href="/admin/customers/<?= (int)$customer['id'] ?>/pets/create">+ افزودن حیوان</a><?php endif; ?>
  </div>
  <?php if ($pets === []): ?>
    <p class="empty">هنوز حیوانی ثبت نشده است.</p>
  <?php else: ?>
    <div class="table-wrap" style="border:0;box-shadow:none">
    <table class="table">
      <thead><tr><th>نام</th><th>کد</th><th>نوع</th><th>وضعیت ویزیت</th><th>عملیات</th></tr></thead>
      <tbody>
      <?php foreach ($pets as $p): ?>
        <tr>
          <td><?= e($p['name']) ?></td>
          <td><code><?= e($p['pet_code']) ?></code></td>
          <td><?= e($p['type_name'] ?? '') ?></td>
          <td><?= ($p['visit_status'] ?? '') === 'visited' ? '<span class="badge badge-success">ویزیت‌شده</span>' : '<span class="badge badge-warning">ویزیت‌نشده</span>' ?></td>
          <td><span class="actions"><a class="btn btn-sm btn-secondary" href="/pets/<?= (int)$p['id'] ?>/medical">پرونده پزشکی</a></span></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  <?php endif; ?>
</div>

<div class="card">
  <h2 class="section-title">یادداشت‌های داخلی مشتری</h2>
  <form method="post" action="/admin/customers/<?= (int)$customer['id'] ?>/notes" class="form-stack mb-3">
    <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
    <label class="field"><span>یادداشت جدید (فقط تیم کلینیک می‌بیند)</span><textarea name="body" rows="2" required></textarea></label>
    <button class="btn btn-primary btn-sm" type="submit">ثبت یادداشت</button>
  </form>
  <?php if ($notes === []): ?>
    <p class="empty">یادداشتی ثبت نشده است.</p>
  <?php else: ?>
    <ul class="list-plain">
    <?php foreach ($notes as $n): ?>
      <li>
        <div><?= nl2br(e($n['body'])) ?></div>
        <small class="muted"><?= e($n['author_name'] ?? '') ?> — <?= jalali($n['created_at'] ?? null, 'Y/m/d H:i') ?></small>
        <form method="post" action="/admin/customers/<?= (int)$customer['id'] ?>/notes/<?= (int)$n['id'] ?>/delete" class="inline-form" data-confirm="این یادداشت حذف شود؟">
          <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
          <button class="btn btn-ghost btn-sm" type="submit">حذف</button>
        </form>
      </li>
    <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>
