<?php
page_title('گزارش‌ها');
$statusOrder = ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'rejected', 'no_show', 'expired'];
$sourceLabels = [
    'customer_panel' => 'پنل مشتری',
    'doctor_panel' => 'پنل پزشک',
    'admin_panel' => 'پنل مدیریت',
    'recurring' => 'نوبت تکرارشونده',
];
$outcomeLabels = ['treated' => 'درمان شد', 'follow_up' => 'پیگیری', 'referred' => 'ارجاع'];
?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">گزارش‌های عملیاتی</h1>
        <p class="page-head__desc">
            بازه <?= e(jdate($report['from'])) ?> تا <?= e(jdate($report['to'])) ?>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn btn--outline" href="<?= e(url('/admin/reports/export') . '?' . http_build_query(['from' => jdate($report['from'], 'Y/m/d', false), 'to' => jdate($report['to'], 'Y/m/d', false)])) ?>">
            <?= icon('download') ?> خروجی CSV
        </a>
    </div>
</div>

<div class="card">
    <form class="search-form" method="get" action="<?= e(url('/admin/reports')) ?>">
        <div class="field">
            <label for="from">از تاریخ</label>
            <input class="input" id="from" name="from" value="<?= e(jdate($report['from'], 'Y/m/d', false)) ?>" dir="ltr">
        </div>
        <div class="field">
            <label for="to">تا تاریخ</label>
            <input class="input" id="to" name="to" value="<?= e(jdate($report['to'], 'Y/m/d', false)) ?>" dir="ltr">
        </div>
        <button class="btn btn--outline" type="submit"><?= icon('search', 'icon icon--sm') ?> اعمال بازه</button>
    </form>
</div>

<div class="stat-grid">
    <div class="stat">
        <div class="stat__icon"><?= icon('calendar') ?></div>
        <div><div class="stat__value"><?= fa_num($report['appointments_total']) ?></div><div class="stat__label">نوبت در بازه</div></div>
    </div>
    <div class="stat stat--success">
        <div class="stat__icon"><?= icon('check-circle') ?></div>
        <div><div class="stat__value"><?= fa_num($report['visits_total']) ?></div><div class="stat__label">ویزیت ثبت‌شده</div></div>
    </div>
    <div class="stat stat--info">
        <div class="stat__icon"><?= icon('activity') ?></div>
        <div><div class="stat__value"><?= fa_num($report['completion_rate']) ?>٪</div><div class="stat__label">نرخ تکمیل</div></div>
    </div>
    <div class="stat stat--warning">
        <div class="stat__icon"><?= icon('alert') ?></div>
        <div><div class="stat__value"><?= fa_num($report['no_show_rate']) ?>٪</div><div class="stat__label">عدم حضور / انقضا</div></div>
    </div>
</div>

<div class="grid grid--3">
    <div class="card">
        <div class="card__head"><h2 class="card__title">مشتریان و حیوانات جدید</h2></div>
        <dl class="kv">
            <dt>مشتری جدید</dt><dd><?= fa_num($report['new_customers']) ?></dd>
            <dt>حیوان جدید</dt><dd><?= fa_num($report['new_pets']) ?></dd>
            <dt>حیوان ویزیت‌نشده (کل)</dt><dd><?= fa_num($report['unvisited_pets']) ?></dd>
        </dl>
    </div>

    <div class="card">
        <div class="card__head"><h2 class="card__title">وضعیت نوبت‌ها</h2></div>
        <?php if ($report['appointments_total'] === 0): ?>
            <p class="muted text-small mb-0">در این بازه نوبتی ثبت نشده است.</p>
        <?php else: ?>
            <ul class="list">
                <?php foreach ($statusOrder as $status): ?>
                    <?php if (!isset($report['status_counts'][$status])) { continue; } ?>
                    <li>
                        <span class="badge <?= e(appointment_status_class($status)) ?>"><?= e(appointment_status_label($status)) ?></span>
                        <strong><?= fa_num($report['status_counts'][$status]) ?></strong>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card__head"><h2 class="card__title">منبع ثبت نوبت</h2></div>
        <?php if ($report['sources'] === []): ?>
            <p class="muted text-small mb-0">داده‌ای وجود ندارد.</p>
        <?php else: ?>
            <ul class="list">
                <?php foreach ($report['sources'] as $row): ?>
                    <li>
                        <span><?= e($sourceLabels[(string) $row['source']] ?? (string) $row['source']) ?></span>
                        <strong><?= fa_num($row['total']) ?></strong>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

<div class="grid grid--2">
    <div class="card">
        <div class="card__head"><h2 class="card__title">بار کاری پزشکان</h2></div>
        <?php if ($report['doctor_load'] === []): ?>
            <p class="muted text-small mb-0">داده‌ای وجود ندارد.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>پزشک</th><th>تعداد نوبت</th></tr></thead>
                    <tbody>
                    <?php foreach ($report['doctor_load'] as $row): ?>
                        <tr><td><?= e($row['full_name']) ?></td><td><?= fa_num($row['total']) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card__head"><h2 class="card__title">ترکیب نوع مراجعه</h2></div>
        <?php if ($report['visit_type_mix'] === []): ?>
            <p class="muted text-small mb-0">داده‌ای وجود ندارد.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>نوع مراجعه</th><th>تعداد</th></tr></thead>
                    <tbody>
                    <?php foreach ($report['visit_type_mix'] as $row): ?>
                        <tr><td><?= e($row['name_fa']) ?></td><td><?= fa_num($row['total']) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="grid grid--2">
    <div class="card">
        <div class="card__head"><h2 class="card__title">شلوغ‌ترین روزها</h2></div>
        <?php if ($report['busiest_days'] === []): ?>
            <p class="muted text-small mb-0">داده‌ای وجود ندارد.</p>
        <?php else: ?>
            <ul class="list">
                <?php foreach ($report['busiest_days'] as $row): ?>
                    <li>
                        <span><?= e(jdate($row['appointment_date'])) ?></span>
                        <strong><?= fa_num($row['total']) ?> نوبت</strong>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card__head"><h2 class="card__title">نتیجه ویزیت‌ها</h2></div>
        <?php if ($report['outcomes'] === []): ?>
            <p class="muted text-small mb-0">ویزیتی ثبت نشده است.</p>
        <?php else: ?>
            <ul class="list">
                <?php foreach ($report['outcomes'] as $row): ?>
                    <li>
                        <span><?= e($outcomeLabels[(string) $row['outcome']] ?? (string) $row['outcome']) ?></span>
                        <strong><?= fa_num($row['total']) ?></strong>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>
