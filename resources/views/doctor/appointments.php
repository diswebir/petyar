<?php page_title('نوبت‌های من'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">نوبت‌های من</h1>
        <p class="page-head__desc"><?= e(jdate_long($date)) ?> · <?= fa_num(count($appointments)) ?> نوبت</p>
    </div>
    <div class="page-actions">
        <a class="btn btn--outline btn--sm" href="<?= e(url('/doctor/appointments')) ?>">امروز</a>
    </div>
</div>

<div class="card">
    <form class="search-form mb-2" method="get" action="<?= e(url('/doctor/appointments')) ?>">
        <input class="input" type="text" name="date" value="<?= e(jdate($date, 'Y/m/d', false)) ?>" placeholder="1405/09/24" dir="ltr">
        <select class="select" name="status">
            <option value="">همه وضعیت‌ها</option>
            <?php foreach (['pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'no_show'] as $item): ?>
                <option value="<?= e($item) ?>" <?= $status === $item ? 'selected' : '' ?>><?= e(appointment_status_label($item)) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn--outline" type="submit">نمایش</button>
    </form>

    <?php if ($appointments === []): ?>
        <div class="empty"><?= icon('calendar') ?><div>نوبتی برای این تاریخ وجود ندارد.</div></div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>ساعت</th><th>حیوان</th><th>مشتری</th><th>نوع مراجعه</th><th>وضعیت</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($appointments as $row): ?>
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
