<?php
$brandName = (string) setting('brand_name', 'پتیار');
$primaryColor = (string) setting('primary_color', '#0f766e');
$pageTitle = page_title() !== '' ? page_title() . ' — ' . $brandName : $brandName;
$bodyClass = $bodyClass ?? 'auth-body';
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <style>:root{--primary: <?= e($primaryColor) ?>;}</style>
</head>
<body class="<?= e($bodyClass) ?>">
    <?= $content ?>
    <div class="auth-footer">
        <?= e($brandName) ?> — نسخه <?= fa_num(app()->version()) ?>
    </div>
    <script src="<?= e(asset('js/app.js')) ?>" defer></script>
</body>
</html>
