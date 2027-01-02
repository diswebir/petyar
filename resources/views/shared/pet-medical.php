<?php
/** @var array $pet */ /** @var array $medical */ /** @var array|null $passport */
/** @var list<array> $insurances */ /** @var list<array> $documents */ /** @var string $avatarUuid */
/** @var bool $isCustomer */ /** @var bool $canMedicalWrite */
$can = static fn(string $slug): bool => !empty($authCan) && ($authCan)($slug);
$canDocs = !$isCustomer && $can('pet_documents.create');
$visits = $medical['visits'] ?? [];
$diseases = $medical['diseases'] ?? [];
$allergies = $medical['allergies'] ?? [];
$vaccinations = $medical['vaccinations'] ?? [];
$severityFa = ['mild' => 'خفیف', 'moderate' => 'متوسط', 'severe' => 'شدید', 'life_threatening' => 'تهدیدکننده حیات'];
$insuranceFa = ['active' => '<span class="badge badge-success">فعال</span>', 'expiring_soon' => '<span class="badge badge-warning">رو به انقضا</span>', 'expired' => '<span class="badge badge-danger">منقضی</span>'];
?>
<div class="page-head">
  <?php if (!empty($avatarUuid)): ?><img class="pet-avatar-sm" src="/files/<?= e($avatarUuid) ?>" alt="<?= e($pet['name']) ?>"><?php endif; ?>
  <h1 class="page-title"><?= e($pet['name']) ?></h1>
  <span class="badge"><code><?= e($pet['pet_code'] ?? '') ?></code></span>
  <?= ($pet['visit_status'] ?? '') === 'visited' ? '<span class="badge badge-success">ویزیت‌شده</span>' : '<span class="badge badge-warning">ویزیت‌نشده</span>' ?>
  <span class="spacer"></span>
  <button type="button" class="btn btn-secondary no-print" onclick="window.print()">چاپ پرونده</button>
  <?php if ($isCustomer): ?><a class="btn btn-ghost" href="/customer/pets">حیوانات من</a>
  <?php elseif (!empty($authRoles) && in_array('doctor', $authRoles, true) && !in_array('admin', $authRoles, true)): ?><a class="btn btn-ghost" href="/doctor/customers">بازگشت</a>
  <?php else: ?><a class="btn btn-ghost" href="/admin/pets/<?= (int)$pet['id'] ?>">مشاهده حیوان</a><?php endif; ?>
</div>

<div class="card">
  <dl class="detail-grid">
    <div><dt>نوع / نژاد</dt><dd><?= e($pet['type_name'] ?? '') ?><?= !empty($pet['breed_name']) ? ' — ' . e($pet['breed_name']) : '' ?></dd></div>
    <div><dt>جنسیت</dt><dd><?= ['male' => 'نر', 'female' => 'ماده', 'unknown' => 'نامشخص'][$pet['gender'] ?? 'unknown'] ?? 'نامشخص' ?></dd></div>
    <div><dt>تاریخ تولد</dt><dd><?= !empty($pet['birth_date']) ? jalali((string)$pet['birth_date'], 'Y/m/d') : '—' ?></dd></div>
    <div><dt>وزن فعلی</dt><dd><?= !empty($pet['weight_kg']) ? fa_digits($pet['weight_kg']) . ' کیلوگرم' : '—' ?></dd></div>
    <div><dt>میکروچیپ</dt><dd><code dir="ltr"><?= e($pet['microchip_number'] ?? '—') ?></code></dd></div>
    <?php if (!$isCustomer): ?><div><dt>صاحب</dt><dd><?= e(($pet['customer_first_name'] ?? '') . ' ' . ($pet['customer_last_name'] ?? '')) ?></dd></div><?php endif; ?>
  </dl>
  <?php if (!empty($pet['initial_allergies_summary'])): ?><p><strong>حساسیت‌های اولیه ثبت‌شده:</strong> <?= e($pet['initial_allergies_summary']) ?></p><?php endif; ?>
</div>

<div class="grid-2">
  <div class="card">
    <h2 class="section-title">حساسیت‌ها</h2>
    <?php if ($allergies === []): ?>
      <p class="empty">حساسیتی ثبت نشده است.</p>
    <?php else: ?>
      <ul class="list-plain">
      <?php foreach ($allergies as $al): ?>
        <li>
          <strong><?= e($al['allergen']) ?></strong> — <?= e($severityFa[$al['severity'] ?? 'moderate'] ?? '') ?>
          <?= ((int)($al['is_active'] ?? 1) === 1) ? '<span class="badge badge-danger">فعال</span>' : '<span class="badge">غیرفعال</span>' ?>
          <?php if (!empty($al['reaction'])): ?><br><small class="muted">واکنش: <?= e($al['reaction']) ?></small><?php endif; ?>
          <?php if ($canMedicalWrite): ?>
            <form method="post" action="/pets/<?= (int)$pet['id'] ?>/allergies/<?= (int)$al['id'] ?>/toggle" class="inline-form">
              <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
              <button class="btn btn-ghost btn-sm" type="submit"><?= ((int)($al['is_active'] ?? 1) === 1) ? 'غیرفعال‌کردن' : 'فعال‌کردن' ?></button>
            </form>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <?php if ($canMedicalWrite): ?>
      <form method="post" action="/pets/<?= (int)$pet['id'] ?>/allergies" class="form-grid mt-3">
        <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
        <label class="field"><span>ماده حساسیت‌زا *</span><input type="text" name="allergen" required></label>
        <label class="field"><span>نوع</span><select name="allergy_type"><option value="drug">دارویی</option><option value="food">غذایی</option><option value="environmental">محیطی</option><option value="other">سایر</option></select></label>
        <label class="field"><span>شدت</span><select name="severity"><?php foreach ($severityFa as $v => $l): ?><option value="<?= e($v) ?>"><?= e($l) ?></option><?php endforeach; ?></select></label>
        <label class="field"><span>واکنش</span><input type="text" name="reaction"></label>
        <button class="btn btn-primary btn-sm" type="submit">افزودن حساسیت</button>
      </form>
    <?php endif; ?>
  </div>

  <div class="card">
    <h2 class="section-title">بیماری‌های تشخیص‌داده‌شده</h2>
    <?php if ($diseases === []): ?>
      <p class="empty">بیماری‌ای ثبت نشده است.</p>
    <?php else: ?>
      <ul class="list-plain">
      <?php foreach ($diseases as $d): ?>
        <li>
          <strong><?= e($d['disease_name']) ?></strong> — <?= e($severityFa[$d['severity'] ?? 'moderate'] ?? '') ?>
          <span class="badge"><?= ($d['status'] ?? 'active') === 'active' ? 'فعال' : (($d['status'] ?? '') === 'resolved' ? 'بهبودیافته' : e($d['status'] ?? '')) ?></span>
          <br><small class="muted">تشخیص: <?= jalali($d['diagnosed_date'] ?? null, 'Y/m/d') ?><?= !empty($d['resolved_date']) ? ' — بهبود: ' . jalali((string)$d['resolved_date'], 'Y/m/d') : '' ?></small>
          <?php if (!empty($d['notes'])): ?><br><?= e($d['notes']) ?><?php endif; ?>
          <?php if ($canMedicalWrite && ($d['status'] ?? 'active') === 'active'): ?>
            <form method="post" action="/pets/<?= (int)$pet['id'] ?>/diseases/<?= (int)$d['id'] ?>/status" class="actions mt-3">
              <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
              <input type="hidden" name="status" value="resolved">
              <?= jalali_picker('resolved_date', null, 'تاریخ بهبود') ?>
              <button class="btn btn-sm btn-secondary" type="submit">ثبت بهبودی</button>
            </form>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <h2 class="section-title">سوابق واکسیناسیون</h2>
  <?php if ($vaccinations === []): ?>
    <p class="empty">واکسیناسیونی ثبت نشده است.</p>
  <?php else: ?>
    <div class="table-wrap" style="border:0;box-shadow:none"><table class="table">
      <thead><tr><th>واکسن</th><th>تاریخ تزریق</th><th>نوبت بعدی</th><th>سری / سازنده</th></tr></thead>
      <tbody>
      <?php foreach ($vaccinations as $v): ?>
        <tr>
          <td><?= e($v['vaccine_name']) ?></td>
          <td><?= jalali($v['administered_date'] ?? null, 'Y/m/d') ?></td>
          <td><?= !empty($v['next_due_date']) ? jalali((string)$v['next_due_date'], 'Y/m/d') : '—' ?></td>
          <td><?= e(trim(($v['batch_number'] ?? '') . ' ' . ($v['manufacturer'] ?? '')) ?: '—') ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody></table></div>
  <?php endif; ?>
  <?php if ($canMedicalWrite): ?>
    <form method="post" action="/pets/<?= (int)$pet['id'] ?>/vaccinations" class="form-grid mt-3">
      <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
      <label class="field"><span>نام واکسن *</span><input type="text" name="vaccine_name" required></label>
      <label class="field"><span>سری ساخت</span><input type="text" name="batch_number"></label>
      <label class="field"><span>شرکت سازنده</span><input type="text" name="manufacturer"></label>
      <?= jalali_picker('administered_date', date('Y-m-d'), 'تاریخ تزریق *', true) ?>
      <?= jalali_picker('next_due_date', null, 'نوبت بعدی') ?>
      <label class="field form-grid-span"><span>یادداشت</span><input type="text" name="notes"></label>
      <button class="btn btn-primary btn-sm" type="submit">ثبت واکسیناسیون</button>
    </form>
  <?php endif; ?>
</div>

<div class="card">
  <h2 class="section-title">ویزیت‌ها</h2>
  <?php if ($visits === []): ?>
    <p class="empty">هنوز ویزیتی ثبت نشده است.</p>
  <?php else: ?>
    <?php foreach ($visits as $v): ?>
      <div style="border:1px solid var(--border);border-radius:12px;padding:1rem;margin-bottom:.9rem">
        <div class="page-head" style="margin-bottom:.5rem">
          <strong><?= jalali($v['visited_at'] ?? null, 'Y/m/d H:i') ?></strong>
          <?php if (!empty($v['weight_kg'])): ?><span class="badge">وزن: <?= fa_digits($v['weight_kg']) ?> kg</span><?php endif; ?>
          <?php if (!empty($v['temperature_c'])): ?><span class="badge">دما: <?= fa_digits($v['temperature_c']) ?>°C</span><?php endif; ?>
          <?php if (!empty($v['amended_at'])): ?><span class="badge badge-warning">اصلاح‌شده: <?= jalali((string)$v['amended_at'], 'Y/m/d H:i') ?></span><?php endif; ?>
        </div>
        <dl class="detail-grid">
          <div><dt>علت مراجعه</dt><dd style="font-weight:500"><?= e($v['chief_complaint'] ?? '') ?></dd></div>
          <div><dt>اقدامات انجام‌شده</dt><dd style="font-weight:500"><?= nl2br(e($v['actions_taken'] ?? '')) ?></dd></div>
          <?php if (!empty($v['examination_summary'])): ?><div><dt>خلاصه معاینه</dt><dd style="font-weight:500"><?= nl2br(e($v['examination_summary'])) ?></dd></div><?php endif; ?>
          <?php if (!empty($v['recommendations'])): ?><div><dt>توصیه‌ها</dt><dd style="font-weight:500"><?= nl2br(e($v['recommendations'])) ?></dd></div><?php endif; ?>
          <?php if (!$isCustomer && !empty($v['internal_doctor_note'])): ?><div><dt>یادداشت داخلی پزشک</dt><dd style="font-weight:500"><?= nl2br(e($v['internal_doctor_note'])) ?></dd></div><?php endif; ?>
          <?php if (!empty($v['next_visit_date'])): ?><div><dt>ویزیت بعدی</dt><dd><?= jalali((string)$v['next_visit_date'], 'Y/m/d') ?></dd></div><?php endif; ?>
        </dl>
        <?php if ($canMedicalWrite): ?>
          <details>
            <summary class="btn btn-ghost btn-sm" style="cursor:pointer">ثبت اصلاحیه برای این ویزیت</summary>
            <form method="post" action="/visits/<?= (int)$v['id'] ?>/amend" class="form-stack mt-3" style="max-width:640px">
              <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
              <label class="field"><span>خلاصه معاینه اصلاح‌شده</span><textarea name="examination_summary" rows="2"><?= e($v['examination_summary'] ?? '') ?></textarea></label>
              <label class="field"><span>اقدامات اصلاح‌شده *</span><textarea name="actions_taken" rows="2" required><?= e($v['actions_taken'] ?? '') ?></textarea></label>
              <label class="field"><span>توصیه‌های اصلاح‌شده</span><textarea name="recommendations" rows="2"><?= e($v['recommendations'] ?? '') ?></textarea></label>
              <label class="field"><span>دلیل اصلاحیه *</span><input type="text" name="reason" required></label>
              <button class="btn btn-primary btn-sm" type="submit">ثبت اصلاحیه</button>
            </form>
          </details>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<div class="grid-2">
  <div class="card">
    <h2 class="section-title">شناسنامه حیوان</h2>
    <?php if ($passport): ?>
      <dl class="detail-grid">
        <div><dt>شماره شناسنامه</dt><dd><code><?= e($passport['passport_number']) ?></code></dd></div>
        <div><dt>تاریخ صدور</dt><dd><?= !empty($passport['issued_date']) ? jalali((string)$passport['issued_date'], 'Y/m/d') : '—' ?></dd></div>
        <div><dt>مرجع صادرکننده</dt><dd><?= e($passport['issuing_authority'] ?? '—') ?></dd></div>
      </dl>
    <?php else: ?>
      <p class="empty">شناسنامه‌ای ثبت نشده است.</p>
    <?php endif; ?>
    <?php if ($canDocs): ?>
      <form method="post" action="/pets/<?= (int)$pet['id'] ?>/passport" class="form-grid mt-3" enctype="multipart/form-data">
        <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
        <label class="field"><span>شماره شناسنامه *</span><input type="text" name="passport_number" required value="<?= e($passport['passport_number'] ?? '') ?>"></label>
        <?= jalali_picker('issued_date', $passport['issued_date'] ?? null, 'تاریخ صدور') ?>
        <label class="field"><span>مرجع صادرکننده</span><input type="text" name="issuing_authority" value="<?= e($passport['issuing_authority'] ?? '') ?>"></label>
        <label class="field"><span>تصویر شناسنامه</span><input type="file" name="passport" accept="image/*,.pdf"></label>
        <button class="btn btn-primary btn-sm" type="submit">ذخیره شناسنامه</button>
      </form>
    <?php endif; ?>
  </div>

  <div class="card">
    <h2 class="section-title">بیمه‌ها</h2>
    <?php if ($insurances === []): ?>
      <p class="empty">بیمه‌ای ثبت نشده است.</p>
    <?php else: ?>
      <ul class="list-plain">
      <?php foreach ($insurances as $ins): ?>
        <li>
          <strong><?= e($ins['provider_name']) ?></strong> — <?= e($ins['coverage_type']) ?> <?= $insuranceFa[$ins['status'] ?? 'active'] ?? '' ?>
          <br><small class="muted">بیمه‌نامه <code><?= e($ins['policy_number']) ?></code> — از <?= jalali((string)$ins['start_date'], 'Y/m/d') ?> تا <?= jalali((string)$ins['end_date'], 'Y/m/d') ?></small>
          <?php if ($canDocs): ?>
            <form method="post" action="/pets/<?= (int)$pet['id'] ?>/insurance/<?= (int)$ins['id'] ?>/delete" class="inline-form" data-confirm="این بیمه حذف شود؟"><input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>"><button class="btn btn-ghost btn-sm" type="submit">حذف</button></form>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <?php if ($canDocs): ?>
      <form method="post" action="/pets/<?= (int)$pet['id'] ?>/insurance" class="form-grid mt-3" enctype="multipart/form-data">
        <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
        <label class="field"><span>شرکت بیمه *</span><input type="text" name="provider_name" required></label>
        <label class="field"><span>شماره بیمه‌نامه *</span><input type="text" name="policy_number" required></label>
        <label class="field"><span>نوع پوشش *</span><input type="text" name="coverage_type" required></label>
        <?= jalali_picker('start_date', null, 'از تاریخ *', true) ?>
        <?= jalali_picker('end_date', null, 'تا تاریخ *', true) ?>
        <label class="field"><span>تصویر بیمه‌نامه</span><input type="file" name="insurance" accept="image/*,.pdf"></label>
        <button class="btn btn-primary btn-sm" type="submit">ثبت بیمه</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <h2 class="section-title">مدارک و مستندات</h2>
  <?php if ($documents === []): ?>
    <p class="empty">مدرکی بارگذاری نشده است.</p>
  <?php else: ?>
    <ul class="list-plain">
    <?php foreach ($documents as $doc): ?>
      <li style="display:flex;justify-content:space-between;gap:1rem;align-items:center">
        <span>
          <a href="/files/<?= e($doc['file_uuid']) ?>" target="_blank" rel="noopener"><?= e($doc['title']) ?></a>
          <small class="muted">— <?= e($doc['document_type'] ?? '') ?> — <?= e($doc['original_name'] ?? '') ?> — <?= jalali($doc['created_at'] ?? null, 'Y/m/d') ?></small>
          <?php if (!empty($doc['description'])): ?><br><small><?= e($doc['description']) ?></small><?php endif; ?>
        </span>
        <?php if ($canDocs): ?>
          <form method="post" action="/pets/<?= (int)$pet['id'] ?>/documents/<?= (int)$doc['id'] ?>/delete" data-confirm="این مدرک حذف شود؟"><input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>"><button class="btn btn-sm btn-ghost" type="submit">حذف</button></form>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
    </ul>
  <?php endif; ?>
  <?php if ($canDocs): ?>
    <form method="post" action="/pets/<?= (int)$pet['id'] ?>/documents" class="form-grid mt-3" enctype="multipart/form-data">
      <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
      <label class="field"><span>عنوان مدرک *</span><input type="text" name="title" required></label>
      <label class="field"><span>نوع مدرک</span>
        <select name="document_type"><option value="lab_result">نتیجه آزمایش</option><option value="imaging">تصویربرداری</option><option value="prescription">نسخه</option><option value="vaccination_card">کارت واکسن</option><option value="passport">شناسنامه</option><option value="insurance">بیمه</option><option value="other">سایر</option></select></label>
      <label class="field"><span>فایل *</span><input type="file" name="document" required accept="image/*,.pdf"></label>
      <label class="field form-grid-span"><span>توضیح</span><input type="text" name="description"></label>
      <label class="field checkbox-field"><input type="checkbox" name="is_visible_to_customer" value="1"> نمایش برای مشتری</label>
      <button class="btn btn-primary btn-sm" type="submit">بارگذاری مدرک</button>
    </form>
  <?php endif; ?>
</div>
