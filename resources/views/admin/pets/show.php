<?php /** @var array $pet */ ?>
<div class="page-head">
  <h1 class="page-title"><?= e($pet['name']) ?></h1>
  <span class="badge"><code><?= e($pet['pet_code']) ?></code></span>
  <?= ($pet['visit_status'] ?? '') === 'visited' ? '<span class="badge badge-success">ویزیت‌شده</span>' : '<span class="badge badge-warning">ویزیت‌نشده</span>' ?>
  <span class="spacer"></span>
  <a class="btn btn-primary" href="/pets/<?= (int)$pet['id'] ?>/medical">پرونده پزشکی</a>
  <a class="btn btn-ghost" href="/admin/pets">بازگشت</a>
</div>
<div class="card">
  <dl class="detail-grid">
    <div><dt>صاحب</dt><dd><a href="/admin/customers/<?= (int)$pet['customer_id'] ?>"><?= e(($pet['customer_first_name'] ?? '') . ' ' . ($pet['customer_last_name'] ?? '')) ?></a> (<?= fa_digits($pet['customer_mobile'] ?? '') ?>)</dd></div>
    <div><dt>نوع</dt><dd><?= e($pet['type_name'] ?? '') ?><?= !empty($pet['breed_name']) ? ' — ' . e($pet['breed_name']) : '' ?></dd></div>
    <div><dt>گونه</dt><dd><?= e($pet['species'] ?? '—') ?></dd></div>
    <div><dt>جنسیت</dt><dd><?= ['male' => 'نر', 'female' => 'ماده', 'unknown' => 'نامشخص'][$pet['gender'] ?? 'unknown'] ?? 'نامشخص' ?><?= ((int)($pet['is_neutered'] ?? 0) === 1) ? ' — عقیم‌شده' : '' ?></dd></div>
    <div><dt>تاریخ تولد</dt><dd><?= !empty($pet['birth_date']) ? jalali((string)$pet['birth_date'], 'Y/m/d') . ' (سن تقریبی: ' . fa_digits(age_years($pet['birth_date'] ?? null) ?? ۰) . ' سال)' : '—' ?></dd></div>
    <div><dt>وزن</dt><dd><?= !empty($pet['weight_kg']) ? fa_digits($pet['weight_kg']) . ' کیلوگرم' : '—' ?></dd></div>
    <div><dt>رنگ / نشانه‌ها</dt><dd><?= e($pet['color'] ?? '—') ?></dd></div>
    <div><dt>میکروچیپ</dt><dd><code dir="ltr"><?= e($pet['microchip_number'] ?? '—') ?></code></dd></div>
    <div><dt>اولین ویزیت</dt><dd><?= !empty($pet['first_visited_at']) ? jalali((string)$pet['first_visited_at'], 'Y/m/d H:i') : 'هنوز ویزیت نشده' ?></dd></div>
  </dl>
  <?php if (!empty($pet['initial_allergies_summary'])): ?><p><strong>حساسیت‌های اولیه:</strong> <?= e($pet['initial_allergies_summary']) ?></p><?php endif; ?>
  <?php if (!empty($pet['notes'])): ?><p><strong>یادداشت:</strong><br><?= nl2br(e($pet['notes'])) ?></p><?php endif; ?>
  <form method="post" action="/admin/pets/<?= (int)$pet['id'] ?>/archive" data-confirm="این حیوان بایگانی شود؟">
    <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
    <button class="btn btn-danger" type="submit">بایگانی حیوان</button>
  </form>
</div>
