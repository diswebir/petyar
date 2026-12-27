<?php page_title('داشبورد پزشک'); $stats = $stats ?? []; ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">سلام <?= e($doctor['full_name']) ?></h1>
        <p class="page-head__desc"><?= e(jdate_long($today ?? local_today())) ?> · برنامه امروز شما</p>
    </div>
    <div class="page-actions">
        <a class="btn btn--outline" href="<?= e(url('/doctor/appointments')) ?>"><?= icon('clock') ?> نوبت‌های امروز</a>
        <a class="btn" href="<?= e(url('/doctor/schedule')) ?>"><?= icon('calendar') ?> برنامه کاری</a>
    </div>
</div>

<div class="stat-grid">
    <div class="stat">
        <div class="stat__icon"><?= icon('calendar') ?></div>
        <div><div class="stat__value"><?= fa_num($stats['today_count'] ?? 0) ?></div><div class="stat__label">نوبت امروز</div></div>
    </div>
    <div class="stat stat--warning">
        <div class="stat__icon"><?= icon('clock') ?></div>
        <div><div class="stat__value"><?= fa_num($stats['pending_count'] ?? 0) ?></div><div class="stat__label">در انتظار تأیید</div></div>
    </div>
    <div class="stat stat--success">
        <div class="stat__icon"><?= icon('check-circle') ?></div>
        <div><div class="stat__value"><?= fa_num($stats['completed_today'] ?? 0) ?></div><div class="stat__label">ویزیت‌های انجام‌شده امروز</div></div>
    </div>
    <div class="stat stat--info">
        <div class="stat__icon"><?= icon('clipboard') ?></div>
        <div><div class="stat__value"><?= fa_num($stats['month_visits'] ?? 0) ?></div><div class="stat__label">ویزیت این ماه</div></div>
    </div>
</div>

<div class="grid grid--sidebar">
    <div class="card">
        <div class="card__head">
            <h2 class="card__title">نوبت‌های امروز</h2>
            <span class="badge badge--accent"><?= fa_num(count($stats['today_appointments'] ?? [])) ?> نوبت</span>
        </div>
        <?php $todayAppointments = $stats['today_appointments'] ?? []; ?>
        <?php if ($todayAppointments === []): ?>
            <div class="empty"><?= icon('calendar') ?><div>امروز نوبتی برای شما ثبت نشده است.</div></div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>ساعت</th><th>حیوان</th><th>مشتری</th><th>نوع</th><th>وضعیت</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($todayAppointments as $row): ?>
                        <tr>
                            <td class="nowrap"><?= fa_num(substr((string) $row['start_time'], 0, 5)) ?></td>
                            <td><?= e($row['pet_name']) ?><span class="cell-sub"><?= e($row['pet_type_name']) ?></span></td>
                            <td><?= e($row['customer_name']) ?><span class="cell-sub" dir="ltr"><?= fa_num($row['customer_mobile']) ?></span></td>
                            <td><?= e($row['visit_type_name']) ?></td>
                            <td><span class="badge <?= e(appointment_status_class((string) $row['status'])) ?>"><?= e(appointment_status_label((string) $row['status'])) ?></span></td>
                            <td><a class="btn btn--ghost btn--sm" href="<?= e(url('/doctor/appointments/' . $row['id'])) ?>">پرونده</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card__head"><h2 class="card__title">آخرین ویزیت‌ها</h2></div>
        <?php $recent = $stats['recent_visits'] ?? []; ?>
        <?php if ($recent === []): ?>
            <p class="muted text-small mb-0">ویزیتی ثبت نشده است.</p>
        <?php else: ?>
            <ul class="list">
                <?php foreach ($recent as $visit): ?>
                    <li>
                        <div>
                            <strong><?= e($visit['pet_name']) ?></strong>
                            <span class="cell-sub"><?= e($visit['customer_name']) ?> · <?= e($visit['diagnosis']) ?></span>
                        </div>
                        <form method="get" action="<?= e(url('/doctor/appointments/' . $visit['appointment_id'])) ?>">
                            <button class="btn btn--ghost btn--sm" type="submit">مشاهده</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <div class="divider"></div>
        <div class="row">
            <a class="btn btn--outline btn--sm" href="<?= e(url('/doctor/patients')) ?>"><?= icon('users', 'icon icon--sm') ?> بیماران من</a>
            <span class="text-small muted"><?= fa_num($stats['assigned_customers'] ?? 0) ?> مشتری اختصاصی</span>
        </div>
    </div>
</div>
