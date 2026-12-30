<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use App\Services\PetService;
use Throwable;

final class CustomerPetController extends Controller
{
    public function index(Request $request): Response
    {
        $customer = current_customer();
        $service = new PetService($this->app);

        return $this->view('customer/pets/index', [
            'customer' => $customer,
            'pets' => $service->forCustomer((int) $customer['id']),
            'unvisited' => $service->unvisitedCount((int) $customer['id']),
            'limit' => $service->unvisitedLimit(),
        ]);
    }

    public function create(Request $request): Response
    {
        $customer = current_customer();
        $service = new PetService($this->app);

        if ($service->unvisitedCount((int) $customer['id']) >= $service->unvisitedLimit()) {
            $this->app->session()->flash('error', 'سقف حیوانات ویزیت‌نشده شما تکمیل شده است. برای افزودن حیوان جدید، ابتدا یکی از حیوانات را ویزیت کنید.');

            return $this->redirect('/customer/pets');
        }

        return $this->view('customer/pets/form', [
            'pet' => null,
            'types' => $service->types(),
            'breeds' => $service->breeds(),
        ]);
    }

    public function store(Request $request): Response
    {
        $customer = current_customer();
        $data = $this->validate($request, [
            'name' => 'required|string|max:80',
            'pet_type_id' => 'required|integer|exists:pet_types,id',
            'breed_id' => 'nullable|integer',
            'gender' => 'required|in:male,female,unknown',
            'birth_date' => 'nullable|string|max:20',
            'weight' => 'nullable|numeric',
            'color' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:1000',
        ], '/customer/pets/create');

        if ($data instanceof Response) {
            return $data;
        }

        $data['customer_id'] = (int) $customer['id'];

        try {
            $pet = (new PetService($this->app))->create($data, (int) $this->app->auth()->id());
        } catch (Throwable $e) {
            return $this->redirectWithErrors('/customer/pets/create', ['name' => $e->getMessage()], 'ثبت حیوان انجام نشد.');
        }

        return $this->redirectWithSuccess('/customer/pets/' . $pet['id'], 'حیوان جدید ثبت شد.');
    }

    public function show(Request $request, string $id): Response
    {
        $customer = current_customer();
        $service = new PetService($this->app);
        $pet = $service->find((int) $id);

        if ($pet === null || (int) $pet['customer_id'] !== (int) $customer['id']) {
            $this->notFound('حیوان یافت نشد.');
        }

        return $this->view('customer/pets/show', [
            'pet' => $pet,
            'visits' => $service->visits((int) $id),
            'appointments' => $service->appointments((int) $id),
            'passport' => $service->passport((int) $id),
            'documents' => (new \App\Services\DocumentService($this->app))->forPet((int) $id),
            'insurance' => $service->insurance((int) $id),
        ]);
    }

    public function edit(Request $request, string $id): Response
    {
        $customer = current_customer();
        $service = new PetService($this->app);
        $pet = $service->find((int) $id);

        if ($pet === null || (int) $pet['customer_id'] !== (int) $customer['id']) {
            $this->notFound('حیوان یافت نشد.');
        }

        return $this->view('customer/pets/form', [
            'pet' => $pet,
            'types' => $service->types(),
            'breeds' => $service->breeds(),
        ]);
    }

    public function update(Request $request, string $id): Response
    {
        $customer = current_customer();
        $service = new PetService($this->app);
        $pet = $service->find((int) $id);

        if ($pet === null || (int) $pet['customer_id'] !== (int) $customer['id']) {
            $this->notFound('حیوان یافت نشد.');
        }

        $data = $this->validate($request, [
            'name' => 'required|string|max:80',
            'pet_type_id' => 'required|integer|exists:pet_types,id',
            'breed_id' => 'nullable|integer',
            'gender' => 'required|in:male,female,unknown',
            'birth_date' => 'nullable|string|max:20',
            'weight' => 'nullable|numeric',
            'color' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:1000',
        ], '/customer/pets/' . (int) $id . '/edit');

        if ($data instanceof Response) {
            return $data;
        }

        try {
            $service->update((int) $id, $data, (int) $this->app->auth()->id());
        } catch (Throwable $e) {
            return $this->redirectWithErrors('/customer/pets/' . (int) $id . '/edit', ['name' => $e->getMessage()], 'ویرایش حیوان انجام نشد.');
        }

        return $this->redirectWithSuccess('/customer/pets/' . (int) $id, 'اطلاعات حیوان به‌روزرسانی شد.');
    }

    public function archive(Request $request, string $id): Response
    {
        $customer = current_customer();
        $service = new PetService($this->app);
        $pet = $service->find((int) $id);

        if ($pet === null || (int) $pet['customer_id'] !== (int) $customer['id']) {
            $this->notFound('حیوان یافت نشد.');
        }

        try {
            $service->archive((int) $id, (int) $this->app->auth()->id());
        } catch (Throwable $e) {
            $this->app->session()->flash('error', $e->getMessage());

            return $this->redirect('/customer/pets/' . (int) $id);
        }

        return $this->redirectWithSuccess('/customer/pets', 'حیوان بایگانی شد.');
    }
}
