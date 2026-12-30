<?php
namespace App\Modules\Core\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Modules\Core\Models\UploadedFileRecord;
use App\Modules\Core\Services\PrivateStorageService;
use Illuminate\Http\Request;
class PrivateFileController extends Controller
{
    public function store(Request $request, PrivateStorageService $storage)
    {
        $data = $request->validate([
            'file' => ['required', 'file'],
            'category' => ['nullable', 'in:' . implode(',', PrivateStorageService::CATEGORIES)],
            'owner_type' => ['nullable', 'in:pet,customer,doctor'],
            'owner_id' => ['nullable', 'integer'],
        ]);
        $ownerType = $data['owner_type'] ?? null;
        $ownerId = isset($data['owner_id']) ? (int) $data['owner_id'] : null;
        if ($ownerType && $ownerId) {
            $allowed = $request->user()->hasRole('admin') || $storage->canAccessOwner($request->user(), $ownerType, $ownerId);
            abort_unless($allowed, 403, 'دسترسی به مالک انتخاب‌شده مجاز نیست.');
        }
        $record = $storage->store($request->file('file'), $request->user(), $data['category'] ?? 'other', $ownerType, $ownerId);
        \App\Services\AuditService::log('file.uploaded', $record, $record->original_name);
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json(['id' => $record->id, 'uuid' => $record->uuid, 'original_name' => $record->original_name, 'download_url' => $record->downloadUrl()], 201);
        }
        return back()->with('success', 'فایل با موفقیت بارگذاری شد.');
    }
    public function download(Request $request, UploadedFileRecord $uploadedFile, PrivateStorageService $storage)
    {
        abort_unless($storage->canDownload($request->user(), $uploadedFile), 404);
        \App\Services\AuditService::log('file.downloaded', $uploadedFile);
        return $storage->downloadResponse($uploadedFile);
    }
}
