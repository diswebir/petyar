<?php page_title('پرونده پزشک'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title"><?= e($doctor['full_name']) ?></h1>
        <p class="page-head__desc"><?= e($doctor['specialty'] ?? 'دامپزشک') ?> · <span dir="ltr"><?= fa_num($doctor['user_mobile']) ?></span></p>
    </div>
    <div class="page-actions">
        <a class="btn btn--outline" href="<?= e(url('/admin/doctors/' . $doctor['id'] . '/edit')) ?>"><?= icon('edit') ?> ویرایش</a>
        <a class="btn" href="<?= e(url('/admin/doctors/' . $doctor['id'] . '/schedule')) ?>"><?= icon('calendar') ?> برنامه کاری</a>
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
    <div class="stat stat--info">
        <div class="stat__icon"><?= icon('users') ?></div>
        <div><div class="stat__value"><?= fa_num($stats['assigned_customers'] ?? 0) ?></div><div class="stat__label">مشتریان اختصاصی</div></div>
    </div>
    <div class="stat stat--success">
        <div class="stat__icon"><?= icon('clipboard') ?></div>
        <div><div class="stat__value"><?= fa_num($stats['month_visits'] ?? 0) ?></div><div class="stat__label">ویزیت این ماه</div></div>
    </div>
</div>

<div class="grid grid--sidebar">
    <div>
        <div class="card">
            <div class="card__head"><h2 class="card__title">شیفت‌های هفتگی</h2></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>روز</th><th>ساعت</th><th>وضعیت</th></tr></thead>
                    <tbody>
                    <?php foreach ($schedule as $day): ?>
                        <tr>
                            <td><?= e(weekday_fa((int) $day['weekday'])) ?></td>
                            <td dir="ltr"><?= fa_num(substr((string) $day['start_time'], 0, 5)) ?> — <?= fa_num(substr((string) $day['end_time'], 0, 5)) ?></td>
                            <td>
                                <span class="badge <?= (int) $day['is_active'] === 1 ? 'badge--success' : 'badge--muted' ?>">
                                    <?= (int) $day['is_active'] === 1 ? 'فعال' : 'تعطیل' ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card__head"><h2 class="card__title">آخرین ویزیت‌ها</h2></div>
            <?php if ($visits === []): ?>
                <div class="empty"><?= icon('clipboard') ?><div>ویزیتی ثبت نشده است.</div></div>
            <?php else: ?>
                <ul class="list">
                    <?php foreach ($visits as $visit): ?>
                        <li>
                            <div>
                                <strong><?= e($visit['pet_name']) ?></strong>
                                <span class="cell-sub"><?= e($visit['diagnosis']) ?></span>
                            </div>
                            <span class="text-small muted nowrap"><?= e(jdate($visit['visit_date'])) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

    <div>
        <div class="card">
            <div class="card__head"><h2 class="card__title">مشتریان اختصاصی</h2></div>
            <?php if ($customers === []): ?>
                <p class="muted text-small mb-0">مشتری‌ای اختصاص داده نشده است.</p>
            <?php else: ?>
                <ul class="list">
                    <?php foreach ($customers as $customer): ?>
                        <li>
                            <a href="<?= e(url('/admin/customers/' . $customer['id'])) ?>"><?= e($customer['full_name']) ?></a>
                            <span class="text-small muted"><?= fa_num($customer['pets_count']) ?> حیوان</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card__head"><h2 class="card__title">مرخصی‌های آینده</h2></div>
            <?php if ($leaves === []): ?>
                <p class="muted text-small mb-0">مرخصی ثبت نشده است.</p>
            <?php else: ?>
                <ul class="list">
                    <?php foreach ($leaves as $leave): ?>
                        <li>
                            <span><?= e(jdate($leave['date'])) ?></span>
                            <span class="text-small muted"><?= e($leave['reason'] ?? '—') ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>
