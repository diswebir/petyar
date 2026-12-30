<?php
namespace App\Modules\Settings\Services;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
/**
 * Public branding uploads into public/branding/ (no symlink on cPanel).
 * Only png/jpg/webp (+ ico for favicon); SVG is rejected outright (stored-XSS).
 * Real MIME is verified with finfo, never the client-supplied type.
 */
class BrandingAssetService
{
    public const KINDS = [
        'logo' => ['key' => 'white_label.logo_path', 'exts' => ['png', 'jpg', 'jpeg', 'webp'], 'max_kb' => 2048],
        'favicon' => ['key' => 'white_label.favicon_path', 'exts' => ['png', 'ico'], 'max_kb' => 256],
        'login_background' => ['key' => 'white_label.login_background_path', 'exts' => ['jpg', 'jpeg', 'png', 'webp'], 'max_kb' => 2048],
    ];
    private const MIME_BY_EXT = [
        'png' => ['image/png'],
        'jpg' => ['image/jpeg'], 'jpeg' => ['image/jpeg'],
        'webp' => ['image/webp'],
        'ico' => ['image/x-icon', 'image/vnd.microsoft.icon', 'application/octet-stream'],
    ];

    public function __construct(private SettingsRepository $settings) {}

    /** @return string relative path like branding/logo-ab12cd.png */
    public function store(UploadedFile $file, string $kind): string
    {
        if (!isset(self::KINDS[$kind])) {
            throw ValidationException::withMessages(['file' => 'گونه فایل برندینگ نامعتبر است.']);
        }
        $cfg = self::KINDS[$kind];
        if (!$file->isValid()) {
            throw ValidationException::withMessages(['file' => 'آپلود فایل ناموفق بود.']);
        }
        $ext = strtolower((string) $file->getClientOriginalExtension());
        if ($ext === 'svg' || !in_array($ext, $cfg['exts'], true)) {
            throw ValidationException::withMessages(['file' => 'فقط فایل‌های تصویری مجاز قابل بارگذاری است (SVG به دلیل خطر XSS رد می‌شود).']);
        }
        if ($file->getSize() > $cfg['max_kb'] * 1024) {
            throw ValidationException::withMessages(['file' => 'حجم فایل بیشتر از سقف مجاز است.']);
        }
        $realPath = (string) $file->getRealPath();
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($realPath);
        if (!in_array($mime, self::MIME_BY_EXT[$ext] ?? [], true)) {
            throw ValidationException::withMessages(['file' => 'محتوای واقعی فایل با پسوند آن مطابقت ندارد و رد شد.']);
        }
        $dir = public_path('branding');
        File::ensureDirectoryExists($dir);
        $name = $kind . '-' . Str::random(10) . '.' . $ext;
        $file->move($dir, $name);
        $relative = 'branding/' . $name;

        $key = $cfg['key'];
        $old = $this->settings->get($key);
        $this->settings->set($key, $relative);
        if (is_string($old) && $old !== '' && $old !== $relative) {
            $oldAbs = public_path(ltrim($old, '/'));
            if (File::exists($oldAbs) && str_starts_with($oldAbs, $dir)) {
                File::delete($oldAbs);
            }
        }
        return $relative;
    }
}
