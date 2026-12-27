<?php /** @var list<array> $notifications */ ?>
<h1 class="page-title">اعلان‌ها</h1>
<form method="post" action="/notifications/read-all" class="mb-3">
  <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
  <button class="btn btn-secondary btn-sm" type="submit">خواندن همه</button>
</form>
<div class="card">
<?php if ($notifications === []): ?>
  <p class="empty">اعلان جدیدی ندارید.</p>
<?php else: ?>
  <ul class="notif-list">
  <?php foreach ($notifications as $n): ?>
    <li class="notif <?= empty($n['read_at']) ? 'unread' : '' ?>">
      <div>
        <strong><?= e($n['title']) ?></strong>
        <div><?= e($n['body']) ?></div>
        <small class="muted"><?= jalali((string)$n['created_at'], 'Y/m/d H:i') ?></small>
      </div>
      <div class="actions">
        <?php if (!empty($n['action_url'])): ?>
          <form method="post" action="/notifications/<?= (int)$n['id'] ?>/read">
            <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
            <input type="hidden" name="url" value="<?= e($n['action_url']) ?>">
            <button class="btn btn-primary btn-sm" type="submit">مشاهده</button>
          </form>
        <?php elseif (empty($n['read_at'])): ?>
          <form method="post" action="/notifications/<?= (int)$n['id'] ?>/read">
            <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
            <button class="btn btn-ghost btn-sm" type="submit">خوانده شد</button>
          </form>
        <?php endif; ?>
      </div>
    </li>
  <?php endforeach; ?>
  </ul>
<?php endif; ?>
</div>
