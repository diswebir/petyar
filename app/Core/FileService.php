<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use RuntimeException;

/** Private/public file uploads (stored outside the web root, served via /files/{uuid}). */
final class FileService
{
    /** category => [extensions, maxBytes] */
    private const RULES = [
        'pet_avatar' => [['jpg', 'jpeg', 'png', 'webp'], 3 * 1024 * 1024],
        'medical' => [['jpg', 'jpeg', 'png', 'webp', 'pdf'], 5 * 1024 * 1024],
        'passport' => [['jpg', 'jpeg', 'png', 'webp', 'pdf'], 5 * 1024 * 1024],
        'insurance' => [['jpg', 'jpeg', 'png', 'webp', 'pdf'], 5 * 1024 * 1024],
        'document' => [['jpg', 'jpeg', 'png', 'webp', 'pdf'], 5 * 1024 * 1024],
        'branding' => [['png', 'jpg', 'jpeg', 'svg', 'webp', 'ico'], 2 * 1024 * 1024],
        'other' => [['jpg', 'jpeg', 'png', 'webp', 'pdf'], 5 * 1024 * 1024],
    ];

    private const MIME_BY_EXT = [
        'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
        'webp' => 'image/webp', 'pdf' => 'application/pdf', 'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
    ];

    public function __construct(private PDO $pdo, private string $corePath, private string $publicPath) {}

    /**
     * Store an uploaded file ($_FILES entry).
     * @param array<string,mixed> $file $_FILES[field]
     * @return array<string,mixed> uploaded_files row (without id added separately)
     */
    public function store(array $file, string $category, ?string $ownerType, ?int $ownerId, ?int $uploadedBy, bool $publicBranding = false): array
    {
        $rules = self::RULES[$category] ?? self::RULES['other'];
        [$allowedExt, $maxBytes] = $rules;
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('آپلود فایل انجام نشد.');
        }
        $size = (int)($file['size'] ?? 0);
        if ($size <= 0 || $size > $maxBytes) {
            throw new RuntimeException('حجم فایل بیش از حد مجاز است.');
        }
        $tmp = (string)($file['tmp_name'] ?? '');
        $original = (string)($file['name'] ?? 'file');
        $ext = strtolower((string)pathinfo($original, PATHINFO_EXTENSION));
        if ($ext === 'jpeg') {
            $ext = 'jpg';
        }
        if (!in_array($ext, $allowedExt, true)) {
            throw new RuntimeException('پسوند فایل مجاز نیست.');
        }
        $mime = $this->detectMime($tmp, $ext);
        $id = uuid();
        $relative = $category . '/' . $id . '.' . $ext;
        if ($publicBranding) {
            $dir = $this->publicPath . DIRECTORY_SEPARATOR . 'branding';
            $disk = 'public_branding';
        } else {
            $dir = $this->corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'private' . DIRECTORY_SEPARATOR . $category;
            $disk = 'private';
        }
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $dest = $dir . DIRECTORY_SEPARATOR . $id . '.' . $ext;
        if (!@rename($tmp, $dest) && !@copy($tmp, $dest)) {
            throw new RuntimeException('ذخیره فایل انجام نشد.');
        }
        @chmod($dest, 0644);
        $checksum = (string)hash_file('sha256', $dest);
        $safeName = mb_substr(preg_replace('/[^\pL\pN\._\- ]/u', '_', $original) ?? 'file', 0, 200);
        $stmt = $this->pdo->prepare(
            'INSERT INTO uploaded_files (uuid, disk, relative_path, original_name, mime_type, extension, size_bytes, checksum_sha256, category, owner_type, owner_id, uploaded_by, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$id, $disk, $relative, $safeName, $mime, $ext, $size, $checksum, $category, $ownerType, $ownerId, $uploadedBy, date('Y-m-d H:i:s')]);
        $rowId = (int)$this->pdo->lastInsertId();
        return [
            'id' => $rowId, 'uuid' => $id, 'disk' => $disk, 'relative_path' => $relative,
            'original_name' => $safeName, 'mime_type' => $mime, 'extension' => $ext,
            'size_bytes' => $size, 'checksum_sha256' => $checksum, 'category' => $category,
            'owner_type' => $ownerType, 'owner_id' => $ownerId, 'uploaded_by' => $uploadedBy,
        ];
    }

    private function detectMime(string $tmp, string $ext): string
    {
        if (extension_loaded('fileinfo') && $tmp !== '' && is_file($tmp)) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($tmp) ?: '';
            $allowed = array_values(self::MIME_BY_EXT);
            if (in_array($mime, $allowed, true)) {
                // SVG may be reported as text/plain by some finfo versions; accept by extension only for branding svg.
                return $mime;
            }
            if ($ext === 'svg' && str_contains($mime, 'svg')) {
                return 'image/svg+xml';
            }
            if ($mime !== '' && $ext !== 'pdf' && str_starts_with($mime, 'image/')) {
                return $mime;
            }
            if ($ext === 'pdf' && $mime === 'application/pdf') {
                return $mime;
            }
            // Fall through to extension-based mime for exotic finfo results, but reject obvious scripts.
            if (str_contains($mime, 'php') || str_contains($mime, 'x-executable')) {
                throw new RuntimeException('نوع فایل مجاز نیست.');
            }
        }
        return self::MIME_BY_EXT[$ext] ?? 'application/octet-stream';
    }

    /** @return array<string,mixed>|null */
    public function findByUuid(string $uuid): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM uploaded_files WHERE uuid = ? AND deleted_at IS NULL');
        $stmt->execute([$uuid]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function absolutePath(array $fileRow): string
    {
        $relative = str_replace('/', DIRECTORY_SEPARATOR, (string)$fileRow['relative_path']);
        if (($fileRow['disk'] ?? '') === 'public_branding') {
            // relative_path for branding is "{category}/{uuid}.{ext}"; files live in public/branding/
            return $this->publicPath . DIRECTORY_SEPARATOR . 'branding' . DIRECTORY_SEPARATOR . basename($relative);
        }
        return $this->corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'private'
            . DIRECTORY_SEPARATOR . $relative;
    }

    public function deletePhysical(array $fileRow): void
    {
        $path = $this->absolutePath($fileRow);
        if ($path !== '' && is_file($path)) {
            @unlink($path);
        }
    }
}
