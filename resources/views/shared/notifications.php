<?php page_title('اعلان‌ها'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">اعلان‌ها</h1>
        <p class="page-head__desc"><?= fa_num($unread) ?> اعلان خوانده‌نشده از <?= fa_num(count($notifications)) ?> مورد.</p>
    </div>
    <?php if ($unread > 0): ?>
        <div class="page-actions">
            <form method="post" action="<?= e(url('/notifications/read-all')) ?>">
                <?= csrf_field() ?>
                <button class="btn btn--outline btn--sm" type="submit"><?= icon('check', 'icon icon--sm') ?> همه خوانده شد</button>
            </form>
        </div>
    <?php endif; ?>
</div>

<div class="card">
    <?php if ($notifications === []): ?>
        <div class="empty"><?= icon('bell') ?><div>هنوز اعلانی ندارید.</div></div>
    <?php else: ?>
        <ul class="notifications">
            <?php foreach ($notifications as $notification): ?>
                <?php $isUnread = ($notification['read_at'] ?? null) === null; ?>
                <li class="notifications__item <?= $isUnread ? 'is-unread' : '' ?>">
                    <div>
                        <div class="notifications__title">
                            <?php if ($isUnread): ?><span class="notifications__dot" aria-hidden="true"></span><?php endif; ?>
                            <?= e($notification['title']) ?>
                        </div>
                        <?php if (!empty($notification['body'])): ?>
                            <div class="notifications__body"><?= nl2br(e($notification['body'])) ?></div>
                        <?php endif; ?>
                        <div class="notifications__meta">
                            <?= e(\App\Services\NotificationService::typeLabel((string) $notification['type'])) ?>
                            · <?= e(jdate($notification['created_at'])) ?>
                            <?php if (!$isUnread): ?> · خوانده‌شده<?php endif; ?>
                        </div>
                    </div>
                    <div class="row">
                        <?php if (!empty($notification['link'])): ?>
                            <a class="btn btn--outline btn--sm" href="<?= e(url($notification['link'])) ?>">مشاهده</a>
                        <?php endif; ?>
                        <?php if ($isUnread): ?>
                            <form method="post" action="<?= e(url('/notifications/' . $notification['id'] . '/read')) ?>">
                                <?= csrf_field() ?>
                                <button class="btn btn--ghost btn--sm" type="submit">خوانده شد</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
