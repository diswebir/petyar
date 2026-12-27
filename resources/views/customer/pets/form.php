<?php
page_title($pet === null ? 'ثبت حیوان' : 'ویرایش حیوان');
$limit = $limit ?? 0;
$limitReached = $limitReached ?? false;
?>
<div class="page-head">
    <div>
        <h1 class="page-head__title"><?= $pet === null ? 'ثبت حیوان جدید' : 'ویرایش ' . e($pet['name']) ?></h1>
        <p class="page-head__desc">هرچه مشخصات کامل‌تر باشد، روند ویزیت سریع‌تر انجام می‌شود.</p>
    </div>
    <div class="page-actions"><a class="btn btn--ghost" href="<?= e(url('/customer/pets')) ?>">بازگشت</a></div>
</div>

<?php if ($pet === null && $limitReached): ?>
    <div class="alert alert--warning"><?= icon('alert') ?><div>سقف حیوانات ویزیت‌نشده (<?= fa_num($limit) ?>) تکمیل است.</div></div>
<?php endif; ?>

<div class="card">
    <?php include app()->path('resources/views/partials/errors.php'); ?>
    <form method="post" action="<?= e(url($pet === null ? '/customer/pets' : '/customer/pets/' . $pet['id'])) ?>">
        <?= csrf_field() ?>
        <?php include app()->path('resources/views/shared/pet_fields.php'); ?>
        <div class="form-actions">
            <a class="btn btn--ghost" href="<?= e(url('/customer/pets')) ?>">انصراف</a>
            <button class="btn" type="submit" <?= $pet === null && $limitReached ? 'disabled' : '' ?>><?= icon('save') ?> ذخیره</button>
        </div>
    </form>
</div>
