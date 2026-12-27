<?php $bodyClass = 'auth-body'; ?>
<div class="auth-card">
    <div class="auth-brand">
        <div class="auth-brand__mark"><?= icon('stethoscope') ?></div>
        <div>
            <h1 class="auth-title"><?= e($clinicName ?? 'کلینیک دامپزشکی') ?></h1>
            <p class="auth-sub">ورود به سامانه مدیریت <?= e($brandName ?? 'پتیار') ?></p>
        </div>
    </div>

    <?php include app()->path('resources/views/partials/flash.php'); ?>

    <?php if (!empty($installedNow)): ?>
        <div class="alert alert--success">
            <?= icon('check-circle') ?>
            <div>نصب با موفقیت انجام شد. حالا با حساب مدیر وارد شوید.</div>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('/login')) ?>" class="stack" novalidate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="identifier">شماره موبایل یا نام کاربری</label>
            <input class="input" id="identifier" name="identifier" inputmode="tel" autocomplete="username"
                   value="<?= e((string) old('identifier')) ?>" required autofocus>
        </div>
        <div class="field">
            <label for="password">رمز عبور</label>
            <input class="input" id="password" name="password" type="password" autocomplete="current-password" required>
        </div>
        <button class="btn btn--block" type="submit"><?= icon('login') ?> ورود به سامانه</button>
    </form>

    <p class="muted text-small mt-2 mb-0" style="text-align:center">
        این سامانه کاملاً خصوصی است و امکان ثبت‌نام آزاد ندارد.
    </p>
</div>
