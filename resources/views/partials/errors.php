<?php $formErrors = errors(); ?>
<?php if ($formErrors !== []): ?>
    <div class="alert alert--error" role="alert">
        <?= icon('alert') ?>
        <div>
            <strong>لطفاً موارد زیر را اصلاح کنید:</strong>
            <ul class="mb-0" style="margin:.3rem 0 0;padding-inline-start:1.1rem">
                <?php foreach ($formErrors as $message): ?>
                    <li><?= e($message) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>
