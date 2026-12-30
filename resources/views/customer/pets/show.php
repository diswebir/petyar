<?php page_title('پرونده ' . $pet['name']); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title"><?= e($pet['name']) ?></h1>
        <p class="page-head__desc"><?= e($pet['pet_type_name']) ?><?= $pet['breed_name'] ? ' · ' . e($pet['breed_name']) : '' ?></p>
    </div>
    <div class="page-actions">
        <a class="btn btn--outline" href="<?= e(url('/customer/pets/' . $pet['id'] . '/edit')) ?>"><?= icon('edit') ?> ویرایش</a>
        <a class="btn" href="<?= e(url('/customer/book?pet_id=' . $pet['id'])) ?>"><?= icon('plus') ?> رزرو نوبت</a>
    </div>
</div>

<div class="grid grid--sidebar">
    <div>
        <div class="card">
            <div class="card__head"><h2 class="card__title">سوابق ویزیت</h2></div>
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
                            <?php if (!empty($visit['prescription'])): ?>
                                <div class="text-small muted">نسخه: <?= e($visit['prescription']) ?></div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card__head"><h2 class="card__title">نوبت‌ها</h2></div>
            <?php if ($appointments === []): ?>
                <div class="empty"><?= icon('calendar') ?><div>نوبتی ثبت نشده است.</div></div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>تاریخ</th><th>ساعت</th><th>پزشک</th><th>وضعیت</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($appointments as $row): ?>
                            <tr>
                                <td><?= e(jdate($row['appointment_date'])) ?></td>
                                <td><?= fa_num(substr((string) $row['start_time'], 0, 5)) ?></td>
                                <td><?= e($row['doctor_name']) ?></td>
                                <td><span class="badge <?= e(appointment_status_class((string) $row['status'])) ?>"><?= e(appointment_status_label((string) $row['status'])) ?></span></td>
                                <td><a class="btn btn--ghost btn--sm" href="<?= e(url('/customer/appointments/' . $row['id'])) ?>">جزئیات</a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div>
        <?php
        $canUpload = false;
        $uploadAction = '';
        $downloadBase = '/customer/documents';
        $deleteBase = null;
        $returnTo = '/customer/pets/' . $pet['id'];
        include app()->path('resources/views/shared/documents.php');
        ?>

        <div class="card">
            <div class="card__head"><h2 class="card__title">مشخصات</h2></div>
            <dl class="kv">
                <dt>وضعیت ویزیت</dt>
                <dd><span class="badge <?= $pet['visit_status'] === 'visited' ? 'badge--success' : 'badge--warning' ?>"><?= e(pet_visit_status_label((string) $pet['visit_status'])) ?></span></dd>
                <dt>جنسیت</dt><dd><?= e(pet_gender_label($pet['gender'])) ?></dd>
                <dt>تاریخ تولد</dt><dd><?= $pet['birth_date'] ? e(jdate($pet['birth_date'])) : '—' ?></dd>
                <dt>وزن</dt><dd><?= $pet['weight'] !== null ? fa_num($pet['weight']) . ' کیلوگرم' : '—' ?></dd>
                <dt>رنگ</dt><dd><?= e($pet['color'] ?? '—') ?></dd>
                <dt>میکروچیپ</dt><dd dir="ltr"><?= e($pet['microchip_code'] ?? '—') ?></dd>
            </dl>
        </div>

        <?php if ($passport !== null || $insurance !== null): ?>
            <div class="card">
                <div class="card__head"><h2 class="card__title">شناسنامه و بیمه</h2></div>
                <dl class="kv">
                    <?php if ($passport !== null): ?>
                        <dt>شماره شناسنامه</dt><dd dir="ltr"><?= e($passport['passport_number']) ?></dd>
                        <dt>اعتبار</dt><dd><?= e(jdate($passport['expires_at'])) ?></dd>
                    <?php endif; ?>
                    <?php if ($insurance !== null): ?>
                        <dt>بیمه</dt><dd><?= e($insurance['provider']) ?></dd>
                        <dt>شماره بیمه</dt><dd dir="ltr"><?= e($insurance['policy_number']) ?></dd>
                        <dt>انقضا</dt><dd><?= e(jdate($insurance['expires_at'])) ?></dd>
                    <?php endif; ?>
                </dl>
            </div>
        <?php endif; ?>
    </div>
</div>
