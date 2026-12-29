<?php
namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PetModel;

class AdminUsersController
{
    private function users(): UserModel { return new UserModel(db()); }

    private function doctorOptions(): array
    {
        return $this->users()->listAllDoctors();
    }

    private function validMobile(string $m): bool
    {
        return (bool)preg_match('/^(\+98|0)?9\d{9}$/', normalize_digits($m));
    }

    private function validPassword(string $p): bool
    {
        return strlen($p) >= 10 && preg_match('/[A-Za-z]/', $p) && preg_match('/\d/', normalize_digits($p));
    }

    // ---------- Customers ----------
    public function customers(): void
    {
        require_perm('customers.view');
        $q = get_param('q');
        view('admin/customers', ['title' => 'مشتریان', 'items' => $this->users()->listByRole('customer', $q), 'q' => $q]);
    }

    public function customerCreate(): void
    {
        require_perm('customers.create');
        view('admin/customer_form', ['title' => 'مشتری جدید', 'item' => null, 'doctors' => $this->doctorOptions(), 'mode' => 'create']);
    }

    public function customerStore(): void
    {
        require_perm('customers.create');
        $data = $this->collectUserData($this->users()->roleIdByName('customer'), true);
        if (isset($data['_error'])) fail_with($data['_error'], '/admin/customers/create');
        $id = $this->users()->create($data);
        audit_log('customer_created', 'user', $id, 'ایجاد مشتری: ' . $data['full_name']);
        success_with('مشتری جدید ثبت شد.', '/admin/customers/' . $id);
    }

    public function customerShow(string $id): void
    {
        require_perm('customers.view');
        $user = $this->users()->findById((int)$id);
        if (!$user || $user['role_name'] !== 'customer') throw new \HttpNotFound('مشتری یافت نشد.');
        $pets = (new PetModel(db()))->listForOwner((int)$id);
        $s = db()->prepare("SELECT a.*, d.full_name doctor_name, p.name pet_name FROM appointments a JOIN users d ON d.id=a.doctor_user_id JOIN pets p ON p.id=a.pet_id WHERE a.customer_user_id=? ORDER BY a.appointment_date DESC, a.starts_at DESC LIMIT 50");
        $s->execute([(int)$id]);
        view('admin/customer_view', ['title' => 'پروفایل مشتری', 'item' => $user, 'pets' => $pets, 'appointments' => $s->fetchAll()]);
    }

    public function customerEdit(string $id): void
    {
        require_perm('customers.edit');
        $user = $this->users()->findById((int)$id);
        if (!$user || $user['role_name'] !== 'customer') throw new \HttpNotFound('مشتری یافت نشد.');
        view('admin/customer_form', ['title' => 'ویرایش مشتری', 'item' => $user, 'doctors' => $this->doctorOptions(), 'mode' => 'edit']);
    }

    public function customerUpdate(string $id): void
    {
        require_perm('customers.edit');
        $id = (int)$id;
        $data = $this->collectUserData(null, false, $id);
        if (isset($data['_error'])) fail_with($data['_error'], '/admin/customers/' . $id . '/edit');
        $this->users()->update($id, $data);
        audit_log('customer_updated', 'user', $id, 'ویرایش مشتری');
        success_with('تغییرات مشتری ذخیره شد.', '/admin/customers/' . $id);
    }

    // ---------- Doctors ----------
    public function doctors(): void
    {
        require_perm('doctors.view');
        $q = get_param('q');
        $items = array_filter($this->users()->listAllDoctors(), function ($d) use ($q) {
            if ($q === '') return true;
            return stripos($d['full_name'], $q) !== false || stripos((string)$d['mobile'], $q) !== false;
        });
        view('admin/doctors', ['title' => 'پزشکان', 'items' => array_values($items), 'q' => $q]);
    }

    public function doctorCreate(): void
    {
        require_perm('doctors.create');
        view('admin/doctor_form', ['title' => 'پزشک جدید', 'item' => null, 'profile' => null, 'mode' => 'create']);
    }

    public function doctorStore(): void
    {
        require_perm('doctors.create');
        $data = $this->collectUserData($this->users()->roleIdByName('doctor'), true);
        if (isset($data['_error'])) fail_with($data['_error'], '/admin/doctors/create');
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $id = $this->users()->create($data);
            $this->users()->upsertDoctorProfile($id, $this->collectProfile());
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            fail_with('خطا در ثبت پزشک: ' . $e->getMessage(), '/admin/doctors/create');
        }
        audit_log('doctor_created', 'user', $id, 'ایجاد پزشک: ' . $data['full_name']);
        success_with('پزشک جدید ثبت شد.', '/admin/doctors');
    }

    public function doctorEdit(string $id): void
    {
        require_perm('doctors.edit');
        $user = $this->users()->findById((int)$id);
        if (!$user || $user['role_name'] !== 'doctor') throw new \HttpNotFound('پزشک یافت نشد.');
        view('admin/doctor_form', ['title' => 'ویرایش پزشک', 'item' => $user, 'profile' => $this->users()->doctorProfile((int)$id), 'mode' => 'edit']);
    }

    public function doctorUpdate(string $id): void
    {
        require_perm('doctors.edit');
        $id = (int)$id;
        $data = $this->collectUserData(null, false, $id);
        if (isset($data['_error'])) fail_with($data['_error'], '/admin/doctors/' . $id . '/edit');
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $this->users()->update($id, $data);
            $this->users()->upsertDoctorProfile($id, $this->collectProfile());
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            fail_with('خطا در ویرایش پزشک: ' . $e->getMessage(), '/admin/doctors/' . $id . '/edit');
        }
        audit_log('doctor_updated', 'user', $id, 'ویرایش پزشک');
        success_with('تغییرات پزشک ذخیره شد.', '/admin/doctors');
    }

    private function collectProfile(): array
    {
        return [
            'specialty' => post('specialty') ?: null,
            'license_no' => post('license_no') ?: null,
            'bio' => post('bio') ?: null,
            'buffer_minutes' => max(0, (int)post('buffer_minutes', '0')),
            'booking_enabled' => post('booking_enabled', '0') === '1',
        ];
    }

    private function collectUserData(?int $roleId, bool $isCreate, ?int $excludeId = null): array
    {
        $fullName = post('full_name');
        $mobile = normalize_digits(post('mobile'));
        $username = trim(post('username'));
        $email = trim(post('email'));
        $password = (string)($_POST['password'] ?? '');
        $assigned = post('assigned_doctor_id');
        $statusRaw = post('status', 'active');
        $status = in_array($statusRaw, ['active', 'inactive'], true) ? $statusRaw : 'active';

        if ($fullName === '') return ['_error' => 'نام و نام خانوادگی الزامی است.'];
        if ($mobile !== '' && !$this->validMobile($mobile)) return ['_error' => 'شماره موبایل معتبر نیست.'];
        if ($mobile === '' && $username === '') return ['_error' => 'موبایل یا نام کاربری برای ورود لازم است.'];
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) return ['_error' => 'ایمیل معتبر نیست.'];
        if ($this->users()->existsMobileOrUsername($mobile !== '' ? $mobile : $username, $excludeId)) {
            // Check both identifiers separately for accurate message.
            if ($mobile !== '' && $this->users()->existsMobileOrUsername($mobile, $excludeId)) return ['_error' => 'این شماره موبایل قبلاً ثبت شده است.'];
            if ($username !== '' && $this->users()->existsMobileOrUsername($username, $excludeId)) return ['_error' => 'این نام کاربری قبلاً ثبت شده است.'];
        }
        if ($isCreate) {
            if (!$this->validPassword($password)) return ['_error' => 'رمز عبور باید حداقل ۱۰ کاراکتر شامل حرف و عدد باشد.'];
        } elseif ($password !== '' && !$this->validPassword($password)) {
            return ['_error' => 'رمز عبور جدید باید حداقل ۱۰ کاراکتر شامل حرف و عدد باشد.'];
        }

        $data = [
            'full_name' => $fullName, 'mobile' => $mobile, 'username' => $username, 'email' => $email,
            'status' => $status, 'assigned_doctor_id' => ($assigned === '' ? null : (int)$assigned),
        ];
        if ($roleId !== null) $data['role_id'] = $roleId;
        if ($password !== '') $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        elseif ($isCreate) $data['password_hash'] = '';
        return $data;
    }
}
