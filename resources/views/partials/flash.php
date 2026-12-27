<?php
$flashItems = flashes();
$iconMap = [
    'success' => 'check-circle',
    'error' => 'alert',
    'warning' => 'alert',
    'info' => 'info',
];
?>
<div class="flashes">
    <?php foreach ($flashItems as $type => $message): ?>
        <div class="alert alert--<?= e($type) ?>" role="status">
            <?= icon($iconMap[$type] ?? 'info') ?>
            <div><?= e($message) ?></div>
        </div>
    <?php endforeach; ?>
</div>
