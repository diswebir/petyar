<?php
$createGet = ['admin'=>'/admin/appointments/create','doctor'=>'/doctor/appointments/create','customer'=>'/customer/appointments/create'][$role ?? 'admin'];
$createPost = ['admin'=>'/admin/appointments','doctor'=>'/doctor/appointments','customer'=>'/customer/appointments'][$role ?? 'admin'];
$todayJalali = \Jalali::toInputValue(today_local_date());
?>
<section class="card">
  <h2>ثبت نوبت جدید</h2>
  <p class="muted small">گام ۱: مشتری، پزشک، خدمت و تاریخ را انتخاب کنید تا حیوانات و ساعت‌های خالی نمایش داده شود. (تاریخ به شمسی وارد می‌شود)</p>
  <form method="get" action="<?= e(url($createGet)) ?>" class="form-stack">
    <div class="form-grid">
      <?php if (($role ?? '') === 'customer'): ?>
        <div class="field">مشتری (شما)<input type="text" value="<?= e($customers[0]['full_name'] ?? '') ?>" disabled></div>
      <?php else: ?>
      <label class="field">مشتری *
        <select name="customer_id" required data-autosubmit>
          <option value="">— انتخاب مشتری —</option>
          <?php foreach (($customers ?? []) as $c): if (!$c) continue; ?>
            <option value="<?= (int)$c['id'] ?>" <?= ($selCustomer === (int)$c['id']) ? 'selected' : '' ?>><?= e($c['full_name']) ?> — <?= e($c['mobile'] ?? '') ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <?php endif; ?>
      <?php if (($role ?? '') === 'doctor'): ?>
        <div class="field">پزشک (شما)<input type="text" value="<?= e($user['full_name'] ?? '') ?>" disabled></div>
      <?php else: ?>
      <label class="field">پزشک *
        <select name="doctor_id" required data-autosubmit>
          <option value="">— انتخاب پزشک —</option>
          <?php foreach (($doctors ?? []) as $d): ?>
            <option value="<?= (int)$d['id'] ?>" <?= ($selDoctor === (int)$d['id']) ? 'selected' : '' ?>><?= e($d['full_name']) ?><?= !empty($d['specialty']) ? ' (' . e($d['specialty']) . ')' : '' ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <?php endif; ?>
      <label class="field">نوع خدمت / ویزیت
        <select name="service_id" data-autosubmit>
          <option value="">— پیش‌فرض ۳۰ دقیقه —</option>
          <?php foreach (($services ?? []) as $s): ?>
            <option value="<?= (int)$s['id'] ?>" <?= ($selService === (int)$s['id']) ? 'selected' : '' ?>><?= e($s['name']) ?> (<?= fa_digits((string)$s['duration_minutes']) ?> دقیقه)</option>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="field">تاریخ نوبت (شمسی) *
        <input type="text" name="jalali_date" data-jalali dir="ltr" required placeholder="1405/10/06" value="<?= e($selDateJalali !== '' ? $selDateJalali : $todayJalali) ?>">
      </label>
    </div>
    <div class="row-actions"><button type="submit" class="btn btn-primary">نمایش حیوانات و ساعت‌های خالی</button></div>
  </form>
</section>

<?php if ($selCustomer): ?>
<section class="card">
  <h3>گام ۲: انتخاب حیوان و ساعت</h3>
  <?php if (!$pets): ?>
    <p class="empty">این مشتری هنوز حیوانی ثبت نکرده است.</p>
  <?php elseif (!empty($availabilityNote)): ?>
    <p class="alert alert-warning"><?= e($availabilityNote) ?> برای تغییر برنامه کاری پزشک با کلینیک هماهنگ کنید.</p>
  <?php elseif ($slots === null): ?>
    <p class="muted">پزشک و تاریخ را انتخاب کنید تا ساعت‌های خالی نمایش داده شود.</p>
  <?php else: ?>
  <form method="post" action="<?= e(url($createPost)) ?>" class="form-stack">
    <?= csrf_field() ?>
    <input type="hidden" name="customer_id" value="<?= (int)$selCustomer ?>">
    <input type="hidden" name="doctor_id" value="<?= (int)$selDoctor ?>">
    <input type="hidden" name="service_type_id" value="<?= $selService ? (int)$selService : '' ?>">
    <input type="hidden" name="jalali_date" value="<?= e($selDateGreg ? \Jalali::toInputValue($selDateGreg) : $selDateJalali) ?>">
    <div class="form-grid">
      <label class="field">حیوان *
        <select name="pet_id" required>
          <option value="">— انتخاب حیوان —</option>
          <?php foreach ($pets as $p): ?>
            <option value="<?= (int)$p['id'] ?>" <?= old('pet_id') === (string)$p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?> (<?= e(trim(($p['type_name'] ?? '') . ' ' . ($p['breed_name'] ?? ''))) ?>)</option>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="field span-2">توضیحات نوبت (اختیاری)<input type="text" name="notes" value="<?= e(old('notes')) ?>" placeholder="مثلاً کنترل بعد از جراحی"></label>
      <label class="field">تکرار نوبت
        <select name="recurrence_freq">
          <option value="none">بدون تکرار (فقط همین نوبت)</option>
          <option value="weekly" <?= old('recurrence_freq') === 'weekly' ? 'selected' : '' ?>>هر هفته</option>
          <option value="biweekly" <?= old('recurrence_freq') === 'biweekly' ? 'selected' : '' ?>>هر دو هفته</option>
        </select>
      </label>
      <label class="field">تعداد نوبت‌های سری (فقط برای حالت دوره‌ای)<input type="number" name="recurrence_count" min="2" max="12" value="<?= e(old('recurrence_count', '2')) ?>"></label>
    </div>
    <div>
      <strong>ساعت‌های خالی برای <?= e(\Jalali::formatDate($selDateGreg)) ?>:</strong>
      <div class="slot-grid" style="margin-top:8px">
        <?php $anyFree = false; foreach ($slots as $slot): $anyFree = $anyFree || $slot['available']; ?>
          <label class="slot <?= $slot['available'] ? '' : 'busy' ?>">
            <input type="radio" name="slot_start" value="<?= e($slot['start']) ?>" <?= $slot['available'] ? 'required' : 'disabled' ?>>
            <?= e(fa_digits($slot['start'])) ?> تا <?= e(fa_digits($slot['end'])) ?><?= $slot['available'] ? '' : ' (پر)' ?>
          </label>
        <?php endforeach; ?>
      </div>
      <?php if (!$anyFree): ?><p class="alert alert-warning" style="margin-top:10px">در این روز ساعت خالی وجود ندارد. روز یا پزشک دیگری انتخاب کنید.</p><?php endif; ?>
    </div>
    <div class="row-actions"><button type="submit" class="btn btn-primary" <?= $anyFree ? '' : 'disabled' ?>>ثبت نوبت</button></div>
  </form>
  <?php endif; ?>
</section>
<?php endif; ?>
