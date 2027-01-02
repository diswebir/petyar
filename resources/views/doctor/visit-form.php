<?php
/** @var array $appointment */ /** @var array|null $pet */ /** @var string $backUrl */ /** @var array $oldInput */
$a = $appointment;
$isDoctor = str_contains((string)$backUrl, '/doctor/');
$action = ($isDoctor ? '/doctor/appointments/' : '/admin/appointments/') . (int)$a['id'] . '/complete';
$severityOptions = static function (string $name, array $opts): string {
    $h = '';
    foreach ($opts as $v => $label) { $h .= '<option value="' . e($v) . '">' . e($label) . '</option>'; }
    return $h;
};
?>
<div class="page-head">
  <h1 class="page-title">تکمیل ویزیت — نوبت <code><?= e($a['appointment_code'] ?? '') ?></code></h1>
  <span class="spacer"></span>
  <a class="btn btn-ghost" href="<?= e($backUrl) ?>">بازگشت به نوبت</a>
</div>

<?php if ($pet): ?><p class="muted">حیوان: <strong><?= e($pet['name']) ?></strong> (<?= e($pet['pet_code'] ?? '') ?>) — <?= e($pet['type_name'] ?? '') ?></p><?php endif; ?>

<div class="card">
<form method="post" action="<?= $action ?>" class="form-stack" style="max-width:900px">
  <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">

  <label class="field"><span>علت مراجعه *</span><textarea name="chief_complaint" rows="2" required><?= e(old_value($oldInput, 'chief_complaint')) ?></textarea></label>
  <div class="form-grid">
    <label class="field"><span>وزن (کیلوگرم)</span><input type="number" step="0.01" min="0" name="weight_kg" value="<?= e(old_value($oldInput, 'weight_kg', (string)($pet['weight_kg'] ?? ''))) ?>"></label>
    <label class="field"><span>دمای بدن (سانتی‌گراد)</span><input type="number" step="0.1" name="temperature_c" value="<?= e(old_value($oldInput, 'temperature_c')) ?>"></label>
    <?= jalali_picker('next_visit_date', null, 'تاریخ ویزیت بعدی') ?>
  </div>
  <label class="field"><span>خلاصه معاینه</span><textarea name="examination_summary" rows="3"><?= e(old_value($oldInput, 'examination_summary')) ?></textarea></label>
  <label class="field"><span>اقدامات انجام‌شده *</span><textarea name="actions_taken" rows="3" required><?= e(old_value($oldInput, 'actions_taken')) ?></textarea></label>
  <label class="field"><span>توصیه‌ها</span><textarea name="recommendations" rows="2"><?= e(old_value($oldInput, 'recommendations')) ?></textarea></label>
  <label class="field"><span>یادداشت داخلی پزشک (مشتری نمی‌بیند)</span><textarea name="internal_doctor_note" rows="2"></textarea></label>

  <h2 class="section-title">تشخیص‌ها (حداکثر ۳ ردیف)</h2>
  <?php for ($i = 0; $i < 3; $i++): ?>
  <div class="form-grid">
    <label class="field"><span>نام بیماری</span><input type="text" name="diagnoses[<?= $i ?>][disease_name]"></label>
    <label class="field"><span>شدت</span><select name="diagnoses[<?= $i ?>][severity]"><?= $severityOptions('', ['mild' => 'خفیف', 'moderate' => 'متوسط', 'severe' => 'شدید']) ?></select></label>
    <label class="field"><span>یادداشت</span><input type="text" name="diagnoses[<?= $i ?>][notes]"></label>
    <label class="field checkbox-field"><input type="checkbox" name="diagnoses[<?= $i ?>][is_visible_to_customer]" value="1" checked> قابل مشاهده برای مشتری</label>
  </div>
  <?php endfor; ?>

  <h2 class="section-title">واکسیناسیون‌های این ویزیت (حداکثر ۳ ردیف)</h2>
  <?php for ($i = 0; $i < 3; $i++): ?>
  <div class="form-grid">
    <label class="field"><span>نام واکسن</span><input type="text" name="vaccinations[<?= $i ?>][vaccine_name]"></label>
    <label class="field"><span>سری ساخت (batch)</span><input type="text" name="vaccinations[<?= $i ?>][batch_number]"></label>
    <label class="field"><span>شرکت سازنده</span><input type="text" name="vaccinations[<?= $i ?>][manufacturer]"></label>
    <?= jalali_picker('vaccinations[' . $i . '][administered_date]', date('Y-m-d'), 'تاریخ تزریق') ?>
    <?= jalali_picker('vaccinations[' . $i . '][next_due_date]', null, 'نوبت بعدی') ?>
  </div>
  <?php endfor; ?>

  <h2 class="section-title">حساسیت‌های جدید (حداکثر ۳ ردیف)</h2>
  <?php for ($i = 0; $i < 3; $i++): ?>
  <div class="form-grid">
    <label class="field"><span>ماده حساسیت‌زا</span><input type="text" name="allergies[<?= $i ?>][allergen]"></label>
    <label class="field"><span>نوع</span><select name="allergies[<?= $i ?>][allergy_type]"><option value="drug">دارویی</option><option value="food">غذایی</option><option value="environmental">محیطی</option><option value="other">سایر</option></select></label>
    <label class="field"><span>شدت</span><select name="allergies[<?= $i ?>][severity]"><?= $severityOptions('', ['mild' => 'خفیف', 'moderate' => 'متوسط', 'severe' => 'شدید', 'life_threatening' => 'تهدیدکننده حیات']) ?></select></label>
    <label class="field"><span>واکنش</span><input type="text" name="allergies[<?= $i ?>][reaction]"></label>
  </div>
  <?php endfor; ?>

  <div class="actions">
    <button class="btn btn-primary" type="submit">ثبت ویزیت و تکمیل نوبت</button>
    <a class="btn btn-secondary" href="<?= e($backUrl) ?>">انصراف</a>
  </div>
  <p class="hint">با ثبت، وضعیت نوبت «تکمیل‌شده» می‌شود و حیوان از حالت ویزیت‌نشده خارج می‌شود. این ثبت قابل حذف نیست؛ اصلاح فقط با «اصلاحیه» از پرونده پزشکی انجام می‌شود.</p>
</form>
</div>
