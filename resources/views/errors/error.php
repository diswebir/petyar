<div class="auth-card error-page">
    <div class="error-page__code"><?= fa_num($status) ?></div>
    <h1 class="mt-2"><?= e($message !== '' ? $message : 'خطا') ?></h1>
    <p class="muted">اگر این خطا تکرار شد با مدیر سامانه تماس بگیرید.</p>
    <div class="row mt-2" style="justify-content:center">
        <a class="btn btn--outline" href="<?= e(url('/')) ?>"><?= icon('home', 'icon icon--sm') ?> بازگشت به صفحه اصلی</a>
    </div>
</div>
