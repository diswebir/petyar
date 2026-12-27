<?php page_title('ثبت نوبت جدید'); ?>
<?php
$sel = $selected ?? [];
$filterUrl = '/admin/appointments/create';
?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">ثبت نوبت جدید</h1>
        <p class="page-head__desc">ابتدا مشتری، پزشک و زمان را انتخاب کنید تا ساعت‌های آزاد نمایش داده شود.</p>
    </div>
    <div class="page-actions"><a class="btn btn--ghost" href="<?= e(url('/admin/appointments')) ?>">بازگشت</a></div>
</div>

<div class="grid grid--sidebar">
    <div class="card">
        <div class="card__head"><h2 class="card__title">۱. انتخاب مشتری و زمان</h2></div>
        <form method="get" action="<?= e(url($filterUrl)) ?>">
            <div class="form-grid">
                <div class="field">
                    <label for="filter_customer">مشتری</label>
                    <select class="select" id="filter_customer" name="customer_id">
                        <option value="">انتخاب مشتری</option>
                        <?php foreach ($customers as $customer): ?>
                            <option value="<?= (int) $customer['id'] ?>" <?= (int) ($sel['customer_id'] ?? 0) === (int) $customer['id'] ? 'selected' : '' ?>>
                                <?= e($customer['full_name']) ?> — <?= fa_num($customer['mobile']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="filter_doctor">پزشک</label>
                    <select class="select" id="filter_doctor" name="doctor_id">
                        <option value="">انتخاب پزشک</option>
                        <?php foreach ($doctors as $doctor): ?>
                            <option value="<?= (int) $doctor['id'] ?>" <?= (int) ($sel['doctor_id'] ?? 0) === (int) $doctor['id'] ? 'selected' : '' ?>>
                                <?= e($doctor['full_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="filter_visit_type">نوع مراجعه</label>
                    <select class="select" id="filter_visit_type" name="visit_type_id">
                        <option value="">انتخاب نوع</option>
                        <?php foreach ($visitTypes as $type): ?>
                            <option value="<?= (int) $type['id'] ?>" <?= (int) ($sel['visit_type_id'] ?? 0) === (int) $type['id'] ? 'selected' : '' ?>>
                                <?= e($type['name_fa']) ?> (<?= fa_num($type['duration_minutes']) ?> دقیقه)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="filter_date">تاریخ (شمسی)</label>
                    <input class="input" id="filter_date" name="date" value="<?= e(date_input_value($sel['date'] ?? null)) ?>" placeholder="1405/09/24" dir="ltr">
                </div>
            </div>
            <div class="form-actions">
                <button class="btn btn--outline" type="submit"><?= icon('search', 'icon icon--sm') ?> بررسی ساعت‌های آزاد</button>
            </div>
        </form>

        <div class="divider"></div>

        <div class="card__head"><h2 class="card__title">۲. انتخاب ساعت و ثبت</h2></div>
        <?php include app()->path('resources/views/partials/errors.php'); ?>

        <?php if (empty($sel['doctor_id']) || empty($sel['visit_type_id'])): ?>
            <p class="muted text-small mb-0">برای مشاهده ساعت‌های آزاد، پزشک، نوع مراجعه و تاریخ را انتخاب کنید.</p>
        <?php elseif ($slots === []): ?>
            <div class="alert alert--warning">
                <?= icon('alert') ?>
                <div>در این تاریخ ساعت آزادی برای این پزشک وجود ندارد. تاریخ دیگری را امتحان کنید.</div>
            </div>
        <?php endif; ?>

        <?php if (!empty($sel['customer_id']) && $pets === []): ?>
            <div class="alert alert--warning"><?= icon('alert') ?><div>این مشتری حیوان فعالی ندارد؛ ابتدا حیوان ثبت کنید.</div></div>
        <?php endif; ?>

        <form method="post" action="<?= e(url('/admin/appointments')) ?>" class="stack">
            <?= csrf_field() ?>
            <input type="hidden" name="customer_id" value="<?= (int) ($sel['customer_id'] ?? 0) ?>">
            <input type="hidden" name="doctor_id" value="<?= (int) ($sel['doctor_id'] ?? 0) ?>">
            <input type="hidden" name="visit_type_id" value="<?= (int) ($sel['visit_type_id'] ?? 0) ?>">
            <input type="hidden" name="appointment_date" value="<?= e($sel['date'] ?? '') ?>">

            <div class="field">
                <label for="pet_id">حیوان</label>
                <select class="select" id="pet_id" name="pet_id" required <?= $pets === [] ? 'disabled' : '' ?>>
                    <option value="">انتخاب حیوان</option>
                    <?php foreach ($pets as $pet): ?>
                        <option value="<?= (int) $pet['id'] ?>" <?= (int) ($sel['pet_id'] ?? 0) === (int) $pet['id'] ? 'selected' : '' ?>>
                            <?= e($pet['name']) ?> — <?= e($pet['pet_type_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php if ($slots !== []): ?>
                <div class="field">
                    <label>ساعت آزاد</label>
                    <div class="slot-grid" data-slot-group>
                        <?php foreach ($slots as $slot): ?>
                            <label class="slot">
                                <input type="radio" name="start_time" value="<?= e($slot['start']) ?>"
                                    <?= ($sel['start_time'] ?? '') === $slot['start'] ? 'checked' : '' ?> required>
                                <span><?= e($slot['label']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="field">
                <label for="customer_notes">توضیحات مشتری</label>
                <textarea class="textarea" id="customer_notes" name="customer_notes" rows="2"><?= e((string) old('customer_notes')) ?></textarea>
            </div>
            <div class="field">
                <label for="internal_notes">یادداشت داخلی</label>
                <textarea class="textarea" id="internal_notes" name="internal_notes" rows="2"><?= e((string) old('internal_notes')) ?></textarea>
            </div>

            <button class="btn btn--block" type="submit" <?= $slots === [] || $pets === [] ? 'disabled' : '' ?>>
                <?= icon('calendar') ?> ثبت نوبت
            </button>
        </form>
    </div>

    <div class="card">
        <div class="card__head"><h2 class="card__title">راهنما</h2></div>
        <ul class="text-small muted" style="padding-inline-start:1.1rem;margin:0">
            <li>ساعت‌ها بر اساس شیفت پزشک، ساعات کلینیک، مرخصی‌ها و زمان استراحت بین ویزیت‌ها محاسبه می‌شود.</li>
            <li>پس از ثبت، وضعیت نوبت «تأیید شده» است.</li>
            <li>نوبت‌های ثبت‌شده از پنل مشتری تا تأیید مدیر در وضعیت «در انتظار» هستند.</li>
            <li>ثبت نوبت در بازه‌های رزروشده به‌صورت خودکار جلوگیری می‌شود.</li>
        </ul>
    </div>
</div>
