<section class="card">
  <h2>نتیجه رزرو دوره‌ای</h2>
  <?php $ok = 0; foreach (($results ?? []) as $r) if ($r['ok']) $ok++; ?>
  <p>از میان <?= fa_digits((string)count($results ?? [])) ?> نوبت سری، <strong><?= fa_digits((string)$ok) ?> نوبت</strong> با موفقیت ثبت شد.
  نوبت‌های ناموفق به‌دلیل تداخل یا برنامه کاری ثبت نشدند و می‌توانید آن تاریخ را جداگانه بررسی کنید.</p>
  <div class="table-wrap"><table>
    <thead><tr><th>تاریخ</th><th>نتیجه</th><th>پیام</th></tr></thead>
    <tbody>
    <?php foreach (($results ?? []) as $r): ?>
      <tr>
        <td><?= e(fa_date($r['date_greg'])) ?></td>
        <td><span class="badge <?= $r['ok'] ? 'badge-completed' : 'badge-cancelled' ?>"><?= $r['ok'] ? 'ثبت شد' : 'ثبت نشد' ?></span></td>
        <td><?= e($r['message']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <div class="row-actions" style="margin-top:14px">
    <a class="btn btn-primary" href="<?= e(url($listUrl ?? '/panel')) ?>">مشاهده فهرست نوبت‌ها</a>
  </div>
</section>
