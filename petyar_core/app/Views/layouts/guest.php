<?php $primary = (isset($settings['primary_color']) && preg_match('/^#[0-9a-fA-F]{6}$/', $settings['primary_color'])) ? $settings['primary_color'] : '#0f766e'; ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'پتیار') ?> | <?= e($settings['brand_name'] ?? 'پتیار') ?></title>
<link rel="stylesheet" href="<?= e(url('assets/css/app.css')) ?>">
<style>:root{--primary:<?= e($primary) ?>}</style>
</head>
<body class="guest-body">
<main class="guest-card">
  <div class="brand-mark lg"><?= e(mb_substr($settings['brand_name'] ?? 'پتیار', 0, 1)) ?></div>
  <h1><?= e($settings['clinic_name'] ?? 'پتیار') ?></h1>
  <p class="muted">سامانه مدیریت کلینیک دامپزشکی و پت‌شاپ</p>
  <?php foreach (($flashes ?? []) as $f): ?>
    <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
  <?php endforeach; ?>
  <?= $content ?>
  <p class="muted small">این سامانه خصوصی است و بدون حساب کاربری قابل استفاده نیست.</p>
</main>
<script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
