<?php
declare(strict_types=1);

namespace App\Modules\Customers;

use App\Core\Controller;
use App\Core\Response;
use App\Core\Validator;
use App\Modules\Core\AccessPolicy;
use App\Modules\Doctors\DoctorService;

final class CustomerController extends Controller
{
    private function service(): CustomerService
    {
        return new CustomerService($this->ctx->pdo, new AccessPolicy($this->ctx->pdo));
    }

    // ---------- Admin ----------
    public function index(array $params): Response
    {
        $archived = $this->q('archived') === '1';
        if ($this->q('export') === 'csv') {
            if (!$this->ctx->auth->can('customers.export')) {
                return $this->abort(403, 'دسترسی به خروجی مشتریان مجاز نیست.');
            }
            return $this->exportCsv($archived);
        }
        [$page, $perPage, $offset] = $this->pagination();
        $result = $this->service()->listFor($this->ctx->auth, $this->q('search'), $offset, $perPage, $archived);
        return $this->view('admin/customers/index', [
            'customers' => $result['rows'], 'total' => $result['total'], 'page' => $page,
            'perPage' => $perPage, 'search' => $this->q('search'), 'archived' => $archived,
        ]);
    }

    private function exportCsv(bool $archived): Response
    {
        $result = $this->service()->listFor($this->ctx->auth, $this->q('search'), 0, 5000, $archived);
        if ($this->q('format') === 'xlsx') {
            $data = [];
            foreach ($result['rows'] as $c) {
                $data[] = [$c['customer_code'], $c['first_name'], $c['last_name'], $c['mobile'] ?? '', $c['username'] ?? '', $c['email'] ?? '', $c['phone_secondary'] ?? ''];
            }
            $xlsx = \App\Core\XlsxWriter::build(['کد مشتری', 'نام', 'نام خانوادگی', 'موبایل', 'نام کاربری', 'ایمیل', 'تلفن دوم'], $data, 'مشتریان');
            return new Response(200, $xlsx, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="customers.xlsx"',
            ]);
        }
        $out = "\xEF\xBB\xBF" . "کد مشتری,نام,نام خانوادگی,موبایل,نام کاربری,ایمیل,تلفن دوم\r\n";
        foreach ($result['rows'] as $c) {
            $cells = [$c['customer_code'], $c['first_name'], $c['last_name'], $c['mobile'] ?? '', $c['username'] ?? '', $c['email'] ?? '', $c['phone_secondary'] ?? ''];
            $out .= implode(',', array_map(static fn($v) => \App\Modules\Reporting\ReportingService::csvCell((string)$v), $cells)) . "\r\n";
        }
        return (new Response(200, $out, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="customers.csv"',
        ]));
    }

    public function create(array $params): Response
    {
        $doctors = (new DoctorService($this->ctx->pdo))->listFor($this->ctx->auth);
        return $this->view('admin/customers/form', ['customer' => null, 'doctors' => $doctors]);
    }

    public function store(array $params): Response
    {
        $data = $this->ctx->request->body;
        $v = (new Validator($data))
            ->required('first_name', 'نام')->required('last_name', 'نام خانوادگی')
            ->required('mobile', 'شماره موبایل')->mobile('mobile')
            ->required('password', 'رمز اولیه')->minLength('password', 10, 'رمز اولیه');
        if ($v->fails()) {
            return $this->backWithErrors($v, '/admin/customers/create');
        }
        try {
            $customer = $this->service()->createByAdmin($data, (int)$this->ctx->auth->id());
            $doctorId = isset($data['doctor_id']) && $data['doctor_id'] !== '' ? (int)$data['doctor_id'] : null;
            if ($doctorId !== null) {
                (new DoctorService($this->ctx->pdo))->assignCustomer((int)$customer['id'], $doctorId, (int)$this->ctx->auth->id(), 'اختصاص هنگام ایجاد مشتری');
            }
        } catch (\Throwable $e) {
            $v->fail('mobile', $e->getMessage());
            return $this->backWithErrors($v, '/admin/customers/create');
        }
        $this->ctx->logger?->log('activity', 'customers', 'customer.created', 'ایجاد مشتری ' . $customer['customer_code'], 'success', 'info', [], 'customer', (int)$customer['id']);
        $this->ctx->logger?->audit('created', 'customer', (int)$customer['id'], [], ['customer_code' => $customer['customer_code']]);
        return $this->withSuccess($this->redirect('/admin/customers/' . $customer['id']), 'مشتری با موفقیت ایجاد شد.');
    }

    public function show(array $params): Response
    {
        $id = (int)$params['id'];
        $customer = $this->service()->find($id, true);
        if ($customer === null) {
            return $this->abort(404, 'مشتری یافت نشد.');
        }
        $doctors = (new DoctorService($this->ctx->pdo));
        $petsStmt = $this->ctx->pdo->prepare('SELECT p.*, t.name_fa AS type_name FROM pets p JOIN pet_types t ON t.id=p.pet_type_id WHERE p.customer_id = ? AND p.deleted_at IS NULL ORDER BY p.id DESC');
        $petsStmt->execute([$id]);
        return $this->view('admin/customers/show', [
            'customer' => $customer,
            'pets' => $petsStmt->fetchAll(),
            'assignment' => $doctors->activeAssignment($id),
            'history' => $doctors->assignmentHistory($id),
            'doctors' => $doctors->listFor($this->ctx->auth),
            'notes' => $this->notes($id),
        ]);
    }

    /** @return list<array<string,mixed>> */
    private function notes(int $customerId): array
    {
        $stmt = $this->ctx->pdo->prepare(
            'SELECT n.*, u.full_name AS author_name FROM customer_notes n JOIN users u ON u.id = n.author_user_id
             WHERE n.customer_id = ? AND n.deleted_at IS NULL ORDER BY n.id DESC'
        );
        $stmt->execute([$customerId]);
        return $stmt->fetchAll();
    }

    public function edit(array $params): Response
    {
        $customer = $this->service()->find((int)$params['id'], true);
        if ($customer === null) {
            return $this->abort(404, 'مشتری یافت نشد.');
        }
        return $this->view('admin/customers/form', ['customer' => $customer, 'doctors' => (new DoctorService($this->ctx->pdo))->listFor($this->ctx->auth)]);
    }

    public function update(array $params): Response
    {
        $id = (int)$params['id'];
        $v = (new Validator($this->ctx->request->body))->required('first_name', 'نام')->required('last_name', 'نام خانوادگی');
        if (!empty($this->ctx->request->body['mobile'] ?? '')) {
            $v->mobile('mobile');
        }
        if ($v->fails()) {
            return $this->backWithErrors($v, '/admin/customers/' . $id . '/edit');
        }
        try {
            $this->service()->update($id, $this->ctx->request->body);
        } catch (\Throwable $e) {
            $v->fail('mobile', $e->getMessage());
            return $this->backWithErrors($v, '/admin/customers/' . $id . '/edit');
        }
        $this->ctx->logger?->audit('updated', 'customer', $id);
        return $this->withSuccess($this->redirect('/admin/customers/' . $id), 'تغییرات مشتری ذخیره شد.');
    }

    public function archive(array $params): Response
    {
        $id = (int)$params['id'];
        try {
            $this->service()->archive($id);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/customers/' . $id);
        }
        $this->ctx->logger?->audit('archived', 'customer', $id);
        return $this->withSuccess($this->redirect('/admin/customers'), 'مشتری بایگانی شد.');
    }

    public function restore(array $params): Response
    {
        $id = (int)$params['id'];
        try {
            $this->service()->restore($id);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/customers?archived=1');
        }
        return $this->withSuccess($this->redirect('/admin/customers/' . $id), 'مشتری بازیابی شد.');
    }

    public function addNote(array $params): Response
    {
        $customerId = (int)$params['id'];
        $body = $this->str('body', 5000);
        if ($body === '') {
            return $this->backWithError('متن یادداشت خالی است.', '/admin/customers/' . $customerId);
        }
        $this->ctx->pdo->prepare('INSERT INTO customer_notes (customer_id, author_user_id, body, visible_to_doctor, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([$customerId, (int)$this->ctx->auth->id(), $body, isset($this->ctx->request->body['visible_to_doctor']) ? 1 : 0, date('Y-m-d H:i:s'), date('Y-m-d H:i:s')]);
        return $this->withSuccess($this->redirect('/admin/customers/' . $customerId), 'یادداشت ثبت شد.');
    }

    public function deleteNote(array $params): Response
    {
        $now = date('Y-m-d H:i:s');
        $this->ctx->pdo->prepare('UPDATE customer_notes SET deleted_at = ?, updated_at = ? WHERE id = ? AND customer_id = ?')
            ->execute([$now, $now, (int)$params['noteId'], (int)$params['id']]);
        return $this->withSuccess($this->redirect('/admin/customers/' . $params['id']), 'یادداشت حذف شد.');
    }

    public function assignDoctor(array $params): Response
    {
        $customerId = (int)$params['id'];
        $doctorIdRaw = $this->ctx->request->body['doctor_id'] ?? '';
        $doctorId = $doctorIdRaw === '' ? null : (int)$doctorIdRaw;
        try {
            (new DoctorService($this->ctx->pdo))->assignCustomer($customerId, $doctorId, (int)$this->ctx->auth->id(), $this->nullableStr('reason', 255));
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/customers/' . $customerId);
        }
        $this->ctx->logger?->audit('updated', 'customer_assignment', $customerId, [], ['doctor_id' => $doctorId]);
        return $this->withSuccess($this->redirect('/admin/customers/' . $customerId), 'پزشک اختصاصی به‌روز شد.');
    }

    // ---------- Doctor ----------
    public function doctorIndex(array $params): Response
    {
        [$page, $perPage, $offset] = $this->pagination();
        $result = $this->service()->listFor($this->ctx->auth, $this->q('search'), $offset, $perPage);
        return $this->view('doctor/customers/index', [
            'customers' => $result['rows'], 'total' => $result['total'], 'page' => $page, 'perPage' => $perPage, 'search' => $this->q('search'),
        ]);
    }

    public function doctorShow(array $params): Response
    {
        $id = (int)$params['id'];
        $policy = new AccessPolicy($this->ctx->pdo);
        if (!$policy->canViewCustomer($this->ctx->auth, $id)) {
            return $this->abort(403, 'دسترسی به این مشتری مجاز نیست.');
        }
        $customer = $this->service()->find($id, true);
        if ($customer === null) {
            return $this->abort(404, 'مشتری یافت نشد.');
        }
        $petsStmt = $this->ctx->pdo->prepare('SELECT p.*, t.name_fa AS type_name FROM pets p JOIN pet_types t ON t.id=p.pet_type_id WHERE p.customer_id = ? AND p.deleted_at IS NULL ORDER BY p.id DESC');
        $petsStmt->execute([$id]);
        $notesStmt = $this->ctx->pdo->prepare('SELECT n.*, u.full_name AS author_name FROM customer_notes n JOIN users u ON u.id=n.author_user_id WHERE n.customer_id = ? AND n.deleted_at IS NULL AND n.visible_to_doctor = 1 ORDER BY n.id DESC');
        $notesStmt->execute([$id]);
        return $this->view('doctor/customers/show', [
            'customer' => $customer, 'pets' => $petsStmt->fetchAll(), 'notes' => $notesStmt->fetchAll(),
            'assignment' => (new DoctorService($this->ctx->pdo))->activeAssignment($id),
        ]);
    }

    // ---------- Customer self ----------
    public function customerProfile(array $params): Response
    {
        if (!$this->ctx->auth->hasRole('customer')) {
            return $this->abort(403, 'دسترسی مجاز نیست.');
        }
        $customerId = $this->ctx->auth->customerId();
        $customer = $customerId === null ? null : $this->service()->find($customerId, true);
        if ($customer === null) {
            return $this->abort(404, 'پروفایل مشتری یافت نشد.');
        }
        return $this->view('customer/profile', ['customer' => $customer]);
    }

    public function customerProfileUpdate(array $params): Response
    {
        if (!$this->ctx->auth->hasRole('customer')) {
            return $this->abort(403, 'دسترسی مجاز نیست.');
        }
        $customerId = (int)$this->ctx->auth->customerId();
        try {
            $this->service()->update($customerId, array_merge($this->ctx->request->body, [
                'first_name' => $this->str('first_name') !== '' ? $this->str('first_name') : null,
                'last_name' => $this->str('last_name') !== '' ? $this->str('last_name') : null,
            ]), true);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/customer/profile');
        }
        return $this->withSuccess($this->redirect('/customer/profile'), 'پروفایل به‌روز شد.');
    }
}
