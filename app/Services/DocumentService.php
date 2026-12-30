<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\App;
use RuntimeException;

/**
 * Private medical documents (lab results, imaging, consent forms).
 *
 * Files are stored under storage/documents (outside public_html) with a random
 * file name and are only served through an authenticated, ownership-checked
 * controller action.
 */
final class DocumentService
{
    /** extension => mime type */
    public const ALLOWED_TYPES = [
        'pdf' => 'application/pdf',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
    ];

    public const CATEGORIES = ['lab', 'imaging', 'prescription', 'consent', 'other'];

    public function __construct(private readonly App $app)
    {
    }

    public function directory(): string
    {
        return $this->app->path('storage/documents');
    }

    /**
     * @param array{name?:string,type?:string,tmp_name?:string,error?:int,size?:int} $file
     * @return array<string,mixed>
     */
    public function store(int $petId, array $file, string $title, string $category, ?int $visitId, ?int $userId): array
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException('بارگذاری فایل انجام نشد. لطفاً فایل دیگری انتخاب کنید.');
        }

        $maxKb = max(1, (int) $this->app->config('uploads.max_size_kb', 4096));
        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > $maxKb * 1024) {
            throw new RuntimeException('حجم فایل باید بین ۱ کیلوبایت و ' . $maxKb . ' کیلوبایت باشد.');
        }

        $originalName = basename(str_replace('\\', '/', (string) ($file['name'] ?? 'document')));
        $extension = strtolower((string) pathinfo($originalName, PATHINFO_EXTENSION));

        if (!array_key_exists($extension, self::ALLOWED_TYPES)) {
            throw new RuntimeException('فرمت فایل مجاز نیست. فقط PDF، JPG، PNG و WEBP پذیرفته می‌شود.');
        }

        $tmp = (string) ($file['tmp_name'] ?? '');
        if ($tmp === '' || !is_file($tmp)) {
            throw new RuntimeException('فایل انتخاب‌شده قابل خواندن نیست.');
        }

        if (!in_array($category, self::CATEGORIES, true)) {
            $category = 'other';
        }

        $title = trim($title);
        if ($title === '') {
            $title = 'مدرک پزشکی';
        }
        $title = mb_substr($title, 0, 150);

        $storedName = bin2hex(random_bytes(16)) . '.' . $extension;
        $destination = $this->directory() . '/' . $storedName;

        if (!is_dir($this->directory())) {
            @mkdir($this->directory(), 0750, true);
        }

        $moved = is_uploaded_file($tmp) ? move_uploaded_file($tmp, $destination) : @copy($tmp, $destination);

        if ($moved === false || !is_file($destination)) {
            throw new RuntimeException('ذخیره فایل روی سرور ممکن نشد. دسترسی پوشه storage را بررسی کنید.');
        }

        @chmod($destination, 0640);

        $db = $this->app->db();
        $now = gmdate('Y-m-d H:i:s');

        try {
            $id = $db->insert('pet_documents', [
                'pet_id' => $petId,
                'visit_id' => $visitId,
                'uploaded_by' => $userId,
                'title' => $title,
                'original_name' => mb_substr($originalName, 0, 190),
                'stored_name' => $storedName,
                'mime' => self::ALLOWED_TYPES[$extension],
                'size_bytes' => $size,
                'category' => $category,
                'created_at' => $now,
            ]);
        } catch (\Throwable $e) {
            @unlink($destination);

            throw new RuntimeException('ثبت مدرک در پایگاه داده انجام نشد.', 0, $e);
        }

        (new ActivityLogger($db))->log(
            $userId,
            'medical_records',
            'document.uploaded',
            'pet',
            $petId,
            'بارگذاری مدرک «' . $title . '»'
        );

        /** @var array<string,mixed> $row */
        $row = $db->first('SELECT * FROM pet_documents WHERE id = ?', [$id]);

        return $row;
    }

    /** @return array<int,array<string,mixed>> */
    public function forPet(int $petId): array
    {
        return $this->app->db()->select(
            'SELECT d.*, u.full_name AS uploaded_by_name
             FROM pet_documents d
             LEFT JOIN users u ON u.id = d.uploaded_by
             WHERE d.pet_id = ?
             ORDER BY d.created_at DESC, d.id DESC',
            [$petId]
        );
    }

    /** @return array<string,mixed>|null */
    public function find(int $documentId): ?array
    {
        return $this->app->db()->first(
            'SELECT d.*, p.name AS pet_name, p.customer_id
             FROM pet_documents d
             INNER JOIN pets p ON p.id = d.pet_id
             WHERE d.id = ?',
            [$documentId]
        );
    }

    /** @param array<string,mixed> $document */
    public function path(array $document): string
    {
        return $this->directory() . '/' . basename((string) $document['stored_name']);
    }

    /** @param array<string,mixed> $document */
    public function delete(array $document, ?int $userId = null): void
    {
        $path = $this->path($document);
        if (is_file($path)) {
            @unlink($path);
        }

        $this->app->db()->delete('pet_documents', ['id' => (int) $document['id']]);

        (new ActivityLogger($this->app->db()))->log(
            $userId,
            'medical_records',
            'document.deleted',
            'pet',
            (int) $document['pet_id'],
            'حذف مدرک «' . $document['title'] . '»'
        );
    }

    public static function categoryLabel(string $category): string
    {
        return match ($category) {
            'lab' => 'آزمایش',
            'imaging' => 'تصویربرداری',
            'prescription' => 'نسخه',
            'consent' => 'رضایت‌نامه',
            default => 'سایر',
        };
    }
}
