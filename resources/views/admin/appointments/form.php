<?php
/** @var list<array> $customers */ /** @var list<array> $doctors */ /** @var list<array> $visitTypes */
/** @var array $petsByCustomer */ /** @var int|null $ownDoctorId */ /** @var array $oldInput */
$isDoctorSelf = $ownDoctorId !== null;
$action = $isDoctorSelf ? '/doctor/appointments' : '/admin/appointments';
$prefillPet = isset($_GET['pet_id']) ? (int)$_GET['pet_id'] : 0;
$prefillCustomer = 0;
if ($prefillPet > 0) {
    foreach ($petsByCustomer as $cid => $plist) {
        foreach ($plist as $p) { if ((int)$p['id'] === $prefillPet) { $prefillCustomer = (int)$cid; } }
    }
}
?>
<h1 class="page-title">ثبت نوبت جدید</h1>
<div class="card">
<form method="post" action="<?= $action ?>" class="form-stack" data-slots-form style="max-width:760px">
  <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
  <div class="form-grid">
    <label class="field"><span>مشتری *</span>
      <select name="customer_id" id="customerSelect" required>
        <option value="">انتخاب کنید…</option>
        <?php foreach ($customers as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= (old_value($oldInput,'customer_id') === (string)$c['id'] || $prefillCustomer === (int)$c['id']) ? 'selected' : '' ?>><?= e(($c['first_name'] ?? '') . ' ' . ($c['last_name'] ?? '')) ?> (<?= e($c['customer_code'] ?? '') ?>)</option>
        <?php endforeach; ?>
      </select></label>
    <label class="field"><span>حیوان *</span>
      <select name="pet_id" id="petSelect" required>
        <option value="">ابتدا مشتری را انتخاب کنید</option>
      </select></label>
    <label class="field"><span>پزشک *</span>
      <select name="doctor_id" required <?= $isDoctorSelf ? 'disabled' : '' ?>>
        <?php foreach ($doctors as $d): ?>
          <option value="<?= (int)$d['id'] ?>" <?= ($isDoctorSelf && (int)$d['id'] === (int)$ownDoctorId) ? 'selected' : '' ?>><?= e(($d['first_name'] ?? '') . ' ' . ($d['last_name'] ?? '')) ?> — <?= e($d['specialty'] ?? '') ?></option>
        <?php endforeach; ?>
      </select>
      <?php if ($isDoctorSelf): ?><input type="hidden" name="doctor_id" value="<?= (int)$ownDoctorId ?>"><?php endif; ?>
    </label>
    <label class="field"><span>نوع مراجعه *</span>
      <select name="visit_type_id" required>
        <option value="">انتخاب کنید…</option>
        <?php foreach ($visitTypes as $vt): ?>
          <option value="<?= (int)$vt['id'] ?>" data-duration="<?= (int)($vt['duration_minutes'] ?? 0) ?>"><?= e($vt['name_fa']) ?><?= !empty($vt['duration_minutes']) ? ' (' . fa_digits($vt['duration_minutes']) . ' دقیقه)' : '' ?></option>
        <?php endforeach; ?>
      </select></label>
    <?= jalali_picker('appointment_date', null, 'تاریخ نوبت *', true) ?>
  </div>

  <div>
    <strong>ساعت شروع *</strong>
    <div id="slotsBox" class="slots-box"><div class="slots-empty">ابتدا پزشک و تاریخ را انتخاب کنید تا زمان‌های آزاد بارگذاری شود.</div></div>
  </div>

  <label class="field checkbox-field"><input type="checkbox" name="is_reminder_only" value="1"> فقط یادآوری (بدون رزرو قطعی زمان)</label>
  <label class="field"><span>یادداشت مشتری</span><textarea name="customer_notes" rows="2"><?= e(old_value($oldInput,'customer_notes')) ?></textarea></label>
  <?php if (!$isDoctorSelf): ?>
  <label class="field"><span>یادداشت داخلی پذیرش (پزشک هم می‌بیند، مشتری نه)</span><textarea name="internal_notes" rows="2"><?= e(old_value($oldInput,'internal_notes')) ?></textarea></label>
  <?php endif; ?>
  <div class="actions">
    <button class="btn btn-primary" type="submit">ثبت نوبت</button>
    <a class="btn btn-secondary" href="<?= $isDoctorSelf ? '/doctor/appointments' : '/admin/appointments' ?>">انصراف</a>
  </div>
</form>
</div>
<script>
(function(){
  var petsByCustomer = <?php echo json_encode($petsByCustomer, JSON_UNESCAPED_UNICODE); ?>;
  var customerSel = document.getElementById('customerSelect');
  var petSel = document.getElementById('petSelect');
  var prefillPet = <?= (int)$prefillPet ?>;
  function fill(){
    var cid = customerSel.value;
    petSel.innerHTML = '<option value="">انتخاب کنید…</option>';
    (petsByCustomer[cid] || []).forEach(function(p){
      var o = document.createElement('option');
      o.value = p.id; o.textContent = p.name + ' (' + p.pet_code + ')';
      if (p.id == prefillPet) o.selected = true;
      petSel.appendChild(o);
    });
    if (!(petsByCustomer[cid] && petsByCustomer[cid].length)) {
      petSel.innerHTML = '<option value="">این مشتری حیوانی ندارد</option>';
    }
  }
  customerSel.addEventListener('change', fill);
  fill();
})();
</script>
