<?php page_title('داشبورد مدیریت'); $stats = $stats ?? []; ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">داشبورد کلینیک</h1>
        <p class="page-head__desc"><?= e(jdate_long($today ?? local_today())) ?></p>
    </div>
    <div class="page-actions">
        <a class="btn" href="<?= e(url('/admin/appointments/create')) ?>"><?= icon('plus') ?> ثبت نوبت جدید</a>
        <a class="btn btn--outline" href="<?= e(url('/admin/customers/create')) ?>"><?= icon('user-plus') ?> مشتری جدید</a>
    </div>
</div>

<div class="stat-grid">
    <div class="stat">
        <div class="stat__icon"><?= icon('clock') ?></div>
        <div>
            <div class="stat__value"><?= fa_num($stats['today_total'] ?? 0) ?></div>
            <div class="stat__label">نوبت‌های امروز</div>
        </div>
    </div>
    <div class="stat stat--warning">
        <div class="stat__icon"><?= icon('alert') ?></div>
        <div>
            <div class="stat__value"><?= fa_num($stats['pending'] ?? 0) ?></div>
            <div class="stat__label">در انتظار تأیید</div>
        </div>
    </div>
    <div class="stat stat--info">
        <div class="stat__icon"><?= icon('users') ?></div>
        <div>
            <div class="stat__value"><?= fa_num($stats['customers'] ?? 0) ?></div>
            <div class="stat__label">مشتریان</div>
        </div>
    </div>
    <div class="stat stat--success">
        <div class="stat__icon"><?= icon('check-circle') ?></div>
        <div>
            <div class="stat__value"><?= fa_num($stats['completed_today'] ?? 0) ?></div>
            <div class="stat__label">ویزیت‌های انجام‌شده امروز</div>
        </div>
    </div>
</div>

<div class="grid grid--sidebar">
    <div>
        <div class="card">
            <div class="card__head">
                <div>
                    <h2 class="card__title">نوبت‌های امروز</h2>
                    <p class="card__hint"><?= fa_num(count($stats['today_appointments'] ?? [])) ?> نوبت ثبت شده است.</p>
                </div>
                <a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/appointments')) ?>">همه نوبت‌ها <?= icon('arrow-left', 'icon icon--sm') ?></a>
            </div>
            <?php $todayAppointments = $stats['today_appointments'] ?? []; ?>
            <?php if ($todayAppointments === []): ?>
                <div class="empty"><?= icon('calendar') ?><div>امروز نوبتی ثبت نشده است.</div></div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th>ساعت</th>
                            <th>مشتری / حیوان</th>
                            <th>پزشک</th>
                            <th>وضعیت</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($todayAppointments as $row): ?>
                            <tr>
                                <td class="nowrap"><?= fa_num(substr((string) $row['start_time'], 0, 5)) ?></td>
                                <td>
                                    <span class="cell-main"><?= e($row['customer_name']) ?></span>
                                    <span class="cell-sub"><?= e($row['pet_name']) ?> · <?= e($row['pet_type_name']) ?></span>
                                </td>
                                <td><?= e($row['doctor_name']) ?></td>
                                <td><span class="badge <?= e(appointment_status_class((string) $row['status'])) ?>"><?= e(appointment_status_label((string) $row['status'])) ?></span></td>
                                <td><a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/appointments/' . $row['id'])) ?>">جزئیات</a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card__head">
                <h2 class="card__title">نمودار نوبت‌های هفت روز گذشته</h2>
            </div>
            <?php
            $week = $stats['week'] ?? [];
            $max = max(1, ...array_map(static fn (array $row): int => (int) $row['total'], $week ?: [['total' => 1]]));
            ?>
            <div class="chart-bars">
                <?php foreach ($week as $day): ?>
                    <div class="chart-bars__col" title="<?= fa_num($day['total']) ?> نوبت">
                        <div class="chart-bars__bar" style="height: <?= max(4, (int) round(($day['total'] / $max) * 100)) ?>%"></div>
                        <div class="chart-bars__label"><?= fa_num($day['label']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div>
        <div class="card">
            <div class="card__head"><h2 class="card__title">نوبت‌های پیش‌رو</h2></div>
            <?php $upcoming = $stats['upcoming'] ?? []; ?>
            <?php if ($upcoming === []): ?>
                <div class="empty"><?= icon('clock') ?><div>نوبت آینده‌ای ثبت نشده است.</div></div>
            <?php else: ?>
                <ul class="list">
                    <?php foreach ($upcoming as $item): ?>
                        <li>
                            <div>
                                <a href="<?= e(url('/admin/appointments/' . $item['id'])) ?>"><?= e($item['customer_name']) ?> — <?= e($item['pet_name']) ?></a>
                                <span class="cell-sub"><?= e($item['doctor_name']) ?></span>
                            </div>
                            <div class="text-small nowrap">
                                <?= e(jdate($item['appointment_date'], 'm/d')) ?>
                                · <?= fa_num(substr((string) $item['start_time'], 0, 5)) ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card__head"><h2 class="card__title">وضعیت کلینیک</h2></div>
            <dl class="kv">
                <dt>حیوانات</dt>
                <dd><?= fa_num($stats['pets'] ?? 0) ?> مورد</dd>
                <dt>ویزیت‌نشده</dt>
                <dd><?= fa_num($stats['unvisited_pets'] ?? 0) ?> مورد</dd>
                <dt>پزشکان فعال</dt>
                <dd><?= fa_num($stats['doctors'] ?? 0) ?> نفر</dd>
                <dt>ویزیت این ماه</dt>
                <dd><?= fa_num($stats['month_visits'] ?? 0) ?> مورد</dd>
            </dl>
            <div class="divider"></div>
            <div class="row">
                <a class="btn btn--outline btn--sm" href="<?= e(url('/admin/pets')) ?>"><?= icon('paw', 'icon icon--sm') ?> حیوانات</a>
                <a class="btn btn--outline btn--sm" href="<?= e(url('/admin/doctors')) ?>"><?= icon('stethoscope', 'icon icon--sm') ?> پزشکان</a>
            </div>
        </div>
    </div>
</div>
