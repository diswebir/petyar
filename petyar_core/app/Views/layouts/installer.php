<?php $primary = '#0f766e'; ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'نصب پتیار') ?></title>
<link rel="stylesheet" href="<?= e(url('assets/css/app.css')) ?>">
<style>:root{--primary:<?= e($primary) ?>}</style>
</head>
<body class="guest-body">
<main class="installer-card">
  <div class="brand-row">
    <div class="brand-mark">پ</div>
    <div>
      <h1>نصب پتیار</h1>
      <p class="muted small">ویزارد نصب آسان — بدون نیاز به SSH یا ترمینال (مناسب cPanel)</p>
    </div>
  </div>
  <?php if (!empty($step)): $steps = ['خوشامد','بررسی محیط','دیتابیس','ایجاد جداول','حساب مدیر','تنظیمات کلینیک','بررسی نهایی','پایان']; ?>
  <ol class="wizard-steps">
    <?php foreach ($steps as $i => $label): $n = $i + 1; ?>
      <li class="<?= $n < $step ? 'done' : ($n === $step ? 'current' : '') ?>"><?= fa_digits((string)$n) ?>. <?= e($label) ?></li>
    <?php endforeach; ?>
  </ol>
  <?php endif; ?>
  <?php foreach (($flashes ?? []) as $f): ?>
    <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
  <?php endforeach; ?>
  <?= $content ?>
</main>
<script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
