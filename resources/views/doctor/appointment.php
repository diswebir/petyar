<?php page_title('ویزیت'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title"><?= e($appointment['pet_name']) ?> — <?= e($appointment['customer_name']) ?></h1>
        <p class="page-head__desc">
            نوبت <?= e($appointment['appointment_code']) ?> · <?= e(jdate_long($appointment['appointment_date'])) ?>
            · <?= fa_num(substr((string) $appointment['start_time'], 0, 5)) ?>
        </p>
    </div>
    <div class="page-actions">
        <span class="badge <?= e(appointment_status_class((string) $appointment['status'])) ?>"><?= e(appointment_status_label((string) $appointment['status'])) ?></span>
        <a class="btn btn--ghost" href="<?= e(url('/doctor/appointments')) ?>">بازگشت</a>
    </div>
</div>

<div class="grid grid--sidebar">
    <div>
        <div class="card">
            <div class="card__head"><h2 class="card__title">ثبت ویزیت و پرونده</h2></div>
            <?php if ($visit !== null): ?>
                <div class="alert alert--success"><?= icon('check-circle') ?><div>پرونده این نوبت ثبت شده است.</div></div>
                <dl class="kv">
                    <dt>تشخیص</dt><dd><?= e($visit['diagnosis']) ?></dd>
                    <dt>درمان</dt><dd><?= e($visit['treatment'] ?? '—') ?></dd>
                    <dt>نسخه</dt><dd><?= e($visit['prescription'] ?? '—') ?></dd>
                    <dt>وزن</dt><dd><?= $visit['weight'] !== null ? fa_num($visit['weight']) . ' کیلوگرم' : '—' ?></dd>
                </dl>
                <?php if (in_array($appointment['status'], ['confirmed', 'in_progress'], true)): ?>
                    <div class="form-actions">
                        <form method="post" action="<?= e(url('/doctor/appointments/' . $appointment['id'] . '/status')) ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="status" value="completed">
                            <button class="btn" type="submit"><?= icon('check-circle') ?> تکمیل نوبت</button>
                        </form>
                    </div>
                <?php endif; ?>
            <?php elseif (in_array($appointment['status'], ['confirmed', 'in_progress'], true)): ?>
                <?php $action = '/doctor/appointments/' . $appointment['id'] . '/visit'; include app()->path('resources/views/shared/visit_form.php'); ?>
            <?php else: ?>
                <p class="muted text-small mb-0">ثبت ویزیت پس از تأیید نوبت امکان‌پذیر است.</p>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card__head"><h2 class="card__title">سوابق ویزیت این حیوان</h2></div>
            <?php if ($petVisits === []): ?>
                <p class="muted text-small mb-0">سابقه‌ای ثبت نشده است.</p>
            <?php else: ?>
                <ul class="timeline">
                    <?php foreach ($petVisits as $item): ?>
                        <li>
                            <time><?= e(jdate_long($item['visit_date'])) ?> · <?= e($item['doctor_name']) ?></time>
                            <strong>تشخیص:</strong> <?= e($item['diagnosis']) ?>
                            <?php if (!empty($item['treatment'])): ?>
                                <div class="text-small muted">درمان: <?= e($item['treatment']) ?></div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <?php
        $canUpload = can('medical_records.create');
        $uploadAction = '/doctor/pets/' . $appointment['pet_id'] . '/documents';
        $downloadBase = '/doctor/documents';
        $deleteBase = '/doctor/documents/{id}/delete';
        $returnTo = '/doctor/appointments/' . $appointment['id'];
        include app()->path('resources/views/shared/documents.php');
        ?>
    </div>

    <div>
        <div class="card">
            <div class="card__head"><h2 class="card__title">مشخصات بیمار</h2></div>
            <dl class="kv">
                <dt>حیوان</dt><dd><?= e($appointment['pet_name']) ?> (<?= e($appointment['pet_type_name']) ?>)</dd>
                <dt>جنسیت</dt><dd><?= e(pet_gender_label($appointment['pet_gender'])) ?></dd>
                <dt>مشتری</dt><dd><?= e($appointment['customer_name']) ?></dd>
                <dt>موبایل</dt><dd dir="ltr"><?= fa_num($appointment['customer_mobile']) ?></dd>
                <dt>نوع مراجعه</dt><dd><?= e($appointment['visit_type_name']) ?></dd>
            </dl>
        </div>

        <div class="card">
            <div class="card__head"><h2 class="card__title">تغییر وضعیت</h2></div>
            <?php
            $base = '/doctor/appointments/' . $appointment['id'];
            $canManage = true;
            include app()->path('resources/views/shared/appointment_actions.php');
            ?>
        </div>

        <div class="card">
            <div class="card__head"><h2 class="card__title">تاریخچه</h2></div>
            <ul class="timeline">
                <?php foreach ($history as $event): ?>
                    <li>
                        <time><?= e(jdatetime($event['created_at'])) ?></time>
                        <?= e(appointment_status_label((string) $event['to_status'])) ?>
                        <?php if (!empty($event['reason'])): ?>
                            <span class="cell-sub"><?= e($event['reason']) ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
