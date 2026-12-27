<?php /** @var string $content */ /** @var string $clinicName */ /** @var string $brandName */ /** @var string $primaryColor */ /** @var string $logoUrl */ ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?= e($brandName ?? 'پتیار') ?> | ورود</title>
<link rel="stylesheet" href="/assets/css/app.css">
<style>:root{--primary:<?= e($primaryColor ?? '#0F766E') ?>}</style>
</head>
<body class="guest-body">
<main class="guest-card">
  <?php if (!empty($logoUrl)): ?><img class="brand-logo" src="/<?= e($logoUrl) ?>" alt="<?= e($brandName ?? 'پتیار') ?>"><?php endif; ?>
  <h1 class="brand-title"><?= e($brandName ?? 'پتیار') ?></h1>
  <p class="brand-sub"><?= e($clinicName ?? 'سامانه مدیریت کلینیک دامپزشکی') ?></p>
  <?= $content ?>
</main>
</body>
</html>
