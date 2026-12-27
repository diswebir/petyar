<?php
/** @var array<string,mixed> $appointment */
/** @var string $base */
/** @var bool $canManage */
/** @var array<string,mixed>|null $visit */
$status = (string) $appointment['status'];
$base = rtrim($base, '/');
$canManage = $canManage ?? true;
?>
<?php if (!$canManage): ?>
    <p class="muted text-small mb-0">شما اجازه تغییر وضعیت این نوبت را ندارید.</p>
<?php elseif ($status === 'pending'): ?>
    <div class="row">
        <form method="post" action="<?= e(url($base . '/status')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="status" value="confirmed">
            <button class="btn" type="submit"><?= icon('check', 'icon icon--sm') ?> تأیید نوبت</button>
        </form>
    </div>
    <div class="divider"></div>
    <form method="post" action="<?= e(url($base . '/status')) ?>" class="stack">
        <?= csrf_field() ?>
        <input type="hidden" name="status" value="rejected">
        <div class="field">
            <label for="reject_reason">دلیل رد نوبت</label>
            <input class="input" id="reject_reason" name="reason" required placeholder="مثلاً تکمیل ظرفیت">
        </div>
        <button class="btn btn--danger" type="submit">رد نوبت</button>
    </form>
<?php elseif ($status === 'confirmed'): ?>
    <div class="row">
        <form method="post" action="<?= e(url($base . '/status')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="status" value="in_progress">
            <button class="btn btn--outline" type="submit">شروع ویزیت</button>
        </form>
        <form method="post" action="<?= e(url($base . '/status')) ?>" data-confirm="عدم حضور بیمار ثبت شود؟">
            <?= csrf_field() ?>
            <input type="hidden" name="status" value="no_show">
            <button class="btn btn--ghost" type="submit">عدم حضور</button>
        </form>
    </div>
    <div class="divider"></div>
    <form method="post" action="<?= e(url($base . '/status')) ?>" class="stack">
        <?= csrf_field() ?>
        <input type="hidden" name="status" value="cancelled">
        <div class="field">
            <label for="cancel_reason">دلیل لغو</label>
            <input class="input" id="cancel_reason" name="reason" required placeholder="دلیل لغو نوبت">
        </div>
        <button class="btn btn--ghost" type="submit">لغو نوبت</button>
    </form>
<?php elseif ($status === 'in_progress'): ?>
    <?php if ($visit === null): ?>
        <div class="alert alert--info"><?= icon('info') ?><div>برای تکمیل نوبت، ابتدا فرم ثبت ویزیت را پر کنید.</div></div>
    <?php endif; ?>
    <form method="post" action="<?= e(url($base . '/status')) ?>" class="stack" data-confirm="لغو نوبت در حال انجام؟">
        <?= csrf_field() ?>
        <input type="hidden" name="status" value="cancelled">
        <div class="field">
            <label for="cancel_reason_ip">دلیل لغو</label>
            <input class="input" id="cancel_reason_ip" name="reason" required>
        </div>
        <button class="btn btn--ghost" type="submit">لغو نوبت</button>
    </form>
<?php else: ?>
    <p class="muted text-small mb-0">
        این نوبت در وضعیت «<?= e(appointment_status_label($status)) ?>» است و تغییر دیگری ندارد.
    </p>
<?php endif; ?>
