<?php page_title('نوبت‌های من'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">نوبت‌های من</h1>
        <p class="page-head__desc"><?= fa_num(count($appointments)) ?> نوبت ثبت شده است.</p>
    </div>
    <div class="page-actions">
        <a class="btn" href="<?= e(url('/customer/book')) ?>"><?= icon('plus') ?> رزرو نوبت جدید</a>
    </div>
</div>

<?php if ($appointments === []): ?>
    <div class="card">
        <div class="empty">
            <?= icon('calendar') ?>
            <div>هنوز نوبتی ثبت نکرده‌اید.</div>
            <a class="btn btn--outline btn--sm" href="<?= e(url('/customer/book')) ?>">رزرو اولین نوبت</a>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="table-wrap">
            <table>
                <thead><tr><th>کد</th><th>تاریخ</th><th>ساعت</th><th>حیوان</th><th>پزشک</th><th>وضعیت</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($appointments as $row): ?>
                    <tr>
                        <td class="text-small" dir="ltr"><?= e($row['appointment_code']) ?></td>
                        <td class="nowrap"><?= e(jdate($row['appointment_date'])) ?></td>
                        <td><?= fa_num(substr((string) $row['start_time'], 0, 5)) ?></td>
                        <td><?= e($row['pet_name']) ?></td>
                        <td><?= e($row['doctor_name']) ?></td>
                        <td><span class="badge <?= e(appointment_status_class((string) $row['status'])) ?>"><?= e(appointment_status_label((string) $row['status'])) ?></span></td>
                        <td><a class="btn btn--ghost btn--sm" href="<?= e(url('/customer/appointments/' . $row['id'])) ?>">جزئیات</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
