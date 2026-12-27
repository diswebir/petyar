<?php /** @var list<array> $types */ /** @var array $breedsByType */ ?>
<h1 class="page-title">انواع و نژادهای حیوان</h1>

<div class="card">
  <h2 class="section-title">نوع جدید</h2>
  <form method="post" action="/admin/taxonomy/types" class="form-grid">
    <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
    <label class="field"><span>نام فارسی *</span><input type="text" name="name_fa" required></label>
    <label class="field"><span>نام انگلیسی</span><input type="text" name="name_en" dir="ltr"></label>
    <label class="field"><span>ترتیب نمایش</span><input type="number" name="sort_order" value="0"></label>
    <div class="actions"><button class="btn btn-primary" type="submit">افزودن نوع</button></div>
  </form>
</div>

<div class="card">
  <h2 class="section-title">نژاد جدید</h2>
  <form method="post" action="/admin/taxonomy/breeds" class="form-grid">
    <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
    <label class="field"><span>نوع حیوان *</span>
      <select name="pet_type_id" required><option value="">انتخاب کنید…</option>
      <?php foreach ($types as $t): ?><option value="<?= (int)$t['id'] ?>"><?= e($t['name_fa']) ?></option><?php endforeach; ?>
      </select></label>
    <label class="field"><span>نام نژاد *</span><input type="text" name="name_fa" required></label>
    <label class="field"><span>نام انگلیسی</span><input type="text" name="name_en" dir="ltr"></label>
    <div class="actions"><button class="btn btn-primary" type="submit">افزودن نژاد</button></div>
  </form>
</div>

<?php foreach ($types as $t): $tid = (int)$t['id']; ?>
<div class="card">
  <div class="page-head">
    <h2 class="section-title" style="border:0;margin:0"><?= e($t['name_fa']) ?> <?php if (!empty($t['name_en'])): ?><small class="muted">(<?= e($t['name_en']) ?>)</small><?php endif; ?></h2>
    <?= ((int)($t['is_active'] ?? 1) === 1) ? '<span class="badge badge-success">فعال</span>' : '<span class="badge badge-danger">غیرفعال</span>' ?>
    <span class="spacer"></span>
    <form method="post" action="/admin/taxonomy/types/<?= $tid ?>/toggle">
      <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
      <button class="btn btn-sm btn-secondary" type="submit"><?= ((int)($t['is_active'] ?? 1) === 1) ? 'غیرفعال‌کردن' : 'فعال‌کردن' ?></button>
    </form>
    <form method="post" action="/admin/taxonomy/types/<?= $tid ?>/delete" data-confirm="این نوع و نژادهایش حذف شود؟">
      <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
      <button class="btn btn-sm btn-danger" type="submit">حذف نوع</button>
    </form>
  </div>
  <?php $breeds = $breedsByType[$tid] ?? []; ?>
  <?php if ($breeds === []): ?>
    <p class="empty">نژادی برای این نوع ثبت نشده است.</p>
  <?php else: ?>
    <ul class="list-plain">
    <?php foreach ($breeds as $b): ?>
      <li style="display:flex;justify-content:space-between;align-items:center;gap:1rem">
        <span><?= e($b['name_fa']) ?> <?php if (!empty($b['name_en'])): ?><small class="muted">(<?= e($b['name_en']) ?>)</small><?php endif; ?> <?= ((int)($b['is_active'] ?? 1) !== 1) ? '<span class="badge badge-danger">غیرفعال</span>' : '' ?></span>
        <form method="post" action="/admin/taxonomy/breeds/<?= (int)$b['id'] ?>/delete" data-confirm="این نژاد حذف شود؟">
          <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
          <button class="btn btn-sm btn-ghost" type="submit">حذف</button>
        </form>
      </li>
    <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>
<?php endforeach; ?>
