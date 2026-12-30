<?php
$user = auth_user();
$roles = app()->auth()->roles();
$isAdmin = in_array('admin', $roles, true);
$isDoctor = in_array('doctor', $roles, true);
$isCustomer = in_array('customer', $roles, true);
$brandName = (string) setting('brand_name', 'پتیار');
$clinicName = (string) setting('clinic_name', 'کلینیک دامپزشکی');
$primaryColor = (string) setting('primary_color', '#0f766e');
$roleLabel = $isAdmin ? 'مدیر کلینیک' : ($isDoctor ? 'پزشک' : ($isCustomer ? 'مشتری' : 'کاربر'));
$initial = mb_substr((string) ($user['full_name'] ?? 'پ'), 0, 1);
$navItems = [];

if ($isAdmin) {
    $navItems = [
        ['href' => '/admin', 'icon' => 'dashboard', 'label' => 'داشبورد', 'perm' => 'dashboard.view'],
        ['href' => '/admin/calendar', 'icon' => 'calendar', 'label' => 'تقویم', 'perm' => 'appointments.view'],
        ['href' => '/admin/appointments', 'icon' => 'clock', 'label' => 'نوبت‌ها', 'perm' => 'appointments.view'],
        ['href' => '/admin/customers', 'icon' => 'users', 'label' => 'مشتریان', 'perm' => 'customers.view'],
        ['href' => '/admin/pets', 'icon' => 'paw', 'label' => 'حیوانات', 'perm' => 'pets.view'],
        ['href' => '/admin/doctors', 'icon' => 'stethoscope', 'label' => 'پزشکان', 'perm' => 'doctors.view'],
        ['href' => '/admin/reports', 'icon' => 'file', 'label' => 'گزارش‌ها', 'perm' => 'reports.view'],
        ['section' => 'مدیریت سیستم'],
        ['href' => '/admin/settings', 'icon' => 'settings', 'label' => 'تنظیمات', 'perm' => 'settings.view'],
        ['href' => '/admin/backups', 'icon' => 'database', 'label' => 'پشتیبان‌گیری', 'perm' => 'backups.view'],
        ['href' => '/admin/activity', 'icon' => 'activity', 'label' => 'گزارش فعالیت', 'perm' => 'monitoring.view'],
    ];
} elseif ($isDoctor) {
    $navItems = [
        ['href' => '/doctor', 'icon' => 'dashboard', 'label' => 'داشبورد', 'perm' => 'dashboard.view'],
        ['href' => '/doctor/appointments', 'icon' => 'clock', 'label' => 'نوبت‌های من', 'perm' => 'appointments.view'],
        ['href' => '/doctor/patients', 'icon' => 'users', 'label' => 'بیماران من', 'perm' => 'customers.view'],
        ['href' => '/doctor/schedule', 'icon' => 'calendar', 'label' => 'برنامه کاری', 'perm' => 'doctor_schedules.view'],
    ];
} elseif ($isCustomer) {
    $navItems = [
        ['href' => '/customer', 'icon' => 'dashboard', 'label' => 'داشبورد', 'perm' => 'dashboard.view'],
        ['href' => '/customer/pets', 'icon' => 'paw', 'label' => 'حیوانات من', 'perm' => 'pets.view'],
        ['href' => '/customer/appointments', 'icon' => 'clock', 'label' => 'نوبت‌های من', 'perm' => 'appointments.view'],
        ['href' => '/customer/book', 'icon' => 'plus', 'label' => 'رزرو نوبت', 'perm' => 'appointments.create'],
    ];
}
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e((page_title() !== '' ? page_title() : 'داشبورد') . ' — ' . $brandName) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <style>:root{--primary: <?= e($primaryColor) ?>;--primary-600: <?= e($primaryColor) ?>;}</style>
</head>
<body>
<div class="app-shell">
    <div class="sidebar-backdrop"></div>
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand__mark"><?= icon('paw') ?></div>
            <div>
                <div class="brand__title"><?= e($clinicName) ?></div>
                <div class="brand__sub"><?= e($brandName) ?> · سامانه مدیریت کلینیک</div>
            </div>
        </div>

        <nav class="nav" aria-label="منوی اصلی">
            <?php foreach ($navItems as $item): ?>
                <?php if (isset($item['section'])): ?>
                    <div class="nav__label"><?= e($item['section']) ?></div>
                    <?php continue; ?>
                <?php endif; ?>
                <?php if (isset($item['perm']) && !can($item['perm'])): ?>
                    <?php continue; ?>
                <?php endif; ?>
                <a href="<?= e(url($item['href'])) ?>" class="<?= e(trim(nav_active($item['href'], $item['href'] !== '/admin' && $item['href'] !== '/doctor' && $item['href'] !== '/customer'))) ?>">
                    <?= icon($item['icon']) ?>
                    <span><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="sidebar__foot">
            <?= e($brandName) ?> · نسخه <?= fa_num(app()->version()) ?>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <button type="button" class="btn btn--ghost btn--sm menu-toggle" data-nav-toggle aria-label="منو">
                <?= icon('menu') ?>
            </button>
            <div class="grow">
                <div class="topbar__title"><?= e(page_title() !== '' ? page_title() : 'داشبورد') ?></div>
                <div class="topbar__crumbs"><?= e(jdate_long(local_today())) ?> · <?= fa_num(local_time()) ?></div>
            </div>
            <?php $unreadNotifications = unread_notifications_count(); ?>
            <a class="bell" href="<?= e(url('/notifications')) ?>" title="اعلان‌ها" aria-label="اعلان‌ها (<?= fa_num($unreadNotifications) ?> خوانده‌نشده)">
                <?= icon('bell', 'icon icon--sm') ?>
                <?php if ($unreadNotifications > 0): ?>
                    <span class="bell__badge"><?= fa_num($unreadNotifications) ?></span>
                <?php endif; ?>
            </a>
            <div class="userchip">
                <div class="avatar"><?= e($initial) ?></div>
                <div class="userchip__meta">
                    <div class="userchip__name"><?= e($user['full_name'] ?? '') ?></div>
                    <div class="userchip__role"><?= e($roleLabel) ?></div>
                </div>
                <a class="btn btn--ghost btn--sm" href="<?= e(url('/profile')) ?>" title="حساب کاربری"><?= icon('user', 'icon icon--sm') ?></a>
                <form method="post" action="<?= e(url('/logout')) ?>" style="display:inline">
                    <?= csrf_field() ?>
                    <button class="btn btn--ghost btn--sm" type="submit" title="خروج"><?= icon('logout', 'icon icon--sm') ?></button>
                </form>
            </div>
        </header>

        <main class="content">
            <?php include app()->path('resources/views/partials/flash.php'); ?>
            <?= $content ?>
        </main>
    </div>
</div>
<script src="<?= e(asset('js/app.js')) ?>" defer></script>
</body>
</html>
