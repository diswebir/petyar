<?php
page_title('حیوانات من');
$unvisited = $unvisited ?? 0;
$limit = $limit ?? 0;
$limitReached = $limitReached ?? ($limit > 0 && $unvisited >= $limit);
?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">حیوانات من</h1>
        <p class="page-head__desc">
            <?= fa_num(count($pets)) ?> حیوان ثبت شده · سقف حیوانات ویزیت‌نشده: <?= fa_num($limit) ?>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn" href="<?= e(url('/customer/pets/create')) ?>"><?= icon('plus') ?> ثبت حیوان جدید</a>
    </div>
</div>

<?php if ($limitReached): ?>
    <div class="alert alert--warning">
        <?= icon('alert') ?>
        <div>
            تعداد حیوانات ویزیت‌نشده شما به سقف مجاز (<?= fa_num($limit) ?>) رسیده است.
            برای ثبت حیوان جدید، ابتدا یکی از حیوانات را به ویزیت ببرید یا با کلینیک تماس بگیرید.
        </div>
    </div>
<?php endif; ?>

<?php if ($pets === []): ?>
    <div class="card"><div class="empty"><?= icon('paw') ?><div>هنوز حیوانی ثبت نکرده‌اید.</div>
        <a class="btn btn--outline btn--sm" href="<?= e(url('/customer/pets/create')) ?>">ثبت اولین حیوان</a></div></div>
<?php else: ?>
    <div class="grid grid--3">
        <?php foreach ($pets as $pet): ?>
            <div class="card pet-card" data-pet-type="<?= (int) $pet['pet_type_id'] ?>">
                <div class="card__head">
                    <div>
                        <h2 class="card__title"><?= e($pet['name']) ?></h2>
                        <span class="cell-sub"><?= e($pet['pet_type_name']) ?><?= $pet['breed_name'] ? ' · ' . e($pet['breed_name']) : '' ?></span>
                    </div>
                    <span class="badge <?= $pet['visit_status'] === 'visited' ? 'badge--success' : 'badge--warning' ?>">
                        <?= e(pet_visit_status_label((string) $pet['visit_status'])) ?>
                    </span>
                </div>
                <dl class="kv kv--tight">
                    <dt>جنسیت</dt><dd><?= e(pet_gender_label($pet['gender'])) ?></dd>
                    <dt>تولد</dt><dd><?= $pet['birth_date'] ? e(jdate($pet['birth_date'])) : '—' ?></dd>
                    <dt>وزن</dt><dd><?= $pet['weight'] !== null ? fa_num($pet['weight']) . ' کیلوگرم' : '—' ?></dd>
                </dl>
                <div class="row mt-2">
                    <a class="btn btn--outline btn--sm" href="<?= e(url('/customer/pets/' . $pet['id'])) ?>">پرونده</a>
                    <a class="btn btn--ghost btn--sm" href="<?= e(url('/customer/pets/' . $pet['id'] . '/edit')) ?>">ویرایش</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
