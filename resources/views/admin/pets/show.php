<?php page_title('پرونده حیوان'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title"><?= e($pet['name']) ?></h1>
        <p class="page-head__desc">
            <?= e($pet['pet_type_name']) ?><?= $pet['breed_name'] ? ' · ' . e($pet['breed_name']) : '' ?>
            · مالک: <a href="<?= e(url('/admin/customers/' . $pet['customer_id'])) ?>"><?= e($pet['customer_name']) ?></a>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn btn--outline" href="<?= e(url('/admin/pets/' . $pet['id'] . '/edit')) ?>"><?= icon('edit') ?> ویرایش</a>
        <a class="btn" href="<?= e(url('/admin/appointments/create?customer_id=' . $pet['customer_id'] . '&pet_id=' . $pet['id'])) ?>"><?= icon('plus') ?> نوبت جدید</a>
        <form method="post" action="<?= e(url('/admin/pets/' . $pet['id'] . '/archive')) ?>" data-confirm="این حیوان بایگانی شود؟">
            <?= csrf_field() ?>
            <button class="btn btn--ghost btn--sm" type="submit">بایگانی</button>
        </form>
    </div>
</div>

<div class="grid grid--sidebar">
    <div>
        <div class="card">
            <div class="card__head">
                <h2 class="card__title">سوابق ویزیت</h2>
                <span class="badge <?= $pet['visit_status'] === 'visited' ? 'badge--success' : 'badge--warning' ?>">
                    <?= e(pet_visit_status_label((string) $pet['visit_status'])) ?>
                </span>
            </div>
            <?php if ($visits === []): ?>
                <div class="empty"><?= icon('clipboard') ?><div>هنوز ویزیتی ثبت نشده است.</div></div>
            <?php else: ?>
                <ul class="timeline">
                    <?php foreach ($visits as $visit): ?>
                        <li>
                            <time><?= e(jdate_long($visit['visit_date'])) ?> · <?= e($visit['doctor_name']) ?></time>
                            <strong>تشخیص:</strong> <?= e($visit['diagnosis']) ?>
                            <?php if (!empty($visit['treatment'])): ?>
                                <div class="text-small muted">درمان: <?= e($visit['treatment']) ?></div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card__head"><h2 class="card__title">نوبت‌ها</h2></div>
            <?php if ($appointments === []): ?>
                <div class="empty"><?= icon('clock') ?><div>نوبتی ثبت نشده است.</div></div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>تاریخ</th><th>ساعت</th><th>پزشک</th><th>نوع</th><th>وضعیت</th></tr></thead>
                        <tbody>
                        <?php foreach ($appointments as $row): ?>
                            <tr>
                                <td><?= e(jdate($row['appointment_date'])) ?></td>
                                <td><?= fa_num(substr((string) $row['start_time'], 0, 5)) ?></td>
                                <td><?= e($row['doctor_name']) ?></td>
                                <td><?= e($row['visit_type_name']) ?></td>
                                <td><a href="<?= e(url('/admin/appointments/' . $row['id'])) ?>"><span class="badge <?= e(appointment_status_class((string) $row['status'])) ?>"><?= e(appointment_status_label((string) $row['status'])) ?></span></a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <?php
        $canUpload = can('medical_records.create');
        $uploadAction = '/admin/pets/' . $pet['id'] . '/documents';
        $downloadBase = '/admin/documents';
        $deleteBase = '/admin/documents/{id}/delete';
        $returnTo = '/admin/pets/' . $pet['id'];
        include app()->path('resources/views/shared/documents.php');
        ?>

    </div>

    <div>
        <div class="card">
            <div class="card__head"><h2 class="card__title">مشخصات</h2></div>
            <dl class="kv">
                <dt>جنسیت</dt><dd><?= e(pet_gender_label($pet['gender'])) ?></dd>
                <dt>تاریخ تولد</dt><dd><?= $pet['birth_date'] ? e(jdate($pet['birth_date'])) : '—' ?></dd>
                <dt>وزن</dt><dd><?= $pet['weight'] !== null ? fa_num($pet['weight']) . ' کیلوگرم' : '—' ?></dd>
                <dt>رنگ</dt><dd><?= e($pet['color'] ?? '—') ?></dd>
                <dt>میکروچیپ</dt><dd dir="ltr"><?= e($pet['microchip_code'] ?? '—') ?></dd>
                <dt>ثبت</dt><dd><?= e(jdate($pet['created_at'])) ?></dd>
            </dl>
        </div>

        <div class="card">
            <div class="card__head"><h2 class="card__title">شناسنامه و بیمه</h2></div>
            <?php if ($passport === null && $insurance === null): ?>
                <p class="muted text-small mb-0">برای این حیوان شناسنامه یا بیمه ثبت نشده است.</p>
            <?php else: ?>
                <dl class="kv">
                    <?php if ($passport !== null): ?>
                        <dt>شناسنامه</dt>
                        <dd><?= e($passport['passport_number']) ?></dd>
                        <dt>اعتبار</dt>
                        <dd><?= e(jdate($passport['expires_at'])) ?></dd>
                    <?php endif; ?>
                    <?php if ($insurance !== null): ?>
                        <dt>بیمه</dt>
                        <dd><?= e($insurance['provider']) ?> — <?= e($insurance['policy_number']) ?></dd>
                        <dt>انقضا</dt>
                        <dd><?= e(jdate($insurance['expires_at'])) ?></dd>
                    <?php endif; ?>
                </dl>
            <?php endif; ?>
        </div>

        <?php if (!empty($pet['notes'])): ?>
            <div class="card">
                <div class="card__head"><h2 class="card__title">یادداشت</h2></div>
                <p class="text-small mb-0"><?= nl2br(e($pet['notes'])) ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>
