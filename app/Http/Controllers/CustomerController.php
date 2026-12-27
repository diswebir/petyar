<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Services\CustomerService;
use App\Services\PetService;
use Throwable;

final class CustomerController extends Controller
{
    public function index(Request $request): Response
    {
        $service = new CustomerService($this->app);
        $search = $request->string('q');
        $page = max(1, $request->int('page', 1));
        $customers = $service->paginate($search, $page, 15);

        return $this->view('admin/customers/index', [
            'customers' => $customers,
            'search' => $search,
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->view('admin/customers/form', [
            'customer' => null,
            'doctors' => (new CustomerService($this->app))->allDoctors(),
            'currentDoctorId' => null,
        ]);
    }

    public function store(Request $request): Response
    {
        $data = $this->validate($request, [
            'full_name' => 'required|string|max:150',
            'mobile' => 'required|mobile',
            'national_code' => 'nullable|string|max:10',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:2000',
            'password' => 'nullable|password:8|confirmed',
            'doctor_id' => 'nullable|integer',
        ], '/admin/customers/create');

        if ($data instanceof Response) {
            return $data;
        }

        try {
            $customer = (new CustomerService($this->app))->create(
                $data,
                (int) $this->app->auth()->id(),
                !empty($data['doctor_id']) ? (int) $data['doctor_id'] : null
            );
        } catch (Throwable $e) {
            return $this->redirectWithErrors('/admin/customers/create', ['full_name' => $e->getMessage()], 'ثبت مشتری انجام نشد.');
        }

        return $this->redirectWithSuccess('/admin/customers/' . $customer['id'], 'مشتری با موفقیت ثبت شد.');
    }

    public function show(Request $request, string $id): Response
    {
        $service = new CustomerService($this->app);
        $customer = $service->find((int) $id);

        if ($customer === null) {
            $this->notFound('مشتری یافت نشد.');
        }

        $petService = new PetService($this->app);

        return $this->view('admin/customers/show', [
            'customer' => $customer,
            'pets' => $petService->forCustomer((int) $customer['id']),
            'appointments' => $service->appointments((int) $customer['id']),
            'currentDoctor' => $service->currentDoctor((int) $customer['id']),
            'unvisited' => $petService->unvisitedCount((int) $customer['id']),
            'unvisitedLimit' => $petService->unvisitedLimit(),
        ]);
    }

    public function edit(Request $request, string $id): Response
    {
        $service = new CustomerService($this->app);
        $customer = $service->find((int) $id);

        if ($customer === null) {
            $this->notFound('مشتری یافت نشد.');
        }

        $currentDoctor = $service->currentDoctor((int) $id);

        return $this->view('admin/customers/form', [
            'customer' => $customer,
            'doctors' => $service->allDoctors(),
            'currentDoctorId' => $currentDoctor === null ? null : (int) $currentDoctor['id'],
        ]);
    }

    public function update(Request $request, string $id): Response
    {
        $data = $this->validate($request, [
            'full_name' => 'required|string|max:150',
            'mobile' => 'required|mobile',
            'national_code' => 'nullable|string|max:10',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:2000',
            'password' => 'nullable|password:8|confirmed',
            'doctor_id' => 'nullable|integer',
        ], '/admin/customers/' . (int) $id . '/edit');

        if ($data instanceof Response) {
            return $data;
        }

        try {
            (new CustomerService($this->app))->update((int) $id, $data, (int) $this->app->auth()->id());
        } catch (Throwable $e) {
            return $this->redirectWithErrors('/admin/customers/' . (int) $id . '/edit', ['full_name' => $e->getMessage()], 'ویرایش مشتری انجام نشد.');
        }

        return $this->redirectWithSuccess('/admin/customers/' . (int) $id, 'اطلاعات مشتری به‌روزرسانی شد.');
    }

    public function archive(Request $request, string $id): Response
    {
        try {
            (new CustomerService($this->app))->archive((int) $id, (int) $this->app->auth()->id());
        } catch (Throwable $e) {
            $this->app->session()->flash('error', $e->getMessage());

            return $this->redirect('/admin/customers');
        }

        return $this->redirectWithSuccess('/admin/customers', 'مشتری بایگانی شد.');
    }
}
