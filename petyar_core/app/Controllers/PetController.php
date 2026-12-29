<?php
namespace App\Controllers;

use App\Models\PetModel;
use App\Models\UserModel;
use App\Models\MedicalModel;

class PetController
{
    private function pets(): PetModel { return new PetModel(db()); }

    private function canViewPet(array $pet): bool
    {
        $u = current_user();
        if (!$u) return false;
        if ($u['role_name'] === 'admin') return can_perm('pets.view');
        if ($u['role_name'] === 'customer') return (int)$pet['owner_user_id'] === (int)$u['id'];
        if ($u['role_name'] === 'doctor') {
            $s = db()->prepare(
                "SELECT COUNT(*) c FROM pets p
                 WHERE p.id=? AND (p.assigned_doctor_id=?
                   OR EXISTS (SELECT 1 FROM users uu WHERE uu.id=p.owner_user_id AND uu.assigned_doctor_id=?)
                   OR EXISTS (SELECT 1 FROM appointments a WHERE a.pet_id=p.id AND a.doctor_user_id=?))"
            );
            $s->execute([(int)$pet['id'], (int)$u['id'], (int)$u['id'], (int)$u['id']]);
            return (int)$s->fetch()['c'] > 0;
        }
        return false;
    }

    private function formData(): array
    {
        $pdo = db();
        return [
            'types' => $this->pets()->petTypes(),
            'breeds' => $this->pets()->petBreeds(),
            'doctors' => (new UserModel($pdo))->listAllDoctors(),
            'customers' => old('owner_user_id') ? $this->customerOptions() : (new UserModel($pdo))->listByRole('customer', '', 200),
        ];
    }

    private function customerOptions(): array
    {
        return (new UserModel(db()))->listByRole('customer', '', 200);
    }

    private function parseJalaliField(string $field, string $back = '/admin/pets/create'): ?string
    {
        $v = trim(post($field));
        if ($v === '') return null;
        $g = \Jalali::parseInput($v);
        if ($g === null) {
            fail_with('تاریخ واردشده معتبر نیست. قالب درست: ۱۴۰۵/۱۰/۰۶', $back);
        }
        return $g;
    }

    private function handlePhotoUpload(): ?string
    {
        if (empty($_FILES['photo']) || ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
        $f = $_FILES['photo'];
        if ($f['error'] !== UPLOAD_ERR_OK) throw new \RuntimeException('خطا در آپلود عکس حیوان.');
        if (($f['size'] ?? 0) > 5 * 1024 * 1024) throw new \RuntimeException('حجم عکس بیش از ۵ مگابایت است.');
        $info = @getimagesize($f['tmp_name']);
        if ($info === false) throw new \RuntimeException('فایل انتخاب‌شده تصویر معتبر نیست.');
        $extMap = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = $info['mime'] ?? '';
        if (!isset($extMap[$mime])) throw new \RuntimeException('فرمت تصویر مجاز نیست (فقط JPG، PNG، WebP).');
        $dir = PETYAR_CORE . '/storage/private/pets';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $name = bin2hex(random_bytes(16)) . '.' . $extMap[$mime];
        if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) throw new \RuntimeException('ذخیره عکس ممکن نشد.');
        return 'pets/' . $name;
    }

    private function collectPetFields(bool $admin): array
    {
        $back = $admin ? '/admin/pets/create' : '/customer/pets/create';
        $birth = $this->parseJalaliField('birth_date_jalali', $admin ? '/admin/pets/create' : '/customer/pets/create');
        $fields = [
            'name' => post('name'),
            'pet_type_id' => post('pet_type_id') === '' ? null : (int)post('pet_type_id'),
            'breed_id' => post('breed_id') === '' ? null : (int)post('breed_id'),
            'breed_custom' => post('breed_custom') ?: null,
            'gender' => in_array(post('gender'), ['male', 'female', 'unknown'], true) ? post('gender') : null,
            'birth_date' => $birth,
            'color' => post('color') ?: null,
            'weight_kg' => post('weight_kg') === '' ? null : (float)normalize_digits(post('weight_kg')),
        ];
        if ($fields['name'] === '') fail_with('نام حیوان الزامی است.', $back);
        if ($admin) {
            $expiry = null;
            if (trim(post('insurance_expiry_date_jalali')) !== '') {
                $expiry = \Jalali::parseInput(post('insurance_expiry_date_jalali'));
                if ($expiry === null) fail_with('تاریخ انقضای بیمه معتبر نیست.', $back);
            }
            $fields['insurance_company'] = post('insurance_company') ?: null;
            $fields['insurance_policy_no'] = post('insurance_policy_no') ?: null;
            $fields['insurance_expiry_date'] = $expiry;
            $fields['notes_admin'] = post('notes_admin') ?: null;
            $fields['status'] = in_array(post('status'), ['unvisited', 'visited'], true) ? post('status') : 'unvisited';
            $fields['assigned_doctor_id'] = post('assigned_doctor_id') === '' ? null : (int)post('assigned_doctor_id');
        }
        return $fields;
    }

    // ----- Admin -----
    public function indexAdmin(): void
    {
        require_role(['admin']); require_perm('pets.view');
        $q = get_param('q');
        view('pets/list', ['title' => 'حیوانات', 'pets' => $this->pets()->listAll($q), 'q' => $q, 'role' => 'admin']);
    }

    public function createAdmin(): void
    {
        require_role(['admin']); require_perm('pets.create');
        view('pets/pet_form', array_merge(['title' => 'حیوان جدید', 'item' => null, 'mode' => 'admin_create'], $this->formData()));
    }

    public function storeAdmin(): void
    {
        require_role(['admin']); require_perm('pets.create');
        $ownerId = (int)post('owner_user_id');
        $owner = $ownerId ? (new UserModel(db()))->findById($ownerId) : null;
        if (!$owner || $owner['role_name'] !== 'customer') fail_with('مشتری (صاحب حیوان) را انتخاب کنید.', '/admin/pets/create');
        $fields = $this->collectPetFields(true);
        $fields['owner_user_id'] = $ownerId;
        if (empty($fields['assigned_doctor_id'])) $fields['assigned_doctor_id'] = $owner['assigned_doctor_id'] ?? null;
        try {
            $photo = $this->handlePhotoUpload();
            if ($photo) $fields['photo_path'] = $photo;
            $id = $this->pets()->create($fields);
        } catch (\Throwable $e) {
            fail_with($e->getMessage(), '/admin/pets/create');
        }
        audit_log('pet_created', 'pet', $id, 'ثبت حیوان: ' . $fields['name']);
        success_with('حیوان جدید ثبت شد.', '/admin/pets/' . $id);
    }

    public function editAdmin(string $id): void
    {
        require_role(['admin']); require_perm('pets.edit');
        $pet = $this->pets()->findDetailed((int)$id);
        if (!$pet) throw new \HttpNotFound('حیوان یافت نشد.');
        view('pets/pet_form', array_merge(['title' => 'ویرایش حیوان', 'item' => $pet, 'mode' => 'admin_edit'], $this->formData()));
    }

    public function updateAdmin(string $id): void
    {
        require_role(['admin']); require_perm('pets.edit');
        $id = (int)$id;
        $pet = $this->pets()->find($id);
        if (!$pet) throw new \HttpNotFound('حیوان یافت نشد.');
        $fields = $this->collectPetFields(true);
        // collectPetFields failure redirect goes to create; acceptable, message preserved.
        $ownerId = (int)post('owner_user_id');
        if ($ownerId) $fields['owner_user_id'] = $ownerId;
        try {
            $photo = $this->handlePhotoUpload();
            if ($photo) $fields['photo_path'] = $photo;
            $this->pets()->update($id, $fields);
        } catch (\Throwable $e) {
            fail_with($e->getMessage(), '/admin/pets/' . $id . '/edit');
        }
        audit_log('pet_updated', 'pet', $id, 'ویرایش حیوان');
        success_with('تغییرات حیوان ذخیره شد.', '/admin/pets/' . $id);
    }

    // ----- Doctor / Customer lists -----
    public function indexDoctor(): void
    {
        $u = require_role(['doctor']); require_perm('pets.view');
        $q = get_param('q');
        view('pets/list', ['title' => 'حیوانات من', 'pets' => $this->pets()->listForDoctor((int)$u['id'], $q), 'q' => $q, 'role' => 'doctor']);
    }

    public function indexCustomer(): void
    {
        $u = require_role(['customer']); require_perm('pets.view');
        $q = get_param('q');
        view('pets/list', ['title' => 'حیوانات من', 'pets' => $this->pets()->listForOwner((int)$u['id'], $q), 'q' => $q, 'role' => 'customer']);
    }

    public function createCustomer(): void
    {
        $u = require_role(['customer']); require_perm('pets.create');
        $max = (int)setting('max_unvisited_pets', 3);
        if ($this->pets()->countUnvisitedByOwner((int)$u['id']) >= $max) {
            flash_set('error', 'سقف حیوانات ویزیت‌نشده شما (' . fa_digits((string)$max) . ') پر شده است. پس از اولین ویزیت می‌توانید حیوان جدید ثبت کنید.');
            redirect('/customer/pets');
        }
        view('pets/pet_form', array_merge(['title' => 'ثبت حیوان جدید', 'item' => null, 'mode' => 'customer_create'], $this->formData()));
    }

    public function storeCustomer(): void
    {
        $u = require_role(['customer']); require_perm('pets.create');
        $max = (int)setting('max_unvisited_pets', 3);
        if ($this->pets()->countUnvisitedByOwner((int)$u['id']) >= $max) {
            fail_with('سقف حیوانات ویزیت‌نشده پر شده است.', '/customer/pets');
        }
        $fields = $this->collectPetFields(false);
        $fields['owner_user_id'] = (int)$u['id'];
        // Assigned doctor defaults to the customer's assigned doctor.
        $owner = (new UserModel(db()))->findById((int)$u['id']);
        $fields['assigned_doctor_id'] = $owner['assigned_doctor_id'] ?? null;
        $fields['status'] = 'unvisited';
        try {
            $photo = $this->handlePhotoUpload();
            if ($photo) $fields['photo_path'] = $photo;
            $id = $this->pets()->create($fields);
        } catch (\Throwable $e) {
            fail_with($e->getMessage(), '/customer/pets/create');
        }
        audit_log('pet_created_by_customer', 'pet', $id, 'ثبت حیوان توسط مشتری: ' . $fields['name']);
        success_with('حیوان شما ثبت شد و در انتظار اولین ویزیت است.', '/customer/pets/' . $id);
    }

    public function editCustomer(string $id): void
    {
        $u = require_role(['customer']); require_perm('pets.edit');
        $pet = $this->pets()->findDetailed((int)$id);
        if (!$pet || !$this->canViewPet($pet)) throw new \HttpForbidden('دسترسی ندارید.');
        view('pets/pet_form', array_merge(['title' => 'ویرایش حیوان', 'item' => $pet, 'mode' => 'customer_edit'], $this->formData()));
    }

    public function updateCustomer(string $id): void
    {
        $u = require_role(['customer']); require_perm('pets.edit');
        $id = (int)$id;
        $pet = $this->pets()->find($id);
        if (!$pet || !$this->canViewPet($pet)) throw new \HttpForbidden('دسترسی ندارید.');
        $fields = $this->collectPetFields(false);
        try {
            $photo = $this->handlePhotoUpload();
            if ($photo) $fields['photo_path'] = $photo;
            $this->pets()->update($id, $fields);
        } catch (\Throwable $e) {
            fail_with($e->getMessage(), '/customer/pets/' . $id . '/edit');
        }
        audit_log('pet_updated_by_customer', 'pet', $id, 'ویرایش حیوان توسط مشتری');
        success_with('تغییرات ذخیره شد.', '/customer/pets/' . $id);
    }

    // ----- Shared show / photo -----
    public function show(string $id): void
    {
        require_auth(); require_perm('pets.view');
        $pet = $this->pets()->findDetailed((int)$id);
        if (!$pet) throw new \HttpNotFound('حیوان یافت نشد.');
        if (!$this->canViewPet($pet)) throw new \HttpForbidden('دسترسی ندارید.');
        $medical = new MedicalModel(db());
        $isDoctor = current_role() === 'doctor';
        $canAdd = can_perm('medical.create') && (current_role() === 'admin' || $isDoctor);
        view('pets/pet_view', [
            'title' => 'پرونده حیوان',
            'pet' => $pet,
            'visits' => $medical->visitsForPet((int)$id),
            'documents' => $medical->documentsForPet((int)$id),
            'canAddMedical' => $canAdd,
            'doctors' => $canAdd ? (new UserModel(db()))->listAllDoctors() : [],
        ]);
    }

    public function photo(string $id): void
    {
        require_auth();
        $pet = $this->pets()->find((int)$id);
        if (!$pet || !$this->canViewPet($pet) || empty($pet['photo_path'])) throw new \HttpNotFound('عکس یافت نشد.');
        $file = PETYAR_CORE . '/storage/private/' . $pet['photo_path'];
        if (!is_file($file)) throw new \HttpNotFound('عکس یافت نشد.');
        $mime = mime_content_type($file) ?: 'image/jpeg';
        header('Content-Type: ' . $mime);
        header('Cache-Control: private, max-age=300');
        readfile($file);
        exit;
    }
}
