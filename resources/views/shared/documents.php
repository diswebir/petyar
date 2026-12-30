<?php
/**
 * @var array<int,array<string,mixed>> $documents
 * @var int    $petId
 * @var bool   $canUpload
 * @var string $uploadAction
 * @var string $downloadBase  e.g. /admin/documents
 * @var string|null $deleteBase e.g. /admin/documents/{id}/delete (null = read only)
 * @var string $returnTo
 */
$petId = (int) ($petId ?? 0);
$canUpload = $canUpload ?? false;
$deleteBase = $deleteBase ?? null;
$returnTo = $returnTo ?? '';
$formatSize = static function (int $bytes): string {
    if ($bytes >= 1048576) {
        return fa_num(number_format($bytes / 1048576, 1)) . ' مگابایت';
    }

    return fa_num(number_format(max(1, $bytes) / 1024, 0)) . ' کیلوبایت';
};
?>
<div class="card">
    <div class="card__head">
        <h2 class="card__title">مدارک پزشکی</h2>
        <span class="badge badge--accent"><?= fa_num(count($documents)) ?> فایل</span>
    </div>

    <?php if ($canUpload): ?>
        <form method="post" action="<?= e(url($uploadAction)) ?>" enctype="multipart/form-data" class="stack mb-2">
            <?= csrf_field() ?>
            <input type="hidden" name="return_to" value="<?= e($returnTo) ?>">
            <div class="form-grid">
                <div class="field">
                    <label for="doc_title_<?= (int) $petId ?>">عنوان مدرک</label>
                    <input class="input" id="doc_title_<?= (int) $petId ?>" name="title" placeholder="مثلاً آزمایش خون" maxlength="150">
                </div>
                <div class="field">
                    <label for="doc_category_<?= (int) $petId ?>">دسته</label>
                    <select class="select" id="doc_category_<?= (int) $petId ?>" name="category">
                        <?php foreach (\App\Services\DocumentService::CATEGORIES as $category): ?>
                            <option value="<?= e($category) ?>"><?= e(\App\Services\DocumentService::categoryLabel($category)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field field--full">
                    <label for="doc_file_<?= (int) $petId ?>">فایل (PDF، JPG، PNG یا WEBP — حداکثر <?= fa_num(4) ?> مگابایت)</label>
                    <input class="input" id="doc_file_<?= (int) $petId ?>" type="file" name="document" accept=".pdf,.jpg,.jpeg,.png,.webp" required>
                </div>
            </div>
            <button class="btn btn--outline btn--sm" type="submit"><?= icon('plus', 'icon icon--sm') ?> بارگذاری مدرک</button>
        </form>
    <?php endif; ?>

    <?php if ($documents === []): ?>
        <p class="muted text-small mb-0">هنوز مدرکی برای این حیوان ثبت نشده است.</p>
    <?php else: ?>
        <ul class="list">
            <?php foreach ($documents as $document): ?>
                <li>
                    <div>
                        <strong><?= e($document['title']) ?></strong>
                        <span class="cell-sub">
                            <?= e(\App\Services\DocumentService::categoryLabel((string) $document['category'])) ?>
                            · <?= $formatSize((int) $document['size_bytes']) ?>
                            · <?= e(jdate($document['created_at'])) ?>
                            <?php if (!empty($document['uploaded_by_name'])): ?>
                                · <?= e($document['uploaded_by_name']) ?>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="row">
                        <a class="btn btn--ghost btn--sm" href="<?= e(url($downloadBase . '/' . $document['id'] . '/download')) ?>">
                            <?= icon('download', 'icon icon--sm') ?> دانلود
                        </a>
                        <?php if ($deleteBase !== null && $canUpload): ?>
                            <form method="post" action="<?= e(url(str_replace('{id}', (string) $document['id'], $deleteBase))) ?>" data-confirm="این مدرک حذف شود؟">
                                <?= csrf_field() ?>
                                <input type="hidden" name="return_to" value="<?= e($returnTo) ?>">
                                <button class="btn btn--ghost btn--sm" type="submit"><?= icon('trash', 'icon icon--sm') ?></button>
                            </form>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
