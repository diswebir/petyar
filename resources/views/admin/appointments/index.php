<?php page_title('نوبت‌ها'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">نوبت‌ها</h1>
        <p class="page-head__desc"><?= e(jdate_long($date)) ?> · <?= fa_num(count($appointments)) ?> نوبت</p>
    </div>
    <div class="page-actions">
        <a class="btn" href="<?= e(url('/admin/appointments/create')) ?>"><?= icon('plus') ?> نوبت جدید</a>
        <a class="btn btn--outline" href="<?= e(url('/admin/calendar')) ?>"><?= icon('calendar') ?> تقویم</a>
    </div>
</div>

<div class="card">
    <form class="search-form mb-2" method="get" action="<?= e(url('/admin/appointments')) ?>">
        <input class="input" type="text" name="date" value="<?= e(jdate($date, 'Y/m/d', false)) ?>" placeholder="1405/09/24" dir="ltr">
        <select class="select" name="doctor_id">
            <option value="">همه پزشکان</option>
            <?php foreach ($doctors as $doctor): ?>
                <option value="<?= (int) $doctor['id'] ?>" <?= (int) ($doctorId ?? 0) === (int) $doctor['id'] ? 'selected' : '' ?>>
                    <?= e($doctor['full_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select class="select" name="status">
            <option value="">همه وضعیت‌ها</option>
            <?php foreach ($statuses as $item): ?>
                <option value="<?= e($item) ?>" <?= $status === $item ? 'selected' : '' ?>><?= e(appointment_status_label($item)) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn--outline" type="submit"><?= icon('search', 'icon icon--sm') ?> نمایش</button>
        <a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/appointments')) ?>">امروز</a>
    </form>

    <?php if ($appointments === []): ?>
        <div class="empty"><?= icon('calendar') ?><div>برای این تاریخ نوبتی ثبت نشده است.</div></div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                <tr><th>ساعت</th><th>کد</th><th>مشتری / حیوان</th><th>پزشک</th><th>نوع مراجعه</th><th>وضعیت</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($appointments as $row): ?>
                    <tr>
                        <td class="nowrap"><?= fa_num(substr((string) $row['start_time'], 0, 5)) ?> — <?= fa_num(substr((string) $row['end_time'], 0, 5)) ?></td>
                        <td><span class="text-small" dir="ltr"><?= e($row['appointment_code']) ?></span></td>
                        <td>
                            <a href="<?= e(url('/admin/customers/' . $row['customer_id'])) ?>"><?= e($row['customer_name']) ?></a>
                            <span class="cell-sub"><?= e($row['pet_name']) ?> · <?= e($row['pet_type_name']) ?></span>
                        </td>
                        <td><?= e($row['doctor_name']) ?></td>
                        <td><span class="badge" style="background:<?= e($row['visit_type_color'] ?: '#ecfdf9') ?>;color:#0b3b34"><?= e($row['visit_type_name']) ?></span></td>
                        <td><span class="badge <?= e(appointment_status_class((string) $row['status'])) ?>"><?= e(appointment_status_label((string) $row['status'])) ?></span></td>
                        <td><a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/appointments/' . $row['id'])) ?>">جزئیات</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
