<?php
$statusLabels = ['pending'=>'در انتظار تأیید','confirmed'=>'تأییدشده','completed'=>'انجام‌شده','cancelled'=>'لغوشده','no_show'=>'عدم مراجعه'];
$transitions = ['pending'=>['confirmed'=>'تأیید','cancelled'=>'لغو'],'confirmed'=>['completed'=>'ثبت انجام ویزیت','cancelled'=>'لغو'],'completed'=>[],'cancelled'=>[],'no_show'=>[]];
$createUrl = ['admin'=>'/admin/appointments/create','doctor'=>'/doctor/appointments/create','customer'=>'/customer/appointments/create'][$role ?? 'admin'];
$apptListBase = ['admin'=>'/admin/appointments','doctor'=>'/doctor/appointments','customer'=>'/customer/appointments'][$role ?? 'admin'];
$hasApptFilters = get_param('jalali_date') !== '' || get_param('status') !== '' || get_param('doctor_id') !== '';
?>
<section class="card">
  <div class="card-head list-head">
    <div>
      <h2><?= e($title ?? 'نوبت‌ها') ?></h2>
      <p class="list-sub"><?= fa_digits((string)count($appointments)) ?> نوبت<?= $hasApptFilters ? ' — نتایج فیلترشده' : '' ?></p>
    </div>
    <a class="btn btn-primary" href="<?= e(url($createUrl)) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
      ثبت نوبت جدید
    </a>
  </div>
  <form method="get" class="filter-bar" role="search">
    <div class="search-box">
      <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
      <input type="text" name="jalali_date" data-jalali dir="ltr" placeholder="تاریخ شمسی؛ مثلاً 1405/10/06" value="<?= e(get_param('jalali_date')) ?>" aria-label="فیلتر بر اساس تاریخ شمسی" autocomplete="off">
    </div>
    <select name="status" aria-label="فیلتر وضعیت">
      <option value="">— همه وضعیت‌ها —</option>
      <?php foreach ($statusLabels as $k => $label): ?>
        <option value="<?= $k ?>" <?= get_param('status') === $k ? 'selected' : '' ?>><?= $label ?></option>
      <?php endforeach; ?>
    </select>
    <?php if (($role ?? '') === 'admin'): ?>
    <select name="doctor_id" aria-label="فیلتر پزشک" data-autosubmit>
      <option value="">— همه پزشکان —</option>
      <?php foreach (($doctors ?? []) as $d): ?>
        <option value="<?= (int)$d['id'] ?>" <?= get_param('doctor_id') === (string)$d['id'] ? 'selected' : '' ?>><?= e($d['full_name']) ?></option>
      <?php endforeach; ?>
    </select>
    <?php endif; ?>
    <button type="submit" class="btn btn-primary">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
      فیلتر
    </button>
    <?php if ($hasApptFilters): ?><a class="btn btn-ghost" href="<?= e(url($apptListBase)) ?>">حذف فیلترها</a><?php endif; ?>
  </form>
  <div class="table-wrap"><table>
    <thead><tr><th>تاریخ و ساعت</th><th>حیوان</th><th>مشتری</th><th>پزشک</th><th>خدمت</th><th>وضعیت</th><th>منبع ثبت</th><th>تغییر وضعیت</th></tr></thead>
    <tbody>
    <?php if (!$appointments): ?><tr><td colspan="8"><div class="empty-state"><div class="empty-title"><?= $hasApptFilters ? 'نوبتی با این فیلترها یافت نشد' : 'هنوز نوبتی ثبت نشده است' ?></div><div><?= $hasApptFilters ? 'فیلترها را تغییر دهید یا همه را حذف کنید.' : 'از دکمه «ثبت نوبت جدید» اولین نوبت را بسازید.' ?></div></div></td></tr><?php endif; ?>
    <?php foreach ($appointments as $a): $allowed = $transitions[$a['status']] ?? []; ?>
      <tr>
        <td><?= e(fa_date($a['appointment_date'])) ?><br><span class="muted"><?= e(fa_digits(substr(utc_to_local($a['starts_at']) ?? '', 11, 5))) ?></span></td>
        <td><?= e($a['pet_name']) ?></td><td><?= e($a['customer_name']) ?></td><td><?= e($a['doctor_name']) ?></td>
        <td><?= e($a['service_title']) ?><?php if (!empty($a['recurrence_group_id'])): ?><br><span class="badge" title="<?= e($a['recurrence_rule'] ?? '') ?>">دوره‌ای<?= !empty($a['recurrence_index']) ? ' (' . e(fa_digits((string)$a['recurrence_index'])) . ')' : '' ?></span><?php endif; ?></td>
        <td><span class="badge badge-<?= e($a['status']) ?>"><?= $statusLabels[$a['status']] ?? $a['status'] ?></span></td>
        <td><?= e(['admin'=>'مدیریت','doctor'=>'پزشک','customer'=>'مشتری'][$a['source']] ?? $a['source']) ?></td>
        <td>
          <?php if ($allowed && (($role ?? '') !== 'customer' || true)): ?>
            <form method="post" action="<?= e(url('/appointments/' . $a['id'] . '/status')) ?>" class="row-actions">
              <?= csrf_field() ?>
              <select name="new_status" style="width:auto">
                <?php foreach ($allowed as $ns => $lbl): if (($role ?? '') === 'customer' && $ns !== 'cancelled') continue; ?>
                  <option value="<?= $ns ?>"><?= e($lbl) ?></option>
                <?php endforeach; ?>
              </select>
              <button type="submit" class="btn btn-sm">ثبت</button>
            </form>
          <?php else: ?><span class="muted small">—</span><?php endif; ?>
          <?php if (!empty($a['recurrence_group_id']) && in_array($a['status'], ['pending', 'confirmed'], true)): ?>
            <form method="post" action="<?= e(url('/appointments/' . $a['id'] . '/cancel-series')) ?>" data-confirm="کل سری دوره‌ایِ آینده لغو شود؟" class="inline-form" style="margin-top:6px;display:block">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-sm btn-danger">لغو کل سری</button>
            </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</section>
