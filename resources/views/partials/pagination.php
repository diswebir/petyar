<?php
/** @var int $page */
/** @var int $pages */
$query = $_GET;
$buildUrl = static function (int $target) use ($query): string {
    $query['page'] = $target;

    return url(ltrim(current_path(), '/')) . '?' . http_build_query($query);
};
?>
<?php if ($pages > 1): ?>
    <nav class="pagination" aria-label="صفحه‌بندی">
        <?php if ($page > 1): ?>
            <a href="<?= e($buildUrl($page - 1)) ?>">قبلی</a>
        <?php endif; ?>
        <?php for ($i = max(1, $page - 2); $i <= min($pages, $page + 2); $i++): ?>
            <?php if ($i === $page): ?>
                <span class="is-current"><?= fa_num($i) ?></span>
            <?php else: ?>
                <a href="<?= e($buildUrl($i)) ?>"><?= fa_num($i) ?></a>
            <?php endif; ?>
        <?php endfor; ?>
        <?php if ($page < $pages): ?>
            <a href="<?= e($buildUrl($page + 1)) ?>">بعدی</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
