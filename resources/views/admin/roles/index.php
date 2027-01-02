<?php /** @var list<array> $roles */ /** @var list<array> $permissions */ /** @var array $matrix */ $lockedSlugs = ['roles.view', 'roles.edit', 'roles.configure', 'settings.view', 'settings.edit']; ?>
<h1 class="page-title">نقش‌ها و مجوزها</h1>
<div class="alert alert-warning">اصل «عدم دسترسی پیش‌فرض» حاکم است: اگر مجوزی به نقش اختصاص نیابد، دسترسی مسدود است. مجوزهای قفل‌شده مدیر (مشاهده/ویرایش نقش‌ها و تنظیمات) قابل حذف نیستند تا از قفل‌شدن سامانه جلوگیری شود. تغییرات تأثیر فوری دارد و در حسابرسی ثبت می‌شود.</div>

<?php foreach ($roles as $role): $rid = (int)$role['id']; $granted = $matrix[$rid] ?? []; ?>
<div class="card">
  <form method="post" action="/admin/roles/<?= $rid ?>/permissions">
    <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
    <div class="page-head">
      <h2 class="section-title" style="border:0;margin:0"><?= e($role['name_fa'] ?? $role['slug']) ?> <code><?= e($role['slug']) ?></code></h2>
      <?php if (!empty($role['is_system'])): ?><span class="badge">نقش سیستمی</span><?php endif; ?>
      <span class="badge badge-primary"><?= fa_digits(count($granted)) ?> مجوز فعال</span>
      <span class="spacer"></span>
      <button class="btn btn-primary btn-sm" type="submit">ذخیره مجوزهای این نقش</button>
    </div>
    <div class="matrix-wrap">
    <table class="matrix">
      <thead><tr><th style="text-align:start">مجوز</th><th>فعال</th></tr></thead>
      <tbody>
      <?php $currentModule = ''; ?>
      <?php foreach ($permissions as $p): ?>
        <?php if (($p['module'] ?? '') !== $currentModule): $currentModule = (string)$p['module']; ?>
          <tr><td colspan="2" style="background:#F1F5F9;font-weight:700;text-align:start"><?= e($currentModule) ?></td></tr>
        <?php endif; ?>
        <?php $isGranted = in_array((int)$p['id'], $granted, true); $isLocked = $role['slug'] === 'admin' && in_array($p['slug'] ?? '', $lockedSlugs, true); ?>
        <tr>
          <td><?= e($p['name_fa'] ?? $p['slug']) ?> <code dir="ltr"><?= e($p['slug']) ?></code><?php if ($isLocked): ?> <span class="badge badge-warning">قفل‌شده</span><?php endif; ?></td>
          <td><input type="checkbox" name="permissions[]" value="<?= (int)$p['id'] ?>" <?= $isGranted ? 'checked' : '' ?> <?= $isLocked ? 'checked disabled' : '' ?>></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </form>
</div>
<?php endforeach; ?>
