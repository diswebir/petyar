<?php page_title('پرونده مشتری'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title"><?= e($customer['full_name']) ?></h1>
        <p class="page-head__desc">
            <span dir="ltr"><?= fa_num($customer['mobile']) ?></span>
            · پزشک مسئول: <?= e($currentDoctor['full_name'] ?? 'تعیین نشده') ?>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn btn--outline" href="<?= e(url('/admin/customers/' . $customer['id'] . '/edit')) ?>"><?= icon('edit') ?> ویرایش</a>
        <a class="btn" href="<?= e(url('/admin/appointments/create?customer_id=' . $customer['id'])) ?>"><?= icon('plus') ?> نوبت جدید</a>
        <form method="post" action="<?= e(url('/admin/customers/' . $customer['id'] . '/archive')) ?>" data-confirm="مشتری بایگانی شود؟ این عملیات حساب ورود او را غیرفعال می‌کند.">
            <?= csrf_field() ?>
            <button class="btn btn--ghost btn--sm" type="submit"><?= icon('trash', 'icon icon--sm') ?> بایگانی</button>
        </form>
    </div>
</div>

<div class="grid grid--sidebar">
    <div>
        <div class="card">
            <div class="card__head">
                <div>
                    <h2 class="card__title">حیوانات</h2>
                    <p class="card__hint"><?= fa_num($unvisited) ?> حیوان ویزیت‌نشده از سقف <?= fa_num($unvisitedLimit) ?></p>
                </div>
                <a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/pets/create?customer_id=' . $customer['id'])) ?>"><?= icon('plus', 'icon icon--sm') ?> افزودن حیوان</a>
            </div>
            <?php if ($pets === []): ?>
                <div class="empty"><?= icon('paw') ?><div>حیوانی برای این مشتری ثبت نشده است.</div></div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>نام</th><th>نوع / نژاد</th><th>وضعیت</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($pets as $pet): ?>
                            <tr>
                                <td><a href="<?= e(url('/admin/pets/' . $pet['id'])) ?>"><?= e($pet['name']) ?></a></td>
                                <td><?= e($pet['pet_type_name']) ?><?= $pet['breed_name'] ? ' · ' . e($pet['breed_name']) : '' ?></td>
                                <td>
                                    <span class="badge <?= $pet['visit_status'] === 'visited' ? 'badge--success' : 'badge--warning' ?>">
                                        <?= e(pet_visit_status_label((string) $pet['visit_status'])) ?>
                                    </span>
                                </td>
                                <td><a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/pets/' . $pet['id'])) ?>">پرونده</a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card__head"><h2 class="card__title">نوبت‌های مشتری</h2></div>
            <?php if ($appointments === []): ?>
                <div class="empty"><?= icon('clock') ?><div>نوبتی ثبت نشده است.</div></div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>تاریخ</th><th>ساعت</th><th>حیوان</th><th>پزشک</th><th>وضعیت</th></tr></thead>
                        <tbody>
                        <?php foreach ($appointments as $row): ?>
                            <tr>
                                <td class="nowrap"><?= e(jdate($row['appointment_date'])) ?></td>
                                <td><?= fa_num(substr((string) $row['start_time'], 0, 5)) ?></td>
                                <td><?= e($row['pet_name']) ?></td>
                                <td><?= e($row['doctor_name']) ?></td>
                                <td>
                                    <a href="<?= e(url('/admin/appointments/' . $row['id'])) ?>">
                                        <span class="badge <?= e(appointment_status_class((string) $row['status'])) ?>"><?= e(appointment_status_label((string) $row['status'])) ?></span>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card__head"><h2 class="card__title">اطلاعات تماس</h2></div>
        <dl class="kv">
            <dt>موبایل</dt><dd dir="ltr"><?= fa_num($customer['mobile']) ?></dd>
            <dt>تلفن ثابت</dt><dd dir="ltr"><?= e($customer['phone'] ?? '—') ?></dd>
            <dt>کد ملی</dt><dd dir="ltr"><?= e($customer['national_code'] ?? '—') ?></dd>
            <dt>حساب ورود</dt>
            <dd><?= $customer['user_id'] !== null ? 'فعال' : 'ندارد' ?></dd>
            <dt>تاریخ ثبت</dt><dd><?= e(jdatetime($customer['created_at'])) ?></dd>
        </dl>
        <?php if (!empty($customer['address'])): ?>
            <div class="divider"></div>
            <p class="text-small muted mb-0"><?= nl2br(e($customer['address'])) ?></p>
        <?php endif; ?>
        <?php if (!empty($customer['notes'])): ?>
            <div class="divider"></div>
            <div class="alert alert--info">
                <?= icon('info') ?>
                <div><?= nl2br(e($customer['notes'])) ?></div>
            </div>
        <?php endif; ?>
    </div>
</div>
