<?php page_title('حیوانات'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">حیوانات</h1>
        <p class="page-head__desc"><?= fa_num($pets['total']) ?> حیوان در سامانه ثبت شده است.</p>
    </div>
    <div class="page-actions">
        <a class="btn" href="<?= e(url('/admin/pets/create')) ?>"><?= icon('plus') ?> حیوان جدید</a>
    </div>
</div>

<div class="card">
    <form class="search-form mb-2" method="get" action="<?= e(url('/admin/pets')) ?>">
        <input class="input" type="search" name="q" value="<?= e($search) ?>" placeholder="جستجو با نام حیوان یا مشتری">
        <button class="btn btn--outline" type="submit"><?= icon('search', 'icon icon--sm') ?> جستجو</button>
    </form>

    <?php if ($pets['items'] === []): ?>
        <div class="empty"><?= icon('paw') ?><div>حیوانی یافت نشد.</div></div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>نام حیوان</th>
                    <th>نوع / نژاد</th>
                    <th>مشتری</th>
                    <th>وضعیت ویزیت</th>
                    <th>جنسیت</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($pets['items'] as $pet): ?>
                    <tr>
                        <td><a href="<?= e(url('/admin/pets/' . $pet['id'])) ?>"><?= e($pet['name']) ?></a></td>
                        <td><?= e($pet['pet_type_name']) ?><?= $pet['breed_name'] ? ' · ' . e($pet['breed_name']) : '' ?></td>
                        <td>
                            <a href="<?= e(url('/admin/customers/' . $pet['customer_id'])) ?>"><?= e($pet['customer_name']) ?></a>
                            <span class="cell-sub" dir="ltr"><?= fa_num($pet['customer_mobile']) ?></span>
                        </td>
                        <td>
                            <span class="badge <?= $pet['visit_status'] === 'visited' ? 'badge--success' : 'badge--warning' ?>">
                                <?= e(pet_visit_status_label((string) $pet['visit_status'])) ?>
                            </span>
                        </td>
                        <td><?= e(pet_gender_label($pet['gender'])) ?></td>
                        <td class="actions">
                            <a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/pets/' . $pet['id'] . '/edit')) ?>">ویرایش</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
        $page = $pets['page'];
        $pages = $pets['pages'];
        include app()->path('resources/views/partials/pagination.php');
        ?>
    <?php endif; ?>
</div>
