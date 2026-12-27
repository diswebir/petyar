<?php page_title('برنامه کاری من'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">برنامه کاری من</h1>
        <p class="page-head__desc">شیفت‌های هفتگی و مرخصی‌ها؛ این تغییرات مستقیماً روی ساعت‌های قابل رزرو اثر می‌گذارد.</p>
    </div>
</div>

<div class="grid grid--sidebar">
    <div class="card">
        <div class="card__head"><h2 class="card__title">شیفت هفتگی</h2></div>
        <?php include app()->path('resources/views/partials/errors.php'); ?>
        <form method="post" action="<?= e(url('/doctor/schedule')) ?>">
            <?= csrf_field() ?>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>روز</th><th>فعال</th><th>شروع</th><th>پایان</th><th>مدت نوبت</th></tr></thead>
                    <tbody>
                    <?php foreach ($schedule as $day): ?>
                        <?php $weekday = (int) $day['weekday']; ?>
                        <tr>
                            <td><?= e(weekday_fa($weekday)) ?></td>
                            <td><input type="checkbox" name="days[<?= $weekday ?>][is_active]" value="1" <?= (int) $day['is_active'] === 1 ? 'checked' : '' ?> style="accent-color:var(--primary);width:17px;height:17px"></td>
                            <td><input class="input" type="time" name="days[<?= $weekday ?>][start_time]" value="<?= e(substr((string) $day['start_time'], 0, 5)) ?>" dir="ltr"></td>
                            <td><input class="input" type="time" name="days[<?= $weekday ?>][end_time]" value="<?= e(substr((string) $day['end_time'], 0, 5)) ?>" dir="ltr"></td>
                            <td><input class="input" type="number" min="5" max="180" name="days[<?= $weekday ?>][slot_duration]" value="<?= e((string) ($day['slot_duration'] ?? '')) ?>" placeholder="پیش‌فرض" dir="ltr"></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="form-actions"><button class="btn" type="submit"><?= icon('save') ?> ذخیره</button></div>
        </form>
    </div>

    <div class="card">
        <div class="card__head"><h2 class="card__title">ثبت مرخصی</h2></div>
        <form method="post" action="<?= e(url('/doctor/leaves')) ?>" class="stack">
            <?= csrf_field() ?>
            <div class="field">
                <label for="date">تاریخ (شمسی)</label>
                <input class="input" id="date" name="date" placeholder="1405/10/02" required dir="ltr">
            </div>
            <div class="field">
                <label for="reason">دلیل</label>
                <input class="input" id="reason" name="reason" placeholder="مرخصی">
            </div>
            <button class="btn btn--outline" type="submit"><?= icon('plus') ?> ثبت</button>
        </form>

        <div class="divider"></div>
        <?php if ($leaves === []): ?>
            <p class="muted text-small mb-0">مرخصی آینده‌ای ثبت نشده است.</p>
        <?php else: ?>
            <ul class="list">
                <?php foreach ($leaves as $leave): ?>
                    <li>
                        <div>
                            <strong><?= e(jdate($leave['date'])) ?></strong>
                            <span class="cell-sub"><?= e($leave['reason'] ?? '—') ?></span>
                        </div>
                        <form method="post" action="<?= e(url('/doctor/leaves/' . $leave['id'] . '/delete')) ?>" data-confirm="حذف شود؟">
                            <?= csrf_field() ?>
                            <button class="btn btn--ghost btn--sm" type="submit">حذف</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>
