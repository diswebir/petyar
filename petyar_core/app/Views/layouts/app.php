<?php
$primary = (isset($settings['primary_color']) && preg_match('/^#[0-9a-fA-F]{6}$/', $settings['primary_color'])) ? $settings['primary_color'] : '#0f766e';
$role = $user['role_name'] ?? '';
$roleLabel = ['admin' => 'مدیر کلینیک', 'doctor' => 'پزشک', 'customer' => 'مشتری'][$role] ?? '';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$nav = function (string $href, string $label, bool $show) use ($path) {
    if (!$show) return '';
    $active = str_starts_with($path, rtrim($href, '/') . '/') || rtrim($path, '/') === rtrim($href, '/') ? ' class="active"' : '';
    return '<a href="' . e(url($href)) . '"' . $active . '>' . e($label) . '</a>';
};
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'پتیار') ?> | <?= e($settings['brand_name'] ?? 'پتیار') ?></title>
<link rel="stylesheet" href="<?= e(url('assets/css/app.css')) ?>">
<style>:root{--primary:<?= e($primary) ?>}</style>
</head>
<body>
<div class="app-shell">
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <div class="brand-mark"><?= e(mb_substr($settings['brand_name'] ?? 'پتیار', 0, 1)) ?></div>
      <div>
        <strong><?= e($settings['brand_name'] ?? 'پتیار') ?></strong>
        <span><?= e($settings['clinic_name'] ?? '') ?></span>
      </div>
    </div>
    <nav class="sidebar-nav">
      <?php if ($role === 'admin'): ?>
        <?= $nav('/admin', 'داشبورد مدیریت', can_perm('dashboard.view')) ?>
        <?= $nav('/admin/customers', 'مشتریان', can_perm('customers.view')) ?>
        <?= $nav('/admin/doctors', 'پزشکان', can_perm('doctors.view')) ?>
        <?= $nav('/admin/pets', 'حیوانات', can_perm('pets.view')) ?>
        <?= $nav('/admin/appointments', 'نوبت‌ها', can_perm('appointments.view')) ?>
        <?= $nav('/admin/calendar', 'تقویم نوبت‌ها', can_perm('appointments.view')) ?>
        <?= $nav('/admin/settings', 'تنظیمات کلینیک', can_perm('settings.edit')) ?>
        <?= $nav('/admin/audit', 'لاگ ممیزی', can_perm('audit.view')) ?>
        <?= $nav('/admin/backup', 'پشتیبان‌گیری', can_perm('backup.create')) ?>
        <?= $nav('/admin/notifications', 'لاگ اعلان‌ها', can_perm('notifications.view')) ?>
      <?php elseif ($role === 'doctor'): ?>
        <?= $nav('/doctor', 'داشبورد من', can_perm('dashboard.view')) ?>
        <?= $nav('/doctor/appointments', 'نوبت‌های من', can_perm('appointments.view')) ?>
        <?= $nav('/doctor/appointments/create', 'ثبت نوبت جدید', can_perm('appointments.create')) ?>
        <?= $nav('/doctor/calendar', 'تقویم من', can_perm('appointments.view')) ?>
        <?= $nav('/doctor/schedule', 'برنامه کاری من', can_perm('schedule.view')) ?>
        <?= $nav('/doctor/pets', 'حیوانات بیماران', can_perm('pets.view')) ?>
      <?php elseif ($role === 'customer'): ?>
        <?= $nav('/customer', 'داشبورد من', can_perm('dashboard.view')) ?>
        <?= $nav('/customer/pets', 'حیوانات من', can_perm('pets.view')) ?>
        <?= $nav('/customer/pets/create', 'ثبت حیوان جدید', can_perm('pets.create')) ?>
        <?= $nav('/customer/appointments', 'نوبت‌های من', can_perm('appointments.view')) ?>
        <?= $nav('/customer/appointments/create', 'رزرو نوبت', can_perm('appointments.create')) ?>
      <?php endif; ?>
    </nav>
    <div class="sidebar-foot muted small">نسخه <?= e(fa_digits($appVersion ?? '')) ?></div>
  </aside>
  <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

  <div class="main-wrap">
    <header class="topbar">
      <button type="button" class="icon-btn only-mobile" id="sidebarToggle" aria-label="منو">☰</button>
      <h1 class="topbar-title"><?= e($title ?? '') ?></h1>
      <div class="topbar-user">
        <div class="user-meta">
          <strong><?= e($user['full_name'] ?? '') ?></strong>
          <span><?= e($roleLabel) ?></span>
        </div>
        <form method="post" action="<?= e(url('/logout')) ?>" class="inline-form">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-ghost btn-sm">خروج</button>
        </form>
      </div>
    </header>
    <main class="content">
      <?php foreach (($flashes ?? []) as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
      <?php endforeach; ?>
      <?= $content ?>
    </main>
  </div>
</div>
<script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
