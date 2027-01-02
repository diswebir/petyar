<?php
declare(strict_types=1);

namespace App\Modules\Medical;

use App\Core\Controller;
use App\Core\FileService;
use App\Core\Response;
use App\Core\Validator;
use App\Modules\Booking\BookingService;
use App\Modules\Core\AccessPolicy;
use App\Modules\Pets\PetService;

final class MedicalController extends Controller
{
    private function medicalService(): MedicalService
    {
        return new MedicalService($this->ctx->pdo, new AccessPolicy($this->ctx->pdo), $this->ctx->logger);
    }

    private function petService(): PetService
    {
        return new PetService($this->ctx->pdo, new AccessPolicy($this->ctx->pdo), $this->ctx->settings);
    }

    private function assertPetAccess(int $petId): Response|array
    {
        $policy = new AccessPolicy($this->ctx->pdo);
        if (!$policy->canViewPet($this->ctx->auth, $petId)) {
            return $this->abort(403, 'دسترسی به این حیوان مجاز نیست.');
        }
        $pet = $this->petService()->find($petId);
        if ($pet === null) {
            return $this->abort(404, 'حیوان یافت نشد.');
        }
        return $pet;
    }

    // ---------- Complete visit ----------
    public function completeForm(array $params): Response
    {
        $booking = new BookingService($this->ctx->pdo, $this->ctx->settings, new AccessPolicy($this->ctx->pdo), $this->ctx->logger);
        $appointment = $booking->getAppointment((int)$params['id']);
        if ($appointment === null) {
            return $this->abort(404, 'نوبت یافت نشد.');
        }
        if (!$booking->canView($this->ctx->auth, $appointment)) {
            return $this->abort(403, 'دسترسی مجاز نیست.');
        }
        $backList = $this->ctx->auth->hasRole('doctor') ? '/doctor/appointments' : '/admin/appointments';
        return $this->view('doctor/visit-form', [
            'appointment' => $appointment,
            'pet' => $this->petService()->find((int)$appointment['pet_id']),
            'backUrl' => $backList . '/' . $appointment['id'],
        ]);
    }

    public function completeSubmit(array $params): Response
    {
        $appointmentId = (int)$params['id'];
        $back = $this->ctx->auth->hasRole('doctor') ? '/doctor/appointments' : '/admin/appointments';
        $body = $this->ctx->request->body;
        $v = (new Validator($body))->required('chief_complaint', 'علت مراجعه')->required('actions_taken', 'اقدامات انجام‌شده');
        if ($v->fails()) {
            return $this->backWithErrors($v, $back . '/' . $appointmentId . '/complete');
        }
        $adminDoctorId = $this->resolveActingDoctorId($appointmentId);
        if ($adminDoctorId instanceof Response) {
            return $adminDoctorId;
        }
        $doctorIdForVisit = $this->ctx->auth->hasRole('doctor') && !$this->ctx->auth->hasRole('admin')
            ? (int)$this->ctx->auth->doctorId()
            : $adminDoctorId;
        $diagnoses = [];
        foreach ((array)($body['diagnoses'] ?? []) as $d) {
            if (is_array($d) && trim((string)($d['disease_name'] ?? '')) !== '') {
                $diagnoses[] = $d;
            }
        }
        $vaccinations = [];
        foreach ((array)($body['vaccinations'] ?? []) as $vac) {
            if (is_array($vac) && trim((string)($vac['vaccine_name'] ?? '')) !== '') {
                $vac['next_due_date'] = $this->jalaliFromArray($vac['next_due_date'] ?? '');
                $vac['administered_date'] = $this->jalaliFromArray($vac['administered_date'] ?? '') ?? date('Y-m-d');
                $vacationsFix = $vac;
                $vaccinations[] = $vacationsFix;
            }
        }
        $allergies = [];
        foreach ((array)($body['allergies'] ?? []) as $alg) {
            if (is_array($alg) && trim((string)($alg['allergen'] ?? '')) !== '') {
                $allergies[] = $alg;
            }
        }
        $nextVisit = $this->jalaliDateInput('next_visit_date');
        try {
            $visit = $this->medicalService()->completeAppointment($appointmentId, array_merge($body, [
                'next_visit_date' => $nextVisit,
            ]), $diagnoses, $vaccinations, $allergies, (int)$this->ctx->auth->id(), $doctorIdForVisit);
        } catch (\Throwable $e) {
            $v->fail('chief_complaint', $e->getMessage());
            return $this->backWithErrors($v, $back . '/' . $appointmentId . '/complete');
        }
        $petId = (int)($visit['pet_id'] ?? 0);
        return $this->withSuccess($this->redirect('/pets/' . $petId . '/medical'), 'ویزیت با موفقیت ثبت و نوبت تکمیل شد.');
    }

    private function resolveActingDoctorId(int $appointmentId): int|Response
    {
        if ($this->ctx->auth->hasRole('doctor') && !$this->ctx->auth->hasRole('admin')) {
            return (int)$this->ctx->auth->doctorId();
        }
        // Admin completing on behalf of the appointment doctor.
        $stmt = $this->ctx->pdo->prepare('SELECT doctor_id FROM appointments WHERE id = ?');
        $stmt->execute([$appointmentId]);
        $did = $stmt->fetchColumn();
        if ($did === false) {
            return $this->abort(404, 'نوبت یافت نشد.');
        }
        return (int)$did;
    }

    private function jalaliFromArray(string $value): ?string
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }
        $parsed = \App\Core\Jalali::parseJalali($value);
        if ($parsed !== null) {
            return $parsed;
        }
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) === 1 ? $value : null;
    }

    // ---------- Pet medical page ----------
    public function petMedicalPage(array $params): Response
    {
        $petId = (int)$params['id'];
        $petOrError = $this->assertPetAccess($petId);
        if ($petOrError instanceof Response) {
            return $petOrError;
        }
        $medical = $this->medicalService()->petMedical($this->ctx->auth, $petId);
        $isCustomer = $this->ctx->auth->hasRole('customer');
        $insurances = $this->petService()->insurances($petId);
        foreach ($insurances as &$ins) {
            $ins['status'] = PetService::insuranceStatus($ins);
        }
        unset($ins);
        $fileStmt = $this->ctx->pdo->prepare('SELECT uuid FROM uploaded_files WHERE id = ?');
        $avatarUuid = '';
        if (!empty($petOrError['avatar_file_id'])) {
            $fileStmt->execute([(int)$petOrError['avatar_file_id']]);
            $avatarUuid = (string)($fileStmt->fetchColumn() ?: '');
        }
        return $this->view('shared/pet-medical', [
            'pet' => $petOrError,
            'medical' => $medical,
            'passport' => $this->petService()->passport($petId),
            'insurances' => $insurances,
            'documents' => $this->petService()->documents($petId, $isCustomer),
            'avatarUuid' => $avatarUuid,
            'isCustomer' => $isCustomer,
            'canMedicalWrite' => $this->ctx->auth->can('medical_records.create'),
        ]);
    }

    public function customerHistory(array $params): Response
    {
        if (!$this->ctx->auth->hasRole('customer')) {
            return $this->abort(403, 'دسترسی مجاز نیست.');
        }
        $customerId = (int)$this->ctx->auth->customerId();
        $stmt = $this->ctx->pdo->prepare(
            'SELECT v.*, p.name AS pet_name, p.pet_code, d.first_name AS doctor_first_name, d.last_name AS doctor_last_name
             FROM visits v JOIN pets p ON p.id = v.pet_id JOIN doctors d ON d.id = v.doctor_id
             WHERE v.customer_id = ? ORDER BY v.visited_at DESC, v.id DESC LIMIT 200'
        );
        $stmt->execute([$customerId]);
        return $this->view('customer/history', ['visits' => $stmt->fetchAll()]);
    }

    // ---------- Add-ons ----------
    public function addVaccination(array $params): Response
    {
        $petId = (int)$params['id'];
        $petOrError = $this->assertPetAccess($petId);
        if ($petOrError instanceof Response) {
            return $petOrError;
        }
        $this->assertDoctorWrite('medical_records.create');
        $data = $this->ctx->request->body;
        $data['next_due_date'] = $this->jalaliDateInput('next_due_date');
        $data['administered_date'] = $this->jalaliDateInput('administered_date') ?? date('Y-m-d');
        try {
            $this->medicalService()->addVaccination($petId, $data, (int)$this->actingDoctorId($petId), (int)$this->ctx->auth->id());
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/pets/' . $petId . '/medical');
        }
        return $this->withSuccess($this->redirect('/pets/' . $petId . '/medical'), 'واکسیناسیون ثبت شد.');
    }

    public function addAllergy(array $params): Response
    {
        $petId = (int)$params['id'];
        $petOrError = $this->assertPetAccess($petId);
        if ($petOrError instanceof Response) {
            return $petOrError;
        }
        $this->assertDoctorWrite('medical_records.create');
        try {
            $this->medicalService()->addAllergy($petId, $this->ctx->request->body, $this->actingDoctorId($petId, true), (int)$this->ctx->auth->id());
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/pets/' . $petId . '/medical');
        }
        return $this->withSuccess($this->redirect('/pets/' . $petId . '/medical'), 'حساسیت ثبت شد.');
    }

    public function toggleAllergy(array $params): Response
    {
        $petId = (int)$params['id'];
        $petOrError = $this->assertPetAccess($petId);
        if ($petOrError instanceof Response) {
            return $petOrError;
        }
        try {
            $stmt = $this->ctx->pdo->prepare('SELECT is_active FROM pet_allergies WHERE id = ? AND pet_id = ?');
            $stmt->execute([(int)$params['allergyId'], $petId]);
            $current = $stmt->fetchColumn();
            if ($current === false) {
                return $this->abort(404, 'حساسیت یافت نشد.');
            }
            $this->medicalService()->setAllergyActive((int)$params['allergyId'], (int)$current !== 1, (int)$this->ctx->auth->id(), $this->ctx->auth->hasRole('admin'), $this->ctx->auth, $petId);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/pets/' . $petId . '/medical');
        }
        return $this->withSuccess($this->redirect('/pets/' . $petId . '/medical'), 'وضعیت حساسیت به‌روز شد.');
    }

    public function updateDiseaseStatus(array $params): Response
    {
        $petId = (int)$params['id'];
        $petOrError = $this->assertPetAccess($petId);
        if ($petOrError instanceof Response) {
            return $petOrError;
        }
        try {
            $this->medicalService()->updateDiseaseStatus((int)$params['diseaseId'], $this->str('status', 20), $this->jalaliDateInput('resolved_date'));
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/pets/' . $petId . '/medical');
        }
        return $this->withSuccess($this->redirect('/pets/' . $petId . '/medical'), 'وضعیت بیماری به‌روز شد.');
    }

    public function amendVisit(array $params): Response
    {
        $visitId = (int)$params['visitId'];
        try {
            $this->medicalService()->amendVisit($visitId, $this->ctx->request->body, $this->str('reason', 500), (int)$this->ctx->auth->id(), $this->ctx->auth->hasRole('admin'));
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/pets/' . $this->petIdOfVisit($visitId) . '/medical');
        }
        return $this->withSuccess($this->redirect('/pets/' . $this->petIdOfVisit($visitId) . '/medical'), 'اصلاحیه ثبت شد.');
    }

    private function petIdOfVisit(int $visitId): int
    {
        $stmt = $this->ctx->pdo->prepare('SELECT pet_id FROM visits WHERE id = ?');
        $stmt->execute([$visitId]);
        return (int)($stmt->fetchColumn() ?: 0);
    }

    /** Doctor write guard: customer role never writes medical (route perm already enforces, belt-and-braces). */
    private function assertDoctorWrite(string $permission): void
    {
        if (!$this->ctx->auth->can($permission)) {
            throw new \RuntimeException('دسترسی مجاز نیست.');
        }
    }

    private function actingDoctorId(int $petId, bool $nullable = false): ?int
    {
        if ($this->ctx->auth->hasRole('doctor')) {
            return (int)$this->ctx->auth->doctorId();
        }
        if ($nullable) {
            return null;
        }
        $policy = new AccessPolicy($this->ctx->pdo);
        $customerId = $policy->customerIdOfPet($petId);
        if ($customerId !== null) {
            $stmt = $this->ctx->pdo->prepare('SELECT doctor_id FROM doctor_customer_assignments WHERE customer_id = ? AND is_active = 1');
            $stmt->execute([$customerId]);
            $did = $stmt->fetchColumn();
            if ($did !== false) {
                return (int)$did;
            }
        }
        throw new \RuntimeException('برای ثبت توسط مدیر، پزشک اختصاصی مشتری مشخص نیست.');
    }

    // ---------- Passport / insurance / documents ----------
    public function savePassport(array $params): Response
    {
        $petId = (int)$params['id'];
        $petOrError = $this->assertPetAccess($petId);
        if ($petOrError instanceof Response) {
            return $petOrError;
        }
        $fileId = $this->handleOptionalFile($petId, 'passport', 'passport', 'pet_documents.create');
        try {
            $this->petService()->savePassport($petId, array_merge($this->ctx->request->body, [
                'issued_date' => $this->jalaliDateInput('issued_date'),
            ]), $fileId);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/pets/' . $petId . '/medical');
        }
        return $this->withSuccess($this->redirect('/pets/' . $petId . '/medical'), 'شناسنامه ذخیره شد.');
    }

    public function addInsurance(array $params): Response
    {
        $petId = (int)$params['id'];
        $petOrError = $this->assertPetAccess($petId);
        if ($petOrError instanceof Response) {
            return $petOrError;
        }
        $data = array_merge($this->ctx->request->body, [
            'start_date' => $this->jalaliDateInput('start_date'),
            'end_date' => $this->jalaliDateInput('end_date'),
        ]);
        $v = new Validator([]);
        if ($data['start_date'] === null) {
            $v->fail('start_date', 'تاریخ شروع بیمه معتبر نیست.');
        }
        if ($data['end_date'] === null) {
            $v->fail('end_date', 'تاریخ پایان بیمه معتبر نیست.');
        }
        if ($v->fails()) {
            return $this->backWithErrors($v, '/pets/' . $petId . '/medical');
        }
        $fileId = $this->handleOptionalFile($petId, 'insurance', 'insurance', 'pet_documents.create');
        try {
            $this->petService()->addInsurance($petId, $data, $fileId);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/pets/' . $petId . '/medical');
        }
        return $this->withSuccess($this->redirect('/pets/' . $petId . '/medical'), 'بیمه ثبت شد.');
    }

    public function deleteInsurance(array $params): Response
    {
        $petId = (int)$params['id'];
        $petOrError = $this->assertPetAccess($petId);
        if ($petOrError instanceof Response) {
            return $petOrError;
        }
        $this->petService()->deleteInsurance((int)$params['insuranceId']);
        return $this->withSuccess($this->redirect('/pets/' . $petId . '/medical'), 'بیمه حذف شد.');
    }

    public function uploadDocument(array $params): Response
    {
        $petId = (int)$params['id'];
        $petOrError = $this->assertPetAccess($petId);
        if ($petOrError instanceof Response) {
            return $petOrError;
        }
        try {
            $fileId = $this->handleOptionalFile($petId, 'document', 'document', 'pet_documents.create', true);
            $docType = $this->str('document_type', 30);
            if (!in_array($docType, ['passport', 'insurance', 'lab_result', 'imaging', 'prescription', 'vaccination_card', 'other'], true)) {
                $docType = 'other';
            }
            $now = date('Y-m-d H:i:s');
            $this->ctx->pdo->prepare(
                'INSERT INTO pet_documents (pet_id, file_id, document_type, title, description, is_visible_to_customer, uploaded_by, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            )->execute([
                $petId, $fileId, $docType, $this->str('title', 150) ?: 'مدرک',
                $this->nullableStr('description', 2000),
                isset($this->ctx->request->body['is_visible_to_customer']) ? 1 : 0,
                (int)$this->ctx->auth->id(), $now,
            ]);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/pets/' . $petId . '/medical');
        }
        return $this->withSuccess($this->redirect('/pets/' . $petId . '/medical'), 'مدرک بارگذاری شد.');
    }

    public function deleteDocument(array $params): Response
    {
        $petId = (int)$params['id'];
        $petOrError = $this->assertPetAccess($petId);
        if ($petOrError instanceof Response) {
            return $petOrError;
        }
        $this->petService()->deleteDocument((int)$params['docId']);
        return $this->withSuccess($this->redirect('/pets/' . $petId . '/medical'), 'مدرک حذف شد.');
    }

    private function handleOptionalFile(int $petId, string $category, string $field, string $permission, bool $required = false): ?int
    {
        $file = $this->ctx->request->files[$field] ?? null;
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            if ($required) {
                throw new \RuntimeException('انتخاب فایل الزامی است.');
            }
            return null;
        }
        $service = new FileService($this->ctx->pdo, $this->ctx->corePath, $this->ctx->publicPath);
        $stored = $service->store($file, $category, 'pet', $petId, (int)$this->ctx->auth->id());
        return (int)$stored['id'];
    }
}
