<?php page_title('تقویم کلینیک'); ?>
<?php
$queryFor = static function (array $params): string {
    return url('/admin/calendar') . '?' . http_build_query($params);
};
?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">تقویم <?= e($monthName) ?> <?= fa_num($year) ?></h1>
        <p class="page-head__desc">نمای ماهانه نوبت‌ها به تقویم شمسی.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn--ghost btn--sm" href="<?= e($queryFor(['year' => $prev['year'], 'month' => $prev['month']])) ?>"><?= icon('chevron-right', 'icon icon--sm') ?> ماه قبل</a>
        <a class="btn btn--ghost btn--sm" href="<?= e($queryFor(['year' => $next['year'], 'month' => $next['month']])) ?>">ماه بعد <?= icon('chevron-left', 'icon icon--sm') ?></a>
        <a class="btn btn--outline btn--sm" href="<?= e(url('/admin/calendar')) ?>">امروز</a>
    </div>
</div>

<div class="grid grid--sidebar">
    <div class="card">
        <div class="calendar">
            <div class="calendar__head">
                <?php foreach ($weekHeader as $day): ?>
                    <span><?= e($day) ?></span>
                <?php endforeach; ?>
            </div>
            <div class="calendar__grid">
                <?php foreach ($cells as $index => $cell): ?>
                    <?php if ($cell === null): ?>
                        <div class="calendar__day is-empty"></div>
                    <?php else: ?>
                        <?php
                        $isToday = $cell['iso'] === $today;
                        $isSelected = $cell['iso'] === $selected;
                        $isFriday = ((int) date('w', strtotime($cell['iso']))) === 5;
                        $count = $counts[$cell['iso']] ?? 0;
                        ?>
                        <div class="calendar__day <?= $isToday ? 'is-today' : '' ?> <?= $isSelected ? 'is-selected' : '' ?> <?= $isFriday ? 'is-friday' : '' ?>">
                            <a href="<?= e(url('/admin/calendar') . '?' . http_build_query(['year' => $year, 'month' => $month, 'date' => $cell['iso']])) ?>">
                                <span class="calendar__num"><?= fa_num($cell['day']) ?></span>
                                <?php if ($count > 0): ?>
                                    <span class="calendar__count"><?= fa_num($count) ?></span>
                                <?php endif; ?>
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card__head">
            <div>
                <h2 class="card__title"><?= e(jdate_long($selected)) ?></h2>
                <p class="card__hint"><?= fa_num(count($appointments)) ?> نوبت</p>
            </div>
            <a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/appointments?date=' . $selected)) ?>">مدیریت</a>
        </div>
        <?php if ($appointments === []): ?>
            <div class="empty"><?= icon('calendar') ?><div>نوبتی ثبت نشده است.</div></div>
        <?php else: ?>
            <ul class="list">
                <?php foreach ($appointments as $row): ?>
                    <li>
                        <div>
                            <a href="<?= e(url('/admin/appointments/' . $row['id'])) ?>"><?= e($row['customer_name']) ?> — <?= e($row['pet_name']) ?></a>
                            <span class="cell-sub"><?= fa_num(substr((string) $row['start_time'], 0, 5)) ?> · <?= e($row['doctor_name']) ?></span>
                        </div>
                        <span class="badge <?= e(appointment_status_class((string) $row['status'])) ?>"><?= e(appointment_status_label((string) $row['status'])) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>
