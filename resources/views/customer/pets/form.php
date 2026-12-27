<?php /** @var array|null $pet */ /** @var list<array> $types */ /** @var array $breedsByType */ /** @var array $oldInput */ $isEdit = $pet !== null; ?>
<h1 class="page-title"><?= $isEdit ? 'ویرایش حیوان' : 'افزودن حیوان' ?></h1>
<div class="card">
<form method="post" action="<?= $isEdit ? '/customer/pets/' . (int)$pet['id'] . '/update' : '/customer/pets' ?>" class="form-grid" enctype="multipart/form-data">
  <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
  <label class="field"><span>نام حیوان *</span><input type="text" name="name" required value="<?= e(old_value($oldInput, 'name', (string)($pet['name'] ?? ''))) ?>"></label>
  <label class="field"><span>نوع حیوان *</span>
    <select name="pet_type_id" id="petType" required>
      <option value="">انتخاب کنید…</option>
      <?php foreach ($types as $t): ?><option value="<?= (int)$t['id'] ?>" <?= old_value($oldInput, 'pet_type_id', (string)($pet['pet_type_id'] ?? '')) === (string)$t['id'] ? 'selected' : '' ?>><?= e($t['name_fa']) ?></option><?php endforeach; ?>
    </select></label>
  <label class="field"><span>نژاد</span>
    <select name="pet_breed_id" id="petBreed" data-breeds-for="petType" data-breeds-json="breedsJson" data-selected="<?= e((string)($pet['pet_breed_id'] ?? '')) ?>"></select></label>
  <script type="application/json" id="breedsJson"><?php $out = []; foreach ($breedsByType as $tid => $bs) { $out[$tid] = array_map(static fn($b) => ['id' => (int)$b['id'], 'name_fa' => $b['name_fa']], $bs); } echo json_encode($out, JSON_UNESCAPED_UNICODE); ?></script>
  <label class="field"><span>گونه (اختیاری)</span><input type="text" name="species" value="<?= e(old_value($oldInput, 'species', (string)($pet['species'] ?? ''))) ?>"></label>
  <label class="field"><span>جنسیت</span>
    <select name="gender">
      <option value="unknown">نامشخص</option>
      <option value="male" <?= old_value($oldInput, 'gender', (string)($pet['gender'] ?? 'unknown')) === 'male' ? 'selected' : '' ?>>نر</option>
      <option value="female" <?= old_value($oldInput, 'gender', (string)($pet['gender'] ?? 'unknown')) === 'female' ? 'selected' : '' ?>>ماده</option>
    </select></label>
  <?= jalali_picker('birth_date', $pet['birth_date'] ?? null, 'تاریخ تولد') ?>
  <label class="field"><span>وزن تقریبی (کیلوگرم)</span><input type="number" step="0.01" min="0" name="weight_kg" value="<?= e(old_value($oldInput, 'weight_kg', (string)($pet['weight_kg'] ?? ''))) ?>"></label>
  <label class="field"><span>رنگ / نشانه‌ها</span><input type="text" name="color" value="<?= e(old_value($oldInput, 'color', (string)($pet['color'] ?? ''))) ?>"></label>
  <label class="field"><span>شماره میکروچیپ</span><input type="text" name="microchip_number" dir="ltr" value="<?= e(old_value($oldInput, 'microchip_number', (string)($pet['microchip_number'] ?? ''))) ?>"></label>
  <label class="field checkbox-field"><input type="checkbox" name="is_neutered" value="1" <?= ((int)($pet['is_neutered'] ?? 0) === 1) ? 'checked' : '' ?>> عقیم‌شده</label>
  <label class="field form-grid-span"><span>حساسیت‌های شناخته‌شده</span><textarea name="initial_allergies_summary" rows="2"><?= e(old_value($oldInput, 'initial_allergies_summary', (string)($pet['initial_allergies_summary'] ?? ''))) ?></textarea></label>
  <label class="field form-grid-span"><span>یادداشت درباره حیوان</span><textarea name="notes" rows="3"><?= e(old_value($oldInput, 'notes', (string)($pet['notes'] ?? ''))) ?></textarea></label>
  <label class="field form-grid-span"><span>تصویر حیوان</span><input type="file" name="avatar" accept="image/*"></label>
  <div class="actions form-grid-span">
    <button class="btn btn-primary" type="submit"><?= $isEdit ? 'ذخیره تغییرات' : 'ثبت حیوان' ?></button>
    <a class="btn btn-secondary" href="<?= $isEdit ? '/customer/pets/' . (int)$pet['id'] : '/customer/pets' ?>">انصراف</a>
  </div>
</form>
</div>
<?php if ($isEdit): ?>
<form method="post" action="/customer/pets/<?= (int)$pet['id'] ?>/archive" data-confirm="این حیوان حذف شود؟ سوابق پزشکی آن پنهان خواهد شد.">
  <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
  <button class="btn btn-danger" type="submit">حذف حیوان</button>
</form>
<?php endif; ?>
