<?php page_title('بیماران من'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">بیماران من</h1>
        <p class="page-head__desc"><?= fa_num(count($customers)) ?> مشتری به شما اختصاص داده شده است.</p>
    </div>
</div>

<?php if ($customers === []): ?>
    <div class="card"><div class="empty"><?= icon('users') ?><div>هنوز مشتری‌ای به شما اختصاص داده نشده است.</div></div></div>
<?php else: ?>
    <div class="grid grid--3">
        <?php foreach ($customers as $customer): ?>
            <div class="card">
                <div class="card__head">
                    <div class="row">
                        <div class="avatar-sm"><?= e(mb_substr((string) $customer['full_name'], 0, 1)) ?></div>
                        <div>
                            <h2 class="card__title"><?= e($customer['full_name']) ?></h2>
                            <span class="cell-sub" dir="ltr"><?= fa_num($customer['mobile']) ?></span>
                        </div>
                    </div>
                </div>
                <p class="text-small muted mb-2"><?= fa_num($customer['pets_count']) ?> حیوان ثبت شده</p>
                <a class="btn btn--outline btn--sm" href="<?= e(url('/doctor/patients/' . $customer['id'])) ?>">مشاهده پرونده</a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
