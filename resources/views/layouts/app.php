<?php
/** @var string $content */
/** @var array|null $authUser */
/** @var string $brandName */
/** @var string $primaryColor */
/** @var string $logoUrl */
/** @var int $unreadNotifications */
$roles = $authRoles ?? [];
$isAdmin = in_array('admin', $roles, true);
$isDoctor = in_array('doctor', $roles, true);
$isCustomer = in_array('customer', $roles, true);
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$nav = static function (string $href, string $label) use ($currentPath): string {
    $active = $currentPath === $href || str_starts_with($currentPath, rtrim($href, '/') . '/');
    return '<a class="nav-link' . ($active ? ' active' : '') . '" href="' . e($href) . '">' . e($label) . '</a>';
};
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?= e($brandName ?? 'پتیار') ?> | <?= e($clinicName ?? '') ?></title>
<link rel="stylesheet" href="/assets/css/app.css">
<style>:root{--primary:<?= e($primaryColor ?? '#0F766E') ?>}</style>
</head>
<body class="app-body">
<div class="layout">
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <?php if (!empty($logoUrl)): ?><img class="brand-logo-sm" src="/<?= e($logoUrl) ?>" alt=""><?php endif; ?>
      <span><?= e($brandName ?? 'پتیار') ?></span>
    </div>
    <nav class="sidebar-nav">
      <?php if ($isAdmin): ?>
        <?= $nav('/admin/dashboard', 'داشبورد') ?>
        <?= $nav('/admin/customers', 'مشتریان') ?>
        <?= $nav('/admin/doctors', 'پزشکان') ?>
        <?= $nav('/admin/pets', 'حیوانات') ?>
        <?= $nav('/admin/taxonomy', 'انواع و نژادها') ?>
        <?= $nav('/admin/appointments', 'نوبت‌ها') ?>
        <?= $nav('/admin/calendar', 'تقویم') ?>
        <?= $nav('/admin/recurring', 'رزروهای دوره‌ای') ?>
        <?= $nav('/admin/schedules', 'ساعات و شیفت‌ها') ?>
        <?= $nav('/admin/reports', 'گزارش‌ها') ?>
        <?= $nav('/admin/logs', 'لاگ‌ها و سلامت سامانه') ?>
        <?= $nav('/admin/users', 'کاربران') ?>
        <?= $nav('/admin/roles', 'نقش‌ها و مجوزها') ?>
        <?= $nav('/admin/backups', 'پشتیبان‌گیری') ?>
        <?= $nav('/admin/settings', 'تنظیمات') ?>
      <?php elseif ($isDoctor): ?>
        <?= $nav('/doctor/dashboard', 'داشبورد') ?>
        <?= $nav('/doctor/appointments', 'نوبت‌های من') ?>
        <?= $nav('/doctor/calendar', 'تقویم من') ?>
        <?= $nav('/doctor/customers', 'مشتریان من') ?>
        <?= $nav('/doctor/schedule', 'برنامه و مرخصی') ?>
        <?= $nav('/doctor/recurring', 'رزروهای دوره‌ای') ?>
        <?= $nav('/doctor/reports', 'گزارش عملکرد') ?>
      <?php elseif ($isCustomer): ?>
        <?= $nav('/customer/dashboard', 'داشبورد') ?>
        <?= $nav('/customer/pets', 'حیوانات من') ?>
        <?= $nav('/customer/book', 'رزرو نوبت') ?>
        <?= $nav('/customer/appointments', 'نوبت‌های من') ?>
        <?= $nav('/customer/recurring', 'رزروهای دوره‌ای') ?>
        <?= $nav('/customer/history', 'سابقه ویزیت') ?>
        <?= $nav('/customer/profile', 'پروفایل من') ?>
      <?php endif; ?>
    </nav>
    <div class="sidebar-foot">
      <div class="version">نسخه <?= e($appVersion ?? '0.1.0') ?></div>
    </div>
  </aside>
  <div class="main-col">
    <header class="topbar">
      <button type="button" class="icon-btn only-mobile" id="menuBtn" aria-label="منو">☰</button>
      <span class="topbar-clinic"><?= e($clinicName ?? '') ?></span>
      <span class="spacer"></span>
      <span class="today-jalali"><?= jalali_now('w d F Y') ?></span>
      <a class="icon-btn position-relative" href="/notifications" title="اعلان‌ها" aria-label="اعلان‌ها">🔔<?php if (!empty($unreadNotifications)): ?><span class="badge-count"><?= fa_digits($unreadNotifications) ?></span><?php endif; ?></a>
      <span class="user-chip"><?= e($authUser['full_name'] ?? '') ?></span>
      <form method="post" action="/logout" class="inline-form">
        <input type="hidden" name="_token" value="<?= e($csrfToken ?? '') ?>">
        <button class="btn btn-ghost btn-sm" type="submit">خروج</button>
      </form>
    </header>
    <main class="page">
      <?php if (!empty($flashSuccess)): ?><div class="alert alert-success"><?= e($flashSuccess) ?></div><?php endif; ?>
      <?php if (!empty($flashError)): ?><div class="alert alert-danger"><?= e($flashError) ?></div><?php endif; ?>
      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><ul class="mb-0">
          <?php foreach ($errors as $msgs): foreach ((array)$msgs as $m): ?><li><?= e($m) ?></li><?php endforeach; endforeach; ?>
        </ul></div>
      <?php endif; ?>
      <?= $content ?>
    </main>
  </div>
</div>
<script src="/assets/js/jalali.js" defer></script>
<script src="/assets/js/app.js" defer></script>
</body>
</html>
