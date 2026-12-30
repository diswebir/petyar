<?php
namespace App\Modules\Core\Services;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Doctor;
use App\Models\Pet;
use App\Models\User;
use App\Modules\Core\Models\UploadedFileRecord;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class PrivateStorageService
{
    /** extension => allowed real MIME types (finfo-detected, never client-supplied). */
    public const ALLOWED = [
        'pdf' => ['application/pdf'],
        'jpg' => ['image/jpeg'], 'jpeg' => ['image/jpeg'],
        'png' => ['image/png'],
        'webp' => ['image/webp'],
        'txt' => ['text/plain'],
        'csv' => ['text/plain', 'text/csv'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
        'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip'],
    ];
    public const CATEGORIES = ['pet_avatar','passport','insurance','medical','other'];
    private const DANGEROUS = ['php','phtml','phar','exe','sh','bat','js','html','htm','svg','xml'];

    public function store(UploadedFile $file, User $uploadedBy, string $category = 'other', ?string $ownerType = null, ?int $ownerId = null): UploadedFileRecord
    {
        if (!$file->isValid()) throw ValidationException::withMessages(['file' => 'آپلود فایل ناموفق بود.']);
        $maxKb = (int) config('petyar.private_upload_max_kb', 10240);
        if ($file->getSize() > $maxKb * 1024) {
            throw ValidationException::withMessages(['file' => 'حجم فایل بیشتر از سقف مجاز (' . $maxKb . ' کیلوبایت) است.']);
        }
        $original = $this->sanitizeName($file->getClientOriginalName());
        $parts = explode('.', $original);
        if (count($parts) > 2) {
            foreach (array_slice($parts, 1, -1) as $middle) {
                if (in_array(strtolower($middle), self::DANGEROUS, true)) {
                    throw ValidationException::withMessages(['file' => 'نام فایل شامل پسوند خطرناک است.']);
                }
            }
        }
        $ext = strtolower((string) $file->getClientOriginalExtension());
        if (!isset(self::ALLOWED[$ext])) {
            throw ValidationException::withMessages(['file' => 'نوع فایل مجاز نیست. پسوندهای مجاز: ' . implode('، ', array_keys(self::ALLOWED))]);
        }
        $realPath = (string) $file->getRealPath();
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($realPath);
        if (!in_array($mime, self::ALLOWED[$ext], true)) {
            throw ValidationException::withMessages(['file' => 'محتوای واقعی فایل با پسوند آن مطابقت ندارد و رد شد.']);
        }
        $category = in_array($category, self::CATEGORIES, true) ? $category : 'other';
        $uuid = (string) Str::uuid();
        $relative = $category . '/' . now()->format('Y') . '/' . now()->format('m') . '/' . $uuid . '.' . $ext;
        $checksum = (string) hash_file('sha256', $realPath);
        Storage::disk('private')->putFileAs(dirname($relative), $file, basename($relative));
        return UploadedFileRecord::create([
            'uuid' => $uuid, 'disk' => 'private', 'relative_path' => $relative,
            'original_name' => $original, 'mime_type' => $mime, 'extension' => $ext,
            'size_bytes' => (int) $file->getSize(), 'checksum_sha256' => $checksum,
            'category' => $category, 'owner_type' => $ownerType,
            'owner_id' => ($ownerType && $ownerId) ? $ownerId : null,
            'uploaded_by' => $uploadedBy->id,
        ]);
    }
    public function downloadResponse(UploadedFileRecord $record)
    {
        return Storage::disk($record->disk ?: 'private')->download($record->relative_path, $record->original_name, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
    public function canDownload(User $user, UploadedFileRecord $record): bool
    {
        if ($user->hasRole('admin')) return true;
        if ((int) $record->uploaded_by === (int) $user->id) return true;
        return $this->canAccessOwner($user, $record->owner_type, $record->owner_id);
    }
    public function canAccessOwner(User $user, ?string $ownerType, ?int $ownerId): bool
    {
        if (!$ownerType || !$ownerId) return false;
        if ($ownerType === 'pet') {
            $pet = Pet::find($ownerId);
            if (!$pet) return false;
            if ((int) ($pet->customer?->user_id ?? 0) === (int) $user->id) return true;
            $doctor = Doctor::where('user_id', $user->id)->first();
            if (!$doctor) return false;
            if ((int) ($pet->customer?->preferred_doctor_id ?? 0) === (int) $doctor->id) return true;
            return Appointment::where('doctor_id', $doctor->id)->where('pet_id', $pet->id)->exists();
        }
        if ($ownerType === 'customer') {
            $customer = Customer::find($ownerId);
            return $customer && (int) $customer->user_id === (int) $user->id;
        }
        if ($ownerType === 'doctor') {
            $doctor = Doctor::find($ownerId);
            return $doctor && (int) $doctor->user_id === (int) $user->id;
        }
        return false;
    }
    private function sanitizeName(string $name): string
    {
        $name = basename(str_replace('\\', '/', $name));
        $name = preg_replace('/[^\pL\pN._\- ]+/u', '_', $name) ?? 'file';
        return mb_substr(trim($name) ?: 'file', 0, 200);
    }
}
