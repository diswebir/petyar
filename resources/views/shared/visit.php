<?php page_title('پرونده ویزیت'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">پرونده ویزیت <?= e($visit['pet_name']) ?></h1>
        <p class="page-head__desc">
            <?= e(jdate_long($visit['visit_date'])) ?> · <?= e($visit['doctor_name']) ?>
            · نوبت <?= e($visit['appointment_code']) ?>
        </p>
    </div>
    <div class="page-actions">
        <button class="btn btn--outline btn--sm" type="button" onclick="window.print()"><?= icon('print', 'icon icon--sm') ?> چاپ</button>
    </div>
</div>

<div class="grid grid--sidebar">
    <div>
        <div class="card">
            <div class="card__head"><h2 class="card__title">شرح ویزیت</h2></div>
            <dl class="kv">
                <dt>مشتری</dt><dd><?= e($visit['customer_name']) ?></dd>
                <dt>حیوان</dt><dd><?= e($visit['pet_name']) ?> (<?= e($visit['pet_type_name']) ?>)</dd>
                <dt>پزشک</dt><dd><?= e($visit['doctor_name']) ?></dd>
                <dt>تاریخ</dt><dd><?= e(jdate_long($visit['visit_date'])) ?></dd>
                <?php if (!empty($visit['chief_complaint'])): ?>
                    <dt>شکایت اصلی</dt><dd><?= nl2br(e($visit['chief_complaint'])) ?></dd>
                <?php endif; ?>
                <?php if (!empty($visit['examination'])): ?>
                    <dt>معاینه</dt><dd><?= nl2br(e($visit['examination'])) ?></dd>
                <?php endif; ?>
                <dt>تشخیص</dt><dd><?= nl2br(e($visit['diagnosis'])) ?></dd>
                <dt>درمان</dt><dd><?= $visit['treatment'] !== null ? nl2br(e($visit['treatment'])) : '—' ?></dd>
                <dt>نسخه</dt><dd><?= $visit['prescription'] !== null ? nl2br(e($visit['prescription'])) : '—' ?></dd>
                <dt>نتیجه</dt>
                <dd><?= e($visit['outcome'] === 'treated' ? 'درمان شد' : ($visit['outcome'] === 'follow_up' ? 'نیاز به پیگیری' : 'ارجاع')) ?></dd>
            </dl>
        </div>

        <?php if ($entries !== []): ?>
            <div class="card">
                <div class="card__head"><h2 class="card__title">یادداشت‌های پرونده</h2></div>
                <ul class="timeline">
                    <?php foreach ($entries as $entry): ?>
                        <li>
                            <time><?= e(jdatetime($entry['created_at'])) ?> · <?= e($entry['entry_type']) ?></time>
                            <strong><?= e($entry['title']) ?></strong>
                            <?php if (!empty($entry['body'])): ?>
                                <div class="text-small muted"><?= nl2br(e($entry['body'])) ?></div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card__head"><h2 class="card__title">اطلاعات ثبت</h2></div>
        <dl class="kv">
            <dt>تاریخ ثبت</dt><dd><?= e(jdatetime($visit['created_at'])) ?></dd>
            <dt>کد نوبت</dt><dd dir="ltr"><?= e($visit['appointment_code']) ?></dd>
        </dl>
    </div>
</div>
