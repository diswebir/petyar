<?php page_title('رزرو نوبت'); ?>
<?php $sel = $selected ?? []; ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">رزرو نوبت</h1>
        <p class="page-head__desc">پزشک، نوع مراجعه و تاریخ را انتخاب کنید تا ساعت‌های آزاد نمایش داده شود.</p>
    </div>
    <div class="page-actions"><a class="btn btn--ghost" href="<?= e(url('/customer/appointments')) ?>">نوبت‌های من</a></div>
</div>

<?php if ($pets === []): ?>
    <div class="card">
        <div class="empty">
            <?= icon('paw') ?>
            <div>برای رزرو نوبت ابتدا حیوان خود را ثبت کنید.</div>
            <a class="btn btn--outline btn--sm" href="<?= e(url('/customer/pets/create')) ?>">ثبت حیوان</a>
        </div>
    </div>
<?php else: ?>
    <div class="grid grid--sidebar">
        <div class="card">
            <div class="card__head"><h2 class="card__title">۱. انتخاب پزشک، نوع مراجعه و تاریخ</h2></div>
            <form method="get" action="<?= e(url('/customer/book')) ?>">
                <div class="form-grid">
                    <div class="field">
                        <label for="doctor_id">پزشک</label>
                        <select class="select" id="doctor_id" name="doctor_id">
                            <option value="">انتخاب پزشک</option>
                            <?php foreach ($doctors as $doctor): ?>
                                <option value="<?= (int) $doctor['id'] ?>" <?= (int) ($sel['doctor_id'] ?? 0) === (int) $doctor['id'] ? 'selected' : '' ?>>
                                    <?= e($doctor['full_name']) ?><?= !empty($doctor['specialty']) ? ' — ' . e($doctor['specialty']) : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="visit_type_id">نوع مراجعه</label>
                        <select class="select" id="visit_type_id" name="visit_type_id">
                            <option value="">انتخاب نوع مراجعه</option>
                            <?php foreach ($visitTypes as $type): ?>
                                <option value="<?= (int) $type['id'] ?>" <?= (int) ($sel['visit_type_id'] ?? 0) === (int) $type['id'] ? 'selected' : '' ?>>
                                    <?= e($type['name_fa']) ?> (<?= fa_num($type['duration_minutes']) ?> دقیقه)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="date">تاریخ (شمسی)</label>
                        <input class="input" id="date" name="date" value="<?= e(date_input_value($sel['date'] ?? null)) ?>" placeholder="1405/09/24" dir="ltr">
                    </div>
                    <div class="field">
                        <label for="pet_id_filter">حیوان</label>
                        <select class="select" id="pet_id_filter" name="pet_id">
                            <option value="">انتخاب حیوان</option>
                            <?php foreach ($pets as $pet): ?>
                                <option value="<?= (int) $pet['id'] ?>" <?= (int) ($sel['pet_id'] ?? 0) === (int) $pet['id'] ? 'selected' : '' ?>>
                                    <?= e($pet['name']) ?> — <?= e($pet['pet_type_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-actions">
                    <button class="btn btn--outline" type="submit"><?= icon('search', 'icon icon--sm') ?> نمایش ساعت‌های آزاد</button>
                </div>
            </form>

            <div class="divider"></div>

            <div class="card__head"><h2 class="card__title">۲. انتخاب ساعت و ثبت نهایی</h2></div>
            <?php include app()->path('resources/views/partials/errors.php'); ?>
            <?php if (empty($sel['doctor_id']) || empty($sel['visit_type_id'])): ?>
                <p class="muted text-small mb-0">برای مشاهده ساعت‌های آزاد، پزشک، نوع مراجعه و تاریخ را انتخاب کنید.</p>
            <?php elseif ($slots === []): ?>
                <div class="alert alert--warning">
                    <?= icon('alert') ?>
                    <div>در این تاریخ ساعت آزادی وجود ندارد. لطفاً تاریخ یا پزشک دیگری انتخاب کنید.</div>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= e(url('/customer/book')) ?>" class="stack">
                <?= csrf_field() ?>
                <input type="hidden" name="doctor_id" value="<?= (int) ($sel['doctor_id'] ?? 0) ?>">
                <input type="hidden" name="visit_type_id" value="<?= (int) ($sel['visit_type_id'] ?? 0) ?>">
                <input type="hidden" name="appointment_date" value="<?= e($sel['date'] ?? '') ?>">
                <div class="field">
                    <label for="pet_id">حیوان</label>
                    <select class="select" id="pet_id" name="pet_id" required>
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
                                    <input type="radio" name="start_time" value="<?= e($slot['start']) ?>" required
                                        <?= ($sel['start_time'] ?? '') === $slot['start'] ? 'checked' : '' ?>>
                                    <span><?= e($slot['label']) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="field">
                    <label for="customer_notes">توضیحات (اختیاری)</label>
                    <textarea class="textarea" id="customer_notes" name="customer_notes" rows="2" placeholder="علت مراجعه، علائم یا نکته‌ای که پزشک باید بداند"><?= e((string) old('customer_notes')) ?></textarea>
                </div>
                <button class="btn btn--block" type="submit" <?= $slots === [] ? 'disabled' : '' ?>>
                    <?= icon('calendar') ?> ثبت درخواست نوبت
                </button>
            </form>

            <div class="alert alert--info mt-2">
                <?= icon('info') ?>
                <div>
                    تا حداقل <?= fa_num($minNotice) ?> دقیقه پیش از زمان نوبت امکان رزرو وجود دارد.
                    <?php if (setting('auto_confirm_customer_bookings') !== '1'): ?>
                        نوبت شما پس از تأیید کلینیک نهایی می‌شود.
                    <?php endif; ?>
                    <?php if (!empty(setting('walk_in_note'))): ?>
                        <br><?= e((string) setting('walk_in_note')) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card__head"><h2 class="card__title">راهنما</h2></div>
            <ul class="text-small muted" style="padding-inline-start:1.1rem;margin:0">
                <li>ساعت‌های نمایش‌داده‌شده فقط بازه‌های آزاد پزشک در آن روز است.</li>
                <li>هر حیوان در هر زمان فقط یک نوبت فعال می‌تواند داشته باشد.</li>
                <li>در صورت نیاز به لغو، تا قبل از شروع نوبت از صفحه جزئیات اقدام کنید.</li>
                <li>برای ویزیت، ۱۰ دقیقه قبل از زمان نوبت در کلینیک حاضر باشید.</li>
            </ul>
        </div>
    </div>
<?php endif; ?>
