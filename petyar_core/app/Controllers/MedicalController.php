<?php
namespace App\Controllers;

use App\Models\PetModel;
use App\Models\MedicalModel;
use App\Models\UserModel;

class MedicalController
{
    private function assertCanViewPet(array $pet): void
    {
        $u = current_user();
        if (!$u) throw new \HttpForbidden('دسترسی ندارید.');
        if ($u['role_name'] === 'admin') return;
        if ($u['role_name'] === 'customer' && (int)$pet['owner_user_id'] === (int)$u['id']) return;
        if ($u['role_name'] === 'doctor') {
            $s = db()->prepare(
                "SELECT COUNT(*) c FROM pets p WHERE p.id=? AND (p.assigned_doctor_id=?
                 OR EXISTS (SELECT 1 FROM users uu WHERE uu.id=p.owner_user_id AND uu.assigned_doctor_id=?)
                 OR EXISTS (SELECT 1 FROM appointments a WHERE a.pet_id=p.id AND a.doctor_user_id=?))"
            );
            $s->execute([(int)$pet['id'], (int)$u['id'], (int)$u['id'], (int)$u['id']]);
            if ((int)$s->fetch()['c'] > 0) return;
        }
        throw new \HttpForbidden('دسترسی ندارید.');
    }

    private function assertCanWriteMedical(array $pet): void
    {
        require_perm('medical.create');
        $this->assertCanViewPet($pet);
        if (current_role() === 'customer') throw new \HttpForbidden('مشتری مجاز به ثبت ویزیت نیست.');
    }

    public function storeVisit(string $id): void
    {
        $petId = (int)$id;
        $pet = (new PetModel(db()))->find($petId);
        if (!$pet) throw new \HttpNotFound('حیوان یافت نشد.');
        $this->assertCanWriteMedical($pet);
        $u = current_user();

        $doctorId = $u['role_name'] === 'doctor' ? (int)$u['id'] : (int)post('doctor_id');
        $doctor = $doctorId ? (new UserModel(db()))->findById($doctorId) : null;
        if (!$doctor || $doctor['role_name'] !== 'doctor') {
            fail_with('پزشک ویزیت را انتخاب کنید.', '/admin/pets/' . $petId);
        }

        $gregDate = \Jalali::parseInput(post('visit_date_jalali') ?: \Jalali::toInputValue(today_local_date()));
        if ($gregDate === null) fail_with('تاریخ ویزیت معتبر نیست.', '/admin/pets/' . $petId);
        $time = post('visit_time', date('H:i'));
        if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', normalize_digits($time))) $time = date('H:i');
        $visitedLocal = $gregDate . ' ' . normalize_digits($time) . ':00';
        $visitedUtc = local_to_utc($visitedLocal);

        $chief = post('chief_complaint'); $diagnosis = post('diagnosis'); $treatment = post('treatment');
        if ($chief === '' && $diagnosis === '' && $treatment === '') {
            fail_with('حداقل یکی از موارد شرح‌حال، تشخیص یا درمان را وارد کنید.', '/admin/pets/' . $petId);
        }

        $pdo = db();
        $visitId = null;
        $pdo->beginTransaction();
        try {
            $visitId = (new MedicalModel($pdo))->addVisit([
                'pet_id' => $petId, 'doctor_user_id' => $doctorId, 'visited_at' => $visitedUtc,
                'chief_complaint' => $chief ?: null, 'diagnosis' => $diagnosis ?: null,
                'treatment' => $treatment ?: null, 'notes' => post('notes') ?: null,
                'created_by' => (int)$u['id'],
            ]);
            // A recorded visit means the pet is no longer "unvisited".
            $now = \Database::isMysql($pdo) ? "NOW()" : "datetime('now')";
            $pdo->prepare("UPDATE pets SET status='visited', updated_at=$now WHERE id=?")->execute([$petId]);
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            fail_with('خطا در ثبت ویزیت: ' . $e->getMessage(), '/admin/pets/' . $petId);
        }
        audit_log('medical_visit_created', 'pet', $petId, 'ثبت ویزیت پزشکی');
        success_with('ویزیت پزشکی ثبت شد.', '/admin/pets/' . $petId);
    }

    public function storeDocument(string $id): void
    {
        $petId = (int)$id;
        $pet = (new PetModel(db()))->find($petId);
        if (!$pet) throw new \HttpNotFound('حیوان یافت نشد.');
        $this->assertCanWriteMedical($pet);

        if (empty($_FILES['document']) || ($_FILES['document']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            fail_with('فایل مدرک انتخاب نشده یا آپلود ناموفق بود.', '/admin/pets/' . $petId);
        }
        $f = $_FILES['document'];
        if (($f['size'] ?? 0) > 5 * 1024 * 1024) fail_with('حجم فایل بیش از ۵ مگابایت است.', '/admin/pets/' . $petId);
        $mime = function_exists('mime_content_type') ? (mime_content_type($f['tmp_name']) ?: '') : '';
        $allowed = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($allowed[$mime])) fail_with('فرمت فایل مجاز نیست (فقط PDF، JPG، PNG، WebP).', '/admin/pets/' . $petId);

        $dir = PETYAR_CORE . '/storage/private/medical/' . $petId;
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) {
            fail_with('ذخیره فایل ممکن نشد.', '/admin/pets/' . $petId);
        }
        $visitId = post('visit_id') === '' ? null : (int)post('visit_id');
        $docId = (new MedicalModel(db()))->addDocument([
            'pet_id' => $petId, 'visit_id' => $visitId,
            'title' => post('title') ?: null,
            'file_path' => 'medical/' . $petId . '/' . $name,
            'mime_type' => $mime, 'file_size' => (int)$f['size'],
            'uploaded_by' => current_user_id(),
        ]);
        audit_log('medical_document_uploaded', 'pet', $petId, 'آپلود مدرک پزشکی #' . $docId);
        success_with('مدرک پزشکی ثبت شد.', '/admin/pets/' . $petId);
    }

    public function download(string $id, string $docId): void
    {
        $pet = (new PetModel(db()))->find((int)$id);
        if (!$pet) throw new \HttpNotFound('یافت نشد.');
        $this->assertCanViewPet($pet);
        require_perm('medical.view');
        $doc = (new MedicalModel(db()))->findDocument((int)$docId);
        if (!$doc || (int)$doc['pet_id'] !== (int)$id) throw new \HttpNotFound('مدرک یافت نشد.');
        $file = PETYAR_CORE . '/storage/private/' . $doc['file_path'];
        if (!is_file($file)) throw new \HttpNotFound('فایل یافت نشد.');
        $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', (string)($doc['title'] ?: basename($file)));
        header('Content-Type: ' . ($doc['mime_type'] ?: 'application/octet-stream'));
        header('Content-Disposition: attachment; filename="' . $safeName . '"');
        header('Content-Length: ' . filesize($file));
        header('Cache-Control: private, no-store');
        readfile($file);
        exit;
    }
}
