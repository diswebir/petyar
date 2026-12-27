<?php
declare(strict_types=1);

namespace App\Modules\Shared;

use App\Core\Controller;
use App\Core\FileService;
use App\Core\Response;

/** Private file download by UUID with ownership/permission checks. */
final class FileController extends Controller
{
    public function download(array $params): Response
    {
        $uuid = (string)($params['uuid'] ?? '');
        $service = new FileService($this->ctx->pdo, $this->ctx->corePath, $this->ctx->publicPath);
        $file = $service->findByUuid($uuid);
        if ($file === null) {
            return $this->abort(404, 'فایل یافت نشد.');
        }
        if (!$this->canAccess($file)) {
            return $this->abort(403, 'دسترسی به این فایل مجاز نیست.');
        }
        $path = $service->absolutePath($file);
        if (!is_file($path)) {
            return $this->abort(404, 'فایل روی دیسک یافت نشد.');
        }
        $body = file_get_contents($path);
        if ($body === false) {
            return $this->abort(404, 'خواندن فایل ممکن نشد.');
        }
        $disposition = $this->q('inline') === '1' ? 'inline' : 'attachment';
        $name = (string)$file['original_name'];
        $asciiName = preg_replace('/[^\x20-\x7E]/', '_', $name) ?? 'file';
        return (new Response(200, $body, [
            'Content-Type' => (string)$file['mime_type'],
            'Content-Length' => (string)strlen($body),
            'Content-Disposition' => $disposition . '; filename="' . $asciiName . '"; filename*=UTF-8\'\'' . rawurlencode($name),
            'X-Content-Type-Options' => 'nosniff',
        ]));
    }

    /** @param array<string,mixed> $file */
    private function canAccess(array $file): bool
    {
        $auth = $this->ctx->auth;
        if ($auth === null || !$auth->check()) {
            return false;
        }
        if ($auth->hasRole('admin')) {
            return true;
        }
        $category = (string)$file['category'];
        $ownerType = (string)($file['owner_type'] ?? '');
        $ownerId = $file['owner_id'] === null ? null : (int)$file['owner_id'];
        if ($category === 'pet_avatar' && $ownerType === 'pet' && $ownerId !== null) {
            return $this->canAccessPet($ownerId, $auth);
        }
        if ($ownerType === 'pet' && $ownerId !== null) {
            return $this->canAccessPet($ownerId, $auth);
        }
        if ($ownerType === 'doctor' && $ownerId !== null && $auth->hasRole('doctor')) {
            return $auth->doctorId() === $ownerId;
        }
        if ($ownerType === 'customer' && $ownerId !== null && $auth->hasRole('customer')) {
            return $auth->customerId() === $ownerId;
        }
        // Medical documents: doctor must be assigned to the pet's customer (or recorded the visit)
        if ($ownerType === 'visit' && $ownerId !== null && $auth->hasRole('doctor')) {
            $stmt = $this->ctx->pdo->prepare('SELECT doctor_id, pet_id FROM visits WHERE id = ?');
            $stmt->execute([$ownerId]);
            $visit = $stmt->fetch();
            if ($visit !== false) {
                if ((int)$visit['doctor_id'] === $auth->doctorId()) {
                    return true;
                }
                return $this->canAccessPet((int)$visit['pet_id'], $auth);
            }
        }
        return false;
    }

    private function canAccessPet(int $petId, \App\Core\Auth $auth): bool
    {
        $stmt = $this->ctx->pdo->prepare('SELECT customer_id FROM pets WHERE id = ? AND deleted_at IS NULL');
        $stmt->execute([$petId]);
        $customerId = $stmt->fetchColumn();
        if ($customerId === false) {
            return false;
        }
        if ($auth->hasRole('customer')) {
            return $auth->customerId() === (int)$customerId;
        }
        if ($auth->hasRole('doctor')) {
            $doctorId = $auth->doctorId();
            if ($doctorId === null) {
                return false;
            }
            $q = $this->ctx->pdo->prepare(
                'SELECT COUNT(*) FROM doctor_customer_assignments WHERE customer_id = ? AND doctor_id = ? AND is_active = 1'
            );
            $q->execute([(int)$customerId, $doctorId]);
            if ((int)$q->fetchColumn() > 0) {
                return true;
            }
            $q2 = $this->ctx->pdo->prepare(
                "SELECT COUNT(*) FROM appointments WHERE pet_id = ? AND doctor_id = ? AND status IN ('pending','confirmed','in_progress')"
            );
            $q2->execute([$petId, $doctorId]);
            return (int)$q2->fetchColumn() > 0;
        }
        return false;
    }
}
