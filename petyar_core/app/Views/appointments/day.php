<?php
$statusLabels = ['pending'=>'در انتظار تأیید','confirmed'=>'تأییدشده','completed'=>'انجام‌شده','cancelled'=>'لغوشده','no_show'=>'عدم مراجعه'];
$transitions = ['pending'=>['confirmed'=>'تأیید','cancelled'=>'لغو'],'confirmed'=>['completed'=>'انجام شد','cancelled'=>'لغو'],'completed'=>[],'cancelled'=>[]];
$calBase = '/' . ($role ?? 'admin') . '/calendar';
?>
<section class="card">
  <div class="card-head">
    <h2>برنامه روز <?= e(fa_date($dateGreg)) ?></h2>
    <div class="row-actions">
      <?php if (($role ?? '') === 'admin'): ?>
      <form method="get" class="inline-form">
        <input type="hidden" name="date" value="<?= e($dateGreg) ?>">
        <select name="doctor_id" style="width:auto" data-autosubmit>
          <option value="">— همه پزشکان —</option>
          <?php foreach (($doctors ?? []) as $d): ?>
            <option value="<?= (int)$d['id'] ?>" <?= get_param('doctor_id') === (string)$d['id'] ? 'selected' : '' ?>><?= e($d['full_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </form>
      <?php endif; ?>
      <a class="btn btn-sm btn-ghost" href="<?= e(url($calBase)) ?>">بازگشت به تقویم</a>
    </div>
  </div>
  <?php if (!$appointments): ?><p class="empty">در این روز نوبتی ثبت نشده است.</p><?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>ساعت</th><th>حیوان</th><th>مشتری</th><th>پزشک</th><th>خدمت</th><th>وضعیت</th><th>تغییر وضعیت</th></tr></thead>
    <tbody>
    <?php foreach ($appointments as $a): $allowed = $transitions[$a['status']] ?? []; ?>
      <tr>
        <td><?= e(fa_digits(substr(utc_to_local($a['starts_at']) ?? '', 11, 5))) ?> تا <?= e(fa_digits(substr(utc_to_local($a['ends_at']) ?? '', 11, 5))) ?></td>
        <td><?= e($a['pet_name']) ?></td><td><?= e($a['customer_name']) ?></td><td><?= e($a['doctor_name']) ?></td><td><?= e($a['service_title']) ?></td>
        <td><span class="badge badge-<?= e($a['status']) ?>"><?= $statusLabels[$a['status']] ?? $a['status'] ?></span></td>
        <td>
          <?php if ($allowed): ?>
          <form method="post" action="<?= e(url('/appointments/' . $a['id'] . '/status')) ?>" class="row-actions">
            <?= csrf_field() ?>
            <select name="new_status" style="width:auto">
              <?php foreach ($allowed as $ns => $lbl): ?><option value="<?= $ns ?>"><?= e($lbl) ?></option><?php endforeach; ?>
            </select>
            <button class="btn btn-sm">ثبت</button>
          </form>
          <?php else: ?><span class="muted small">—</span><?php endif; ?>
          <?php if (!empty($a['recurrence_group_id']) && in_array($a['status'], ['pending', 'confirmed'], true)): ?>
            <form method="post" action="<?= e(url('/appointments/' . $a['id'] . '/cancel-series')) ?>" data-confirm="کل سری دوره‌ایِ آینده لغو شود؟" class="inline-form" style="margin-top:4px;display:block"><?= csrf_field() ?><button type="submit" class="btn btn-sm btn-danger">لغو کل سری</button></form>
          <?php endif; ?>
          <?php if (!empty($histories[(int)$a['id']])): ?>
            <div class="muted small" style="margin-top:4px">
              <?php foreach ($histories[(int)$a['id']] as $h): ?>
                <?= e(fa_datetime($h['created_at'])) ?>: <?= e(($statusLabels[$h['old_status']] ?? $h['old_status'] ?? '—') . ' ← ' . ($statusLabels[$h['new_status']] ?? $h['new_status'])) ?> (<?= e($h['changed_by_name'] ?? 'سیستم') ?>)<br>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</section>
