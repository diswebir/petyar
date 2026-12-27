<?php
/** @var list<array> $pets */ /** @var list<array> $doctors */ /** @var int|null $assignedDoctorId */
/** @var list<array> $visitTypes */ /** @var bool $allowNonAssigned */ /** @var array $oldInput */
$prefillPet = isset($_GET['pet_id']) ? (int)$_GET['pet_id'] : 0;
?>
<h1 class="page-title">رزرو نوبت</h1>
<?php if (!$allowNonAssigned && $assignedDoctorId): ?>
  <div class="alert alert-warning">شما می‌توانید فقط نزد پزشک اختصاصی خود نوبت بگیرید.</div>
<?php endif; ?>
<div class="card">
<form method="post" action="/customer/book" class="form-stack" data-slots-form style="max-width:760px">
  <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
  <div class="form-grid">
    <label class="field"><span>حیوان *</span>
      <select name="pet_id" required>
        <option value="">انتخاب کنید…</option>
        <?php foreach ($pets as $p): ?><option value="<?= (int)$p['id'] ?>" <?= ($prefillPet === (int)$p['id'] || old_value($oldInput,'pet_id') === (string)$p['id']) ? 'selected' : '' ?>><?= e($p['name']) ?> (<?= e($p['pet_code']) ?>)</option><?php endforeach; ?>
      </select></label>
    <label class="field"><span>پزشک *</span>
      <select name="doctor_id" required>
        <option value="">انتخاب کنید…</option>
        <?php foreach ($doctors as $d): ?>
          <option value="<?= (int)$d['id'] ?>" <?= ((int)($assignedDoctorId ?? 0) === (int)$d['id']) ? 'selected' : '' ?>>دکتر <?= e(($d['first_name'] ?? '') . ' ' . ($d['last_name'] ?? '')) ?> — <?= e($d['specialty'] ?? '') ?><?= ((int)($assignedDoctorId ?? 0) === (int)$d['id']) ? ' (پزشک اختصاصی شما)' : '' ?></option>
        <?php endforeach; ?>
      </select></label>
    <label class="field"><span>نوع مراجعه *</span>
      <select name="visit_type_id" required>
        <option value="">انتخاب کنید…</option>
        <?php foreach ($visitTypes as $vt): ?><option value="<?= (int)$vt['id'] ?>"><?= e($vt['name_fa']) ?></option><?php endforeach; ?>
      </select></label>
    <?= jalali_picker('appointment_date', null, 'تاریخ نوبت *', true) ?>
  </div>
  <div>
    <strong>ساعت شروع *</strong>
    <div id="slotsBox" class="slots-box"><div class="slots-empty">ابتدا پزشک و تاریخ را انتخاب کنید.</div></div>
  </div>
  <label class="field"><span>یادداشت برای پزشک (اختیاری)</span><textarea name="customer_notes" rows="2"><?= e(old_value($oldInput, 'customer_notes')) ?></textarea></label>
  <label class="field checkbox-field"><input type="checkbox" name="recurring_weekly" value="1" id="recurringWeekly"> تکرار هفتگی (رزرو دوره‌ای)</label>
  <label class="field" id="recurringWeeksWrap" hidden><span>تعداد هفته</span><input type="number" name="recurring_weeks" min="2" max="52" value="4"></label>
  <div class="actions">
    <button class="btn btn-primary" type="submit">ثبت درخواست نوبت</button>
    <a class="btn btn-secondary" href="/customer/appointments">نوبت‌های من</a>
  </div>
  <p class="hint">درخواست شما پس از تأیید پزشک نهایی می‌شود و نتیجه با اعلان به شما اطلاع داده خواهد شد.</p>
</form>
</div>
<script>
(function(){
  var cb = document.getElementById('recurringWeekly');
  var wrap = document.getElementById('recurringWeeksWrap');
  if (cb && wrap) { cb.addEventListener('change', function(){ wrap.hidden = !cb.checked; }); }
})();
</script>
