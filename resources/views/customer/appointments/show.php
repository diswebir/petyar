<?php page_title('جزئیات نوبت'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">نوبت <?= e($appointment['appointment_code']) ?></h1>
        <p class="page-head__desc"><?= e(jdate_long($appointment['appointment_date'])) ?> · ساعت <?= fa_num(substr((string) $appointment['start_time'], 0, 5)) ?></p>
    </div>
    <div class="page-actions">
        <span class="badge <?= e(appointment_status_class((string) $appointment['status'])) ?>"><?= e(appointment_status_label((string) $appointment['status'])) ?></span>
        <a class="btn btn--ghost" href="<?= e(url('/customer/appointments')) ?>">بازگشت</a>
    </div>
</div>

<div class="grid grid--sidebar">
    <div>
        <div class="card">
            <div class="card__head"><h2 class="card__title">مشخصات نوبت</h2></div>
            <dl class="kv">
                <dt>حیوان</dt><dd><?= e($appointment['pet_name']) ?></dd>
                <dt>پزشک</dt><dd><?= e($appointment['doctor_name']) ?></dd>
                <dt>نوع مراجعه</dt><dd><?= e($appointment['visit_type_name']) ?></dd>
                <dt>تاریخ</dt><dd><?= e(jdate_long($appointment['appointment_date'])) ?></dd>
                <dt>ساعت</dt><dd><?= fa_num(substr((string) $appointment['start_time'], 0, 5)) ?> تا <?= fa_num(substr((string) $appointment['end_time'], 0, 5)) ?></dd>
            </dl>
            <?php if (!empty($appointment['customer_notes'])): ?>
                <div class="divider"></div>
                <strong class="text-small">توضیحات شما:</strong>
                <p class="text-small mb-0"><?= nl2br(e($appointment['customer_notes'])) ?></p>
            <?php endif; ?>
            <?php if (!empty($appointment['cancellation_reason'])): ?>
                <div class="divider"></div>
                <div class="alert alert--warning"><?= icon('alert') ?><div>دلیل لغو: <?= e($appointment['cancellation_reason']) ?></div></div>
            <?php endif; ?>
        </div>

        <?php if ($visit !== null): ?>
            <div class="card">
                <div class="card__head"><h2 class="card__title">خلاصه ویزیت</h2></div>
                <dl class="kv">
                    <dt>تشخیص</dt><dd><?= e($visit['diagnosis']) ?></dd>
                    <dt>درمان</dt><dd><?= e($visit['treatment'] ?? '—') ?></dd>
                    <dt>نسخه</dt><dd><?= e($visit['prescription'] ?? '—') ?></dd>
                </dl>
                <a class="btn btn--outline btn--sm" href="<?= e(url('/customer/visits/' . $visit['id'])) ?>">مشاهده پرونده کامل</a>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card__head"><h2 class="card__title">اقدامات</h2></div>
        <?php if (in_array($appointment['status'], ['pending', 'confirmed'], true)): ?>
            <form method="post" action="<?= e(url('/customer/appointments/' . $appointment['id'] . '/cancel')) ?>" class="stack" data-confirm="نوبت لغو شود؟">
                <?= csrf_field() ?>
                <div class="field">
                    <label for="reason">دلیل لغو</label>
                    <input class="input" id="reason" name="reason" placeholder="دلیل لغو (اختیاری)">
                </div>
                <button class="btn btn--ghost" type="submit">لغو نوبت</button>
            </form>
        <?php else: ?>
            <p class="muted text-small mb-0">این نوبت قابل لغو نیست.</p>
        <?php endif; ?>
        <div class="divider"></div>
        <p class="text-small muted mb-0">برای تغییر زمان نوبت، ابتدا نوبت فعلی را لغو و سپس نوبت جدید رزرو کنید.</p>
    </div>
</div>
