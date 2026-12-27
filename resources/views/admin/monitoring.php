<?php page_title('گزارش فعالیت'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">گزارش فعالیت و ممیزی</h1>
        <p class="page-head__desc"><?= fa_num($total) ?> رویداد ثبت شده · <?= fa_num($failedLogins) ?> ورود ناموفق در ۲۴ ساعت گذشته</p>
    </div>
</div>

<div class="card">
    <form class="search-form mb-2" method="get" action="<?= e(url('/admin/activity')) ?>">
        <select class="select" name="channel">
            <option value="">همه کانال‌ها</option>
            <?php foreach ($channels as $item): ?>
                <option value="<?= e($item) ?>" <?= $channel === $item ? 'selected' : '' ?>><?= e($item) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn--outline" type="submit"><?= icon('search', 'icon icon--sm') ?> فیلتر</button>
    </form>

    <?php if ($logs === []): ?>
        <div class="empty"><?= icon('activity') ?><div>رویدادی ثبت نشده است.</div></div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>زمان</th><th>کاربر</th><th>کانال</th><th>عملیات</th><th>توضیح</th></tr></thead>
                <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td class="nowrap"><?= e(jdatetime($log['created_at'])) ?></td>
                        <td><?= e($log['user_name'] ?? 'سیستم') ?></td>
                        <td><span class="badge badge--muted"><?= e($log['channel']) ?></span></td>
                        <td dir="ltr" class="text-small"><?= e($log['action']) ?></td>
                        <td><?= e($log['description'] ?? '—') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
        $pages = $pages;
        include app()->path('resources/views/partials/pagination.php');
        ?>
    <?php endif; ?>
</div>
