<?php page_title('پزشکان'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">پزشکان</h1>
        <p class="page-head__desc">مدیریت پزشکان، برنامه کاری و مرخصی‌ها.</p>
    </div>
    <div class="page-actions">
        <a class="btn" href="<?= e(url('/admin/doctors/create')) ?>"><?= icon('user-plus') ?> پزشک جدید</a>
    </div>
</div>

<div class="card">
    <?php if ($doctors === []): ?>
        <div class="empty"><?= icon('stethoscope') ?><div>پزشکی ثبت نشده است.</div></div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>نام</th><th>تخصص</th><th>موبایل</th><th>وضعیت</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($doctors as $doctor): ?>
                    <tr>
                        <td>
                            <a href="<?= e(url('/admin/doctors/' . $doctor['id'])) ?>"><?= e($doctor['full_name']) ?></a>
                            <?php if (!empty($doctor['medical_code'])): ?>
                                <span class="cell-sub">کد نظام پزشکی: <?= e($doctor['medical_code']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?= e($doctor['specialty'] ?? '—') ?></td>
                        <td dir="ltr"><?= fa_num($doctor['user_mobile']) ?></td>
                        <td>
                            <span class="badge <?= (int) $doctor['is_active'] === 1 ? 'badge--success' : 'badge--muted' ?>">
                                <?= (int) $doctor['is_active'] === 1 ? 'فعال' : 'غیرفعال' ?>
                            </span>
                        </td>
                        <td class="actions">
                            <a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/doctors/' . $doctor['id'] . '/schedule')) ?>">برنامه کاری</a>
                            <a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/doctors/' . $doctor['id'] . '/edit')) ?>">ویرایش</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
