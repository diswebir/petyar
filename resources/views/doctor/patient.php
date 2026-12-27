<?php page_title('پرونده بیمار'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title"><?= e($customer['full_name']) ?></h1>
        <p class="page-head__desc"><span dir="ltr"><?= fa_num($customer['mobile']) ?></span></p>
    </div>
    <div class="page-actions"><a class="btn btn--ghost" href="<?= e(url('/doctor/patients')) ?>">بازگشت</a></div>
</div>

<div class="grid grid--sidebar">
    <div class="card">
        <div class="card__head"><h2 class="card__title">حیوانات</h2></div>
        <?php if ($pets === []): ?>
            <div class="empty"><?= icon('paw') ?><div>حیوانی ثبت نشده است.</div></div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>نام</th><th>نوع</th><th>جنسیت</th><th>وضعیت</th></tr></thead>
                    <tbody>
                    <?php foreach ($pets as $pet): ?>
                        <tr>
                            <td><?= e($pet['name']) ?></td>
                            <td><?= e($pet['pet_type_name']) ?><?= $pet['breed_name'] ? ' · ' . e($pet['breed_name']) : '' ?></td>
                            <td><?= e(pet_gender_label($pet['gender'])) ?></td>
                            <td><span class="badge <?= $pet['visit_status'] === 'visited' ? 'badge--success' : 'badge--warning' ?>"><?= e(pet_visit_status_label((string) $pet['visit_status'])) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card__head"><h2 class="card__title">نوبت‌های با من</h2></div>
        <?php if ($appointments === []): ?>
            <p class="muted text-small mb-0">نوبتی ثبت نشده است.</p>
        <?php else: ?>
            <ul class="list">
                <?php foreach ($appointments as $row): ?>
                    <li>
                        <div>
                            <a href="<?= e(url('/doctor/appointments/' . $row['id'])) ?>"><?= e($row['pet_name']) ?></a>
                            <span class="cell-sub"><?= e(jdate($row['appointment_date'])) ?> · <?= fa_num(substr((string) $row['start_time'], 0, 5)) ?></span>
                        </div>
                        <span class="badge <?= e(appointment_status_class((string) $row['status'])) ?>"><?= e(appointment_status_label((string) $row['status'])) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>
