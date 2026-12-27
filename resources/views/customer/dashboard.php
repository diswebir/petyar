<?php
page_title('داشبورد من');
$stats = $stats ?? [];
$myPets = $stats['pets'] ?? [];
$upcoming = $stats['upcoming'] ?? [];
$next = $upcoming[0] ?? null;
$recentVisits = $stats['recent_visits'] ?? [];
?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">سلام <?= e($customer['full_name']) ?></h1>
        <p class="page-head__desc"><?= e(jdate_long($today ?? local_today())) ?> · خوش آمدید به پنل <?= e(setting('brand_name', 'پتیار')) ?></p>
    </div>
    <div class="page-actions">
        <a class="btn" href="<?= e(url('/customer/book')) ?>"><?= icon('plus') ?> رزرو نوبت</a>
    </div>
</div>

<div class="stat-grid">
    <div class="stat">
        <div class="stat__icon"><?= icon('paw') ?></div>
        <div><div class="stat__value"><?= fa_num(count($myPets)) ?></div><div class="stat__label">حیوانات من</div></div>
    </div>
    <div class="stat stat--warning">
        <div class="stat__icon"><?= icon('alert') ?></div>
        <div><div class="stat__value"><?= fa_num($stats['unvisited'] ?? 0) ?></div><div class="stat__label">نیازمند ویزیت</div></div>
    </div>
    <div class="stat stat--info">
        <div class="stat__icon"><?= icon('calendar') ?></div>
        <div><div class="stat__value"><?= fa_num(count($upcoming)) ?></div><div class="stat__label">نوبت پیش‌رو</div></div>
    </div>
    <div class="stat stat--success">
        <div class="stat__icon"><?= icon('clipboard') ?></div>
        <div><div class="stat__value"><?= fa_num($stats['past_visits_count'] ?? 0) ?></div><div class="stat__label">ویزیت انجام‌شده</div></div>
    </div>
</div>

<div class="grid grid--sidebar">
    <div class="card">
        <div class="card__head">
            <h2 class="card__title">نوبت بعدی</h2>
            <a class="btn btn--ghost btn--sm" href="<?= e(url('/customer/appointments')) ?>">همه نوبت‌ها</a>
        </div>
                <?php if ($next === null): ?>
            <div class="empty">
                <?= icon('calendar') ?>
                <div>نوبت فعالی ندارید.</div>
                <a class="btn btn--outline btn--sm" href="<?= e(url('/customer/book')) ?>">رزرو نوبت</a>
            </div>
        <?php else: ?>
            <div class="appointment-card">
                <div class="appointment-card__date">
                    <span><?= e(jdate($next['appointment_date'], 'd', false)) ?></span>
                    <small><?= e(jdate($next['appointment_date'], 'F', false)) ?></small>
                </div>
                <div class="appointment-card__body">
                    <strong><?= e($next['pet_name']) ?> — <?= e($next['visit_type_name']) ?></strong>
                    <span class="text-small muted">ساعت <?= fa_num(substr((string) $next['start_time'], 0, 5)) ?> · <?= e($next['doctor_name']) ?></span>
                    <span class="badge <?= e(appointment_status_class((string) $next['status'])) ?>"><?= e(appointment_status_label((string) $next['status'])) ?></span>
                </div>
                <a class="btn btn--ghost btn--sm" href="<?= e(url('/customer/appointments/' . $next['id'])) ?>">جزئیات</a>
            </div>
        <?php endif; ?>

        <div class="divider"></div>
        <h3 class="card__title">آخرین ویزیت‌ها</h3>
        <?php if ($recentVisits === []): ?>
            <p class="muted text-small mb-0">ویزیتی ثبت نشده است.</p>
        <?php else: ?>
            <ul class="list">
                <?php foreach ($recentVisits as $visit): ?>
                    <li>
                        <div>
                            <a href="<?= e(url('/customer/visits/' . $visit['id'])) ?>"><?= e($visit['pet_name']) ?></a>
                            <span class="cell-sub"><?= e($visit['diagnosis']) ?></span>
                        </div>
                        <span class="text-small muted nowrap"><?= e(jdate($visit['visit_date'])) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card__head">
            <h2 class="card__title">حیوانات من</h2>
            <a class="btn btn--ghost btn--sm" href="<?= e(url('/customer/pets')) ?>">مدیریت</a>
        </div>
                <?php if ($myPets === []): ?>
            <div class="empty">
                <?= icon('paw') ?>
                <div>هنوز حیوانی ثبت نکرده‌اید.</div>
                <a class="btn btn--outline btn--sm" href="<?= e(url('/customer/pets/create')) ?>">ثبت حیوان</a>
            </div>
        <?php else: ?>
            <ul class="list">
                <?php foreach ($myPets as $pet): ?>
                    <li>
                        <div>
                            <a href="<?= e(url('/customer/pets/' . $pet['id'])) ?>"><?= e($pet['name']) ?></a>
                            <span class="cell-sub"><?= e($pet['pet_type_name']) ?><?= $pet['breed_name'] ? ' · ' . e($pet['breed_name']) : '' ?></span>
                        </div>
                        <span class="badge <?= $pet['visit_status'] === 'visited' ? 'badge--success' : 'badge--warning' ?>">
                            <?= e(pet_visit_status_label((string) $pet['visit_status'])) ?>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>
