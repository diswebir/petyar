<?php /** @var array|null $pet */ /** @var array $customer */ /** @var list<array> $types */ /** @var array $breedsByType */ /** @var int $unvisitedCount */ /** @var int $maxUnvisited */ /** @var array $oldInput */ ?>
<h1 class="page-title">ثبت حیوان جدید برای <?= e(($customer['first_name'] ?? '') . ' ' . ($customer['last_name'] ?? '')) ?></h1>
<?php if ($unvisitedCount >= $maxUnvisited): ?>
  <div class="alert alert-warning">این مشتری در حال حاضر <?= fa_digits($unvisitedCount) ?> حیوان ویزیت‌نشده دارد (سقف مجاز <?= fa_digits($maxUnvisited) ?>). فقط مدیر با مجوز ویژه می‌تواند با فعال‌کردن گزینه زیر عبور کند.</div>
<?php endif; ?>
<div class="card">
<form method="post" action="/admin/customers/<?= (int)$customer['id'] ?>/pets" class="form-grid" enctype="multipart/form-data">
  <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
  <label class="field"><span>نام حیوان *</span><input type="text" name="name" required value="<?= e(old_value($oldInput, 'name')) ?>"></label>
  <label class="field"><span>نوع حیوان *</span>
    <select name="pet_type_id" id="petType" required>
      <option value="">انتخاب کنید…</option>
      <?php foreach ($types as $t): ?>
        <option value="<?= (int)$t['id'] ?>" <?= old_value($oldInput, 'pet_type_id') === (string)$t['id'] ? 'selected' : '' ?>><?= e($t['name_fa']) ?></option>
      <?php endforeach; ?>
    </select></label>
  <label class="field"><span>نژاد</span>
    <select name="pet_breed_id" id="petBreed" data-breeds-for="petType" data-breeds-json="breedsJson"></select></label>
  <script type="application/json" id="breedsJson"><?php $out = []; foreach ($breedsByType as $tid => $bs) { $out[$tid] = array_map(static fn($b) => ['id' => (int)$b['id'], 'name_fa' => $b['name_fa']], $bs); } echo json_encode($out, JSON_UNESCAPED_UNICODE); ?></script>
  <label class="field"><span>گونه (اختیاری، مثلاً سگ خانگی)</span><input type="text" name="species" value="<?= e(old_value($oldInput, 'species')) ?>"></label>
  <label class="field"><span>جنسیت</span>
    <select name="gender">
      <option value="unknown">نامشخص</option>
      <option value="male" <?= old_value($oldInput, 'gender') === 'male' ? 'selected' : '' ?>>نر</option>
      <option value="female" <?= old_value($oldInput, 'gender') === 'female' ? 'selected' : '' ?>>ماده</option>
    </select></label>
  <?= jalali_picker('birth_date', null, 'تاریخ تولد') ?>
  <label class="field"><span>وزن (کیلوگرم)</span><input type="number" step="0.01" min="0" name="weight_kg" value="<?= e(old_value($oldInput, 'weight_kg')) ?>"></label>
  <label class="field"><span>رنگ / نشانه‌ها</span><input type="text" name="color" value="<?= e(old_value($oldInput, 'color')) ?>"></label>
  <label class="field"><span>شماره میکروچیپ</span><input type="text" name="microchip_number" dir="ltr" value="<?= e(old_value($oldInput, 'microchip_number')) ?>"></label>
  <label class="field checkbox-field"><input type="checkbox" name="is_neutered" value="1" <?= old_value($oldInput, 'is_neutered') === '1' ? 'checked' : '' ?>> عقیم‌شده</label>
  <?php if ($unvisitedCount >= $maxUnvisited): ?>
    <label class="field checkbox-field form-grid-span"><input type="checkbox" name="override_unvisited_limit" value="1"> عبور از سقف حیوانات ویزیت‌نشده (نیازمند مجوز ویژه مدیریت — ثبت در لاگ حسابرسی)</label>
  <?php endif; ?>
  <label class="field form-grid-span"><span>خلاصه حساسیت‌های شناخته‌شده</span><textarea name="initial_allergies_summary" rows="2"><?= e(old_value($oldInput, 'initial_allergies_summary')) ?></textarea></label>
  <label class="field form-grid-span"><span>یادداشت درباره حیوان</span><textarea name="notes" rows="3"><?= e(old_value($oldInput, 'notes')) ?></textarea></label>
  <label class="field form-grid-span"><span>تصویر حیوان (اختیاری)</span><input type="file" name="avatar" accept="image/*"></label>
  <div class="actions form-grid-span">
    <button class="btn btn-primary" type="submit">ثبت حیوان</button>
    <a class="btn btn-secondary" href="/admin/customers/<?= (int)$customer['id'] ?>">انصراف</a>
  </div>
</form>
</div>
