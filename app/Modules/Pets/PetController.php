<?php
declare(strict_types=1);

namespace App\Modules\Pets;

use App\Core\Controller;
use App\Core\FileService;
use App\Core\Response;
use App\Core\Validator;
use App\Modules\Core\AccessPolicy;

final class PetController extends Controller
{
    private function service(): PetService
    {
        return new PetService($this->ctx->pdo, new AccessPolicy($this->ctx->pdo), $this->ctx->settings);
    }

    private function validatePetInput(Validator $v): void
    {
        $v->required('name', 'نام حیوان')->required('pet_type_id', 'نوع حیوان');
        if (!empty($this->ctx->request->body['weight_kg'] ?? '')) {
            $w = (float)$this->ctx->request->body['weight_kg'];
            if ($w <= 0) {
                $v->fail('weight_kg', 'وزن باید بزرگ‌تر از صفر باشد.');
            }
        }
    }

    /** Collect pet form data (Gregorian birth_date from Jalali picker hidden field). */
    private function petData(): array
    {
        $birth = $this->jalaliDateInput('birth_date');
        return array_merge($this->ctx->request->body, ['birth_date' => $birth]);
    }

    private function handleAvatar(int $petId): void
    {
        $file = $this->ctx->request->files['avatar'] ?? null;
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return;
        }
        try {
            $service = new FileService($this->ctx->pdo, $this->ctx->corePath, $this->ctx->publicPath);
            $stored = $service->store($file, 'pet_avatar', 'pet', $petId, (int)$this->ctx->auth->id());
            $this->ctx->pdo->prepare('UPDATE pets SET avatar_file_id = ?, updated_at = ? WHERE id = ?')
                ->execute([(int)$stored['id'], date('Y-m-d H:i:s'), $petId]);
        } catch (\Throwable $e) {
            // Avatar is auxiliary: surface as flash error but keep pet saved.
            $this->ctx->session?->flash('error', 'تصویر حیوان ذخیره نشد: ' . $e->getMessage());
        }
    }

    // ---------- Admin ----------
    public function index(array $params): Response
    {
        [$page, $perPage, $offset] = $this->pagination();
        $filters = [
            'search' => $this->q('search'), 'visit_status' => $this->q('visit_status'),
            'pet_type_id' => $this->q('pet_type_id'), 'customer_id' => $this->q('customer_id'),
        ];
        $result = $this->service()->listFor($this->ctx->auth, $filters, $offset, $perPage);
        return $this->view('admin/pets/index', [
            'pets' => $result['rows'], 'total' => $result['total'], 'page' => $page, 'perPage' => $perPage,
            'filters' => $filters, 'types' => $this->service()->types(true),
        ]);
    }

    public function adminShow(array $params): Response
    {
        $pet = $this->service()->find((int)$params['id']);
        if ($pet === null) {
            return $this->abort(404, 'حیوان یافت نشد.');
        }
        return $this->view('admin/pets/show', ['pet' => $pet]);
    }

    public function adminCreate(array $params): Response
    {
        $customerId = (int)$params['id'];
        $customerStmt = $this->ctx->pdo->prepare('SELECT * FROM customers WHERE id = ? AND deleted_at IS NULL');
        $customerStmt->execute([$customerId]);
        $customer = $customerStmt->fetch();
        if ($customer === false) {
            return $this->abort(404, 'مشتری یافت نشد.');
        }
        return $this->view('admin/pets/form', [
            'pet' => null, 'customer' => $customer,
            'types' => $this->service()->types(true),
            'breedsByType' => $this->breedsByType(),
            'unvisitedCount' => $this->service()->unvisitedCount($customerId),
            'maxUnvisited' => $this->ctx->settings->int('pet.max_unvisited_per_customer', 3),
        ]);
    }

    public function adminStore(array $params): Response
    {
        $customerId = (int)$params['id'];
        $v = new Validator($this->ctx->request->body);
        $this->validatePetInput($v);
        if ($v->fails()) {
            return $this->backWithErrors($v, '/admin/customers/' . $customerId . '/pets/create');
        }
        $override = $this->ctx->auth->can('pets.override_unvisited_limit') && isset($this->ctx->request->body['override_unvisited_limit']);
        try {
            $pet = $this->service()->create($customerId, $this->petData(), (int)$this->ctx->auth->id(), ['allow_override' => $override]);
            $this->handleAvatar((int)$pet['id']);
        } catch (\Throwable $e) {
            $v->fail('name', $e->getMessage());
            return $this->backWithErrors($v, '/admin/customers/' . $customerId . '/pets/create');
        }
        if ($override) {
            $this->ctx->logger?->audit('created', 'pet', (int)$pet['id'], [], ['override_unvisited_limit' => true]);
        }
        return $this->withSuccess($this->redirect('/admin/pets/' . $pet['id']), 'حیوان با موفقیت ثبت شد.');
    }

    public function archive(array $params): Response
    {
        $id = (int)$params['id'];
        try {
            $this->service()->archive($id);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/pets/' . $id);
        }
        return $this->withSuccess($this->redirect('/admin/pets'), 'حیوان بایگانی شد.');
    }

    // ---------- Taxonomy ----------
    public function taxonomy(array $params): Response
    {
        $types = $this->service()->types(false);
        $breeds = [];
        foreach ($types as $t) {
            $breeds[(int)$t['id']] = $this->service()->breeds((int)$t['id'], false);
        }
        return $this->view('admin/taxonomy/index', ['types' => $types, 'breedsByType' => $breeds]);
    }

    public function createType(array $params): Response
    {
        $name = $this->str('name_fa', 80);
        if ($name === '') {
            return $this->backWithError('نام نوع الزامی است.', '/admin/taxonomy');
        }
        try {
            $this->service()->createType($name, $this->nullableStr('name_en', 80), $this->intInput('sort_order'));
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/taxonomy');
        }
        return $this->withSuccess($this->redirect('/admin/taxonomy'), 'نوع حیوان اضافه شد.');
    }

    public function deleteType(array $params): Response
    {
        try {
            $this->service()->deleteType((int)$params['id']);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/taxonomy');
        }
        return $this->withSuccess($this->redirect('/admin/taxonomy'), 'نوع حیوان حذف شد.');
    }

    public function toggleType(array $params): Response
    {
        $stmt = $this->ctx->pdo->prepare('SELECT is_active FROM pet_types WHERE id = ?');
        $stmt->execute([(int)$params['id']]);
        $current = $stmt->fetchColumn();
        if ($current !== false) {
            $this->service()->setTypeActive((int)$params['id'], (int)$current !== 1);
        }
        return $this->withSuccess($this->redirect('/admin/taxonomy'), 'وضعیت نوع حیوان به‌روز شد.');
    }

    public function createBreed(array $params): Response
    {
        $name = $this->str('name_fa', 100);
        $typeId = $this->intInput('pet_type_id');
        if ($name === '' || $typeId <= 0) {
            return $this->backWithError('نام نژاد و نوع حیوان الزامی است.', '/admin/taxonomy');
        }
        try {
            $this->service()->createBreed($typeId, $name, $this->nullableStr('name_en', 100), $this->intInput('sort_order'));
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/taxonomy');
        }
        return $this->withSuccess($this->redirect('/admin/taxonomy'), 'نژاد اضافه شد.');
    }

    public function deleteBreed(array $params): Response
    {
        try {
            $this->service()->deleteBreed((int)$params['id']);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/taxonomy');
        }
        return $this->withSuccess($this->redirect('/admin/taxonomy'), 'نژاد حذف شد.');
    }

    /** @return array<int,list<array<string,mixed>>> */
    private function breedsByType(): array
    {
        $out = [];
        foreach ($this->service()->types(true) as $t) {
            $out[(int)$t['id']] = $this->service()->breeds((int)$t['id'], true);
        }
        return $out;
    }

    // ---------- Customer ----------
    public function customerIndex(array $params): Response
    {
        if ($blocked = $this->requireCustomerPet()) {
            return $blocked;
        }
        $customerId = (int)$this->ctx->auth->customerId();
        $result = $this->service()->listFor($this->ctx->auth, [], 0, 100);
        return $this->view('customer/pets/index', [
            'pets' => $result['rows'],
            'types' => $this->service()->types(true),
            'breedsByType' => $this->breedsByType(),
            'unvisitedCount' => $this->service()->unvisitedCount($customerId),
            'maxUnvisited' => $this->ctx->settings->int('pet.max_unvisited_per_customer', 3),
        ]);
    }

    public function customerCreate(array $params): Response
    {
        if ($blocked = $this->requireCustomerPet()) {
            return $blocked;
        }
        $customerId = (int)$this->ctx->auth->customerId();
        return $this->view('customer/pets/form', [
            'pet' => null, 'types' => $this->service()->types(true), 'breedsByType' => $this->breedsByType(),
            'unvisitedCount' => $this->service()->unvisitedCount($customerId),
            'maxUnvisited' => $this->ctx->settings->int('pet.max_unvisited_per_customer', 3),
        ]);
    }

    public function customerStore(array $params): Response
    {
        if ($blocked = $this->requireCustomerPet()) {
            return $blocked;
        }
        $customerId = (int)$this->ctx->auth->customerId();
        $v = new Validator($this->ctx->request->body);
        $this->validatePetInput($v);
        if ($v->fails()) {
            return $this->backWithErrors($v, '/customer/pets/create');
        }
        try {
            $pet = $this->service()->create($customerId, $this->petData(), (int)$this->ctx->auth->id());
            $this->handleAvatar((int)$pet['id']);
        } catch (\Throwable $e) {
            $v->fail('name', $e->getMessage());
            return $this->backWithErrors($v, '/customer/pets/create');
        }
        return $this->withSuccess($this->redirect('/customer/pets/' . $pet['id']), 'حیوان شما ثبت شد.');
    }

    public function customerEdit(array $params): Response
    {
        if ($blocked = $this->requireCustomerPet()) {
            return $blocked;
        }
        $pet = $this->service()->find((int)$params['id']);
        if ($pet === null || !$this->canOwn((int)$params['id'])) {
            return $this->abort(404, 'حیوان یافت نشد.');
        }
        return $this->view('customer/pets/form', [
            'pet' => $pet, 'types' => $this->service()->types(true), 'breedsByType' => $this->breedsByType(),
            'unvisitedCount' => 0, 'maxUnvisited' => 0,
        ]);
    }

    public function customerUpdate(array $params): Response
    {
        if ($blocked = $this->requireCustomerPet()) {
            return $blocked;
        }
        $petId = (int)$params['id'];
        if (!$this->canOwn($petId)) {
            return $this->abort(403, 'دسترسی مجاز نیست.');
        }
        $v = new Validator($this->ctx->request->body);
        $this->validatePetInput($v);
        if ($v->fails()) {
            return $this->backWithErrors($v, '/customer/pets/' . $petId . '/edit');
        }
        try {
            $this->service()->update($petId, $this->petData());
            $this->handleAvatar($petId);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/customer/pets/' . $petId . '/edit');
        }
        return $this->withSuccess($this->redirect('/customer/pets/' . $petId), 'تغییرات حیوان ذخیره شد.');
    }

    public function customerArchive(array $params): Response
    {
        if ($blocked = $this->requireCustomerPet()) {
            return $blocked;
        }
        $petId = (int)$params['id'];
        if (!$this->canOwn($petId)) {
            return $this->abort(403, 'دسترسی مجاز نیست.');
        }
        try {
            $this->service()->archive($petId);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/customer/pets/' . $petId);
        }
        return $this->withSuccess($this->redirect('/customer/pets'), 'حیوان حذف شد.');
    }

    public function customerAvatar(array $params): Response
    {
        if ($blocked = $this->requireCustomerPet()) {
            return $blocked;
        }
        $petId = (int)$params['id'];
        if (!$this->canOwn($petId)) {
            return $this->abort(403, 'دسترسی مجاز نیست.');
        }
        $this->handleAvatar($petId);
        return $this->withSuccess($this->redirect('/customer/pets/' . $petId), 'تصویر حیوان به‌روز شد.');
    }

    private function requireCustomerPet(): ?Response
    {
        return $this->ctx->auth->hasRole('customer') ? null : $this->abort(403, 'دسترسی مجاز نیست.');
    }

    private function canOwn(int $petId): bool
    {
        $policy = new AccessPolicy($this->ctx->pdo);
        $customerId = $policy->customerIdOfPet($petId);
        return $customerId !== null && $customerId === $this->ctx->auth->customerId();
    }
}
