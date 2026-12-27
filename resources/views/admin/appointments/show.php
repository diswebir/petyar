<?php page_title('جزئیات نوبت'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">نوبت <?= e($appointment['appointment_code']) ?></h1>
        <p class="page-head__desc"><?= e(jdate_long($appointment['appointment_date'])) ?> · ساعت <?= fa_num(substr((string) $appointment['start_time'], 0, 5)) ?></p>
    </div>
    <div class="page-actions">
        <span class="badge <?= e(appointment_status_class((string) $appointment['status'])) ?>"><?= e(appointment_status_label((string) $appointment['status'])) ?></span>
        <a class="btn btn--ghost" href="<?= e(url('/admin/appointments')) ?>">بازگشت</a>
    </div>
</div>

<div class="grid grid--sidebar">
    <div>
        <div class="card">
            <div class="card__head"><h2 class="card__title">مشخصات نوبت</h2></div>
            <dl class="kv">
                <dt>مشتری</dt>
                <dd><a href="<?= e(url('/admin/customers/' . $appointment['customer_id'])) ?>"><?= e($appointment['customer_name']) ?></a> — <span dir="ltr"><?= fa_num($appointment['customer_mobile']) ?></span></dd>
                <dt>حیوان</dt>
                <dd><a href="<?= e(url('/admin/pets/' . $appointment['pet_id'])) ?>"><?= e($appointment['pet_name']) ?></a> (<?= e($appointment['pet_type_name']) ?>)</dd>
                <dt>پزشک</dt>
                <dd><?= e($appointment['doctor_name']) ?></dd>
                <dt>نوع مراجعه</dt>
                <dd><?= e($appointment['visit_type_name']) ?></dd>
                <dt>بازه</dt>
                <dd><?= fa_num(substr((string) $appointment['start_time'], 0, 5)) ?> — <?= fa_num(substr((string) $appointment['end_time'], 0, 5)) ?> (با احتساب <?= fa_num($appointment['buffer_minutes']) ?> دقیقه استراحت)</dd>
                <dt>منبع ثبت</dt>
                <dd><?= e($appointment['source'] === 'customer_panel' ? 'پنل مشتری' : ($appointment['source'] === 'doctor_panel' ? 'پنل پزشک' : 'پنل مدیریت')) ?></dd>
            </dl>
            <?php if (!empty($appointment['customer_notes'])): ?>
                <div class="divider"></div>
                <strong class="text-small">توضیحات مشتری:</strong>
                <p class="text-small mb-0"><?= nl2br(e($appointment['customer_notes'])) ?></p>
            <?php endif; ?>
            <?php if (!empty($appointment['cancellation_reason'])): ?>
                <div class="divider"></div>
                <div class="alert alert--warning"><?= icon('alert') ?><div>دلیل لغو/رد: <?= e($appointment['cancellation_reason']) ?></div></div>
            <?php endif; ?>
            <?php if (!empty($appointment['internal_notes'])): ?>
                <div class="divider"></div>
                <strong class="text-small">یادداشت داخلی:</strong>
                <p class="text-small mb-0"><?= nl2br(e($appointment['internal_notes'])) ?></p>
            <?php endif; ?>
        </div>

        <?php if ($visit !== null): ?>
            <div class="card">
                <div class="card__head">
                    <h2 class="card__title">پرونده ویزیت</h2>
                    <a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/appointments/' . $appointment['id'])) ?>#">ثبت شده</a>
                </div>
                <dl class="kv">
                    <dt>تشخیص</dt><dd><?= e($visit['diagnosis']) ?></dd>
                    <dt>درمان</dt><dd><?= e($visit['treatment'] ?? '—') ?></dd>
                    <dt>نسخه</dt><dd><?= e($visit['prescription'] ?? '—') ?></dd>
                    <dt>نتیجه</dt><dd><?= e($visit['outcome'] === 'treated' ? 'درمان شد' : ($visit['outcome'] === 'follow_up' ? 'نیاز به پیگیری' : 'ارجاع')) ?></dd>
                </dl>
            </div>
        <?php elseif (in_array($appointment['status'], ['confirmed', 'in_progress'], true)): ?>
            <div class="card">
                <div class="card__head"><h2 class="card__title">ثبت ویزیت</h2></div>
                <?php $action = '/admin/appointments/' . $appointment['id'] . '/visit'; include app()->path('resources/views/shared/visit_form.php'); ?>
            </div>
        <?php endif; ?>
    </div>

    <div>
        <div class="card">
            <div class="card__head"><h2 class="card__title">تغییر وضعیت</h2></div>
            <?php
            $base = '/admin/appointments/' . $appointment['id'];
            $canManage = can('appointments.approve');
            include app()->path('resources/views/shared/appointment_actions.php');
            ?>
            <?php if ($visit !== null && in_array($appointment['status'], ['confirmed', 'in_progress'], true)): ?>
                <div class="divider"></div>
                <form method="post" action="<?= e(url('/admin/appointments/' . $appointment['id'] . '/status')) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="status" value="completed">
                    <button class="btn btn--block" type="submit"><?= icon('check-circle') ?> تکمیل نوبت</button>
                </form>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card__head"><h2 class="card__title">تاریخچه وضعیت</h2></div>
            <ul class="timeline">
                <?php foreach ($history as $event): ?>
                    <li>
                        <time><?= e(jdatetime($event['created_at'])) ?></time>
                        <strong><?= e(appointment_status_label((string) $event['to_status'])) ?></strong>
                        <?php if (!empty($event['reason'])): ?>
                            <span class="cell-sub"><?= e($event['reason']) ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
