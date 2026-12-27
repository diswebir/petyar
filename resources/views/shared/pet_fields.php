<?php
/** @var array<string,mixed>|null $pet */
/** @var array<int,array<string,mixed>> $types */
/** @var array<int,array<string,mixed>> $breeds */
$petId = $pet['id'] ?? null;
$selectedType = (int) old('pet_type_id', $pet['pet_type_id'] ?? 0);
$selectedBreed = (int) old('breed_id', $pet['breed_id'] ?? 0);
?>
<div class="form-grid">
    <div class="field">
        <label for="name">نام حیوان</label>
        <input class="input" id="name" name="name" value="<?= e((string) old('name', $pet['name'] ?? '')) ?>" required>
        <?php if (error_for('name')): ?><small class="error"><?= e(error_for('name')) ?></small><?php endif; ?>
    </div>
    <div class="field">
        <label for="pet_type_id">نوع حیوان</label>
        <select class="select" id="pet_type_id" name="pet_type_id" data-pet-type required>
            <option value="">انتخاب نوع</option>
            <?php foreach ($types as $type): ?>
                <option value="<?= (int) $type['id'] ?>" <?= $selectedType === (int) $type['id'] ? 'selected' : '' ?>>
                    <?= e($type['name_fa']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (error_for('pet_type_id')): ?><small class="error"><?= e(error_for('pet_type_id')) ?></small><?php endif; ?>
    </div>
    <div class="field">
        <label for="breed_id">نژاد</label>
        <select class="select" id="breed_id" name="breed_id" data-pet-breed>
            <option value="">نامشخص</option>
            <?php foreach ($breeds as $breed): ?>
                <option value="<?= (int) $breed['id'] ?>"
                        data-type="<?= (int) $breed['pet_type_id'] ?>"
                        <?= $selectedBreed === (int) $breed['id'] ? 'selected' : '' ?>>
                    <?= e($breed['name_fa']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label for="gender">جنسیت</label>
        <select class="select" id="gender" name="gender">
            <?php $gender = (string) old('gender', $pet['gender'] ?? 'unknown'); ?>
            <option value="unknown" <?= $gender === 'unknown' ? 'selected' : '' ?>>نامشخص</option>
            <option value="male" <?= $gender === 'male' ? 'selected' : '' ?>>نر</option>
            <option value="female" <?= $gender === 'female' ? 'selected' : '' ?>>ماده</option>
        </select>
    </div>
    <div class="field">
        <label for="birth_date">تاریخ تولد (شمسی)</label>
        <input class="input" id="birth_date" name="birth_date" value="<?= e((string) old('birth_date', date_input_value($pet['birth_date'] ?? null))) ?>" placeholder="1402/05/12" dir="ltr">
    </div>
    <div class="field">
        <label for="weight">وزن (کیلوگرم)</label>
        <input class="input" id="weight" name="weight" value="<?= e((string) old('weight', $pet['weight'] ?? '')) ?>" inputmode="decimal" dir="ltr">
    </div>
    <div class="field">
        <label for="color">رنگ</label>
        <input class="input" id="color" name="color" value="<?= e((string) old('color', $pet['color'] ?? '')) ?>">
    </div>
    <div class="field">
        <label for="microchip_code">کد میکروچیپ</label>
        <input class="input" id="microchip_code" name="microchip_code" value="<?= e((string) old('microchip_code', $pet['microchip_code'] ?? '')) ?>" dir="ltr">
    </div>
    <div class="field field--full">
        <label for="notes">یادداشت</label>
        <textarea class="textarea" id="notes" name="notes"><?= e((string) old('notes', $pet['notes'] ?? '')) ?></textarea>
    </div>
</div>
