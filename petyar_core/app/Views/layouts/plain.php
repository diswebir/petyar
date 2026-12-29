<?php $primary = (isset($settings['primary_color']) && preg_match('/^#[0-9a-fA-F]{6}$/', $settings['primary_color'])) ? $settings['primary_color'] : '#0f766e'; ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'پتیار') ?></title>
<link rel="stylesheet" href="<?= e(url('assets/css/app.css')) ?>">
<style>:root{--primary:<?= e($primary) ?>}</style>
</head>
<body class="plain-body">
<main class="plain-card">
  <div class="brand-mark">پ</div>
  <?= $content ?>
  <p class="muted small"><a href="<?= e(url('/')) ?>">بازگشت به صفحه اصلی</a></p>
</main>
<script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
