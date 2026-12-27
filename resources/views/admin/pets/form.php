<?php page_title($pet === null ? 'حیوان جدید' : 'ویرایش حیوان'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title"><?= $pet === null ? 'ثبت حیوان جدید' : 'ویرایش حیوان' ?></h1>
        <p class="page-head__desc">مشخصات حیوان و مالک او را ثبت کنید.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn--ghost" href="<?= e(url('/admin/pets')) ?>">بازگشت</a>
    </div>
</div>

<div class="card">
    <?php include app()->path('resources/views/partials/errors.php'); ?>
    <form method="post" action="<?= e(url($pet === null ? '/admin/pets' : '/admin/pets/' . $pet['id'])) ?>">
        <?= csrf_field() ?>
        <div class="form-grid mb-2">
            <div class="field field--full">
                <label for="customer_id">مشتری (مالک)</label>
                <?php if ($pet === null): ?>
                    <select class="select" id="customer_id" name="customer_id" required>
                        <option value="">انتخاب مشتری</option>
                        <?php foreach ($customers as $customer): ?>
                            <option value="<?= (int) $customer['id'] ?>" <?= (int) old('customer_id', $preselectedCustomer ?? 0) === (int) $customer['id'] ? 'selected' : '' ?>>
                                <?= e($customer['full_name']) ?> — <?= fa_num($customer['mobile']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php else: ?>
                    <input class="input" value="<?= e($pet['customer_name'] ?? '') ?>" disabled>
                    <small class="hint">برای انتقال حیوان به مشتری دیگر، حیوان جدید ثبت کنید.</small>
                <?php endif; ?>
            </div>
        </div>

        <?php include app()->path('resources/views/shared/pet_fields.php'); ?>

        <div class="form-actions">
            <a class="btn btn--ghost" href="<?= e(url('/admin/pets')) ?>">انصراف</a>
            <button class="btn" type="submit"><?= icon('save') ?> ذخیره</button>
        </div>
    </form>
</div>
