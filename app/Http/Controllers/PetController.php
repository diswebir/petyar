<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Services\CustomerService;
use App\Services\PetService;
use Throwable;

final class PetController extends Controller
{
    public function index(Request $request): Response
    {
        $service = new PetService($this->app);

        return $this->view('admin/pets/index', [
            'pets' => $service->paginate($request->string('q'), max(1, $request->int('page', 1)), 15),
            'search' => $request->string('q'),
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->view('admin/pets/form', [
            'pet' => null,
            'types' => (new PetService($this->app))->types(),
            'breeds' => (new PetService($this->app))->breeds(),
            'customers' => (new CustomerService($this->app))->paginate('', 1, 200)['items'],
            'preselectedCustomer' => $request->int('customer_id', 0) ?: null,
        ]);
    }

    public function store(Request $request): Response
    {
        $data = $this->validate($request, [
            'customer_id' => 'required|integer|exists:customers,id',
            'name' => 'required|string|max:80',
            'pet_type_id' => 'required|integer|exists:pet_types,id',
            'breed_id' => 'nullable|integer',
            'gender' => 'required|in:male,female,unknown',
            'birth_date' => 'nullable|string|max:20',
            'weight' => 'nullable|numeric',
            'color' => 'nullable|string|max:50',
            'microchip_code' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:2000',
        ], '/admin/pets/create');

        if ($data instanceof Response) {
            return $data;
        }

        try {
            $pet = (new PetService($this->app))->create(
                $data,
                (int) $this->app->auth()->id(),
                $this->app->auth()->can('pets.override_unvisited_limit')
            );
        } catch (Throwable $e) {
            return $this->redirectWithErrors('/admin/pets/create', ['name' => $e->getMessage()], 'ثبت حیوان انجام نشد.');
        }

        return $this->redirectWithSuccess('/admin/pets/' . $pet['id'], 'حیوان با موفقیت ثبت شد.');
    }

    public function show(Request $request, string $id): Response
    {
        $service = new PetService($this->app);
        $pet = $service->find((int) $id);

        if ($pet === null) {
            $this->notFound('حیوان یافت نشد.');
        }

        return $this->view('admin/pets/show', [
            'pet' => $pet,
            'visits' => $service->visits((int) $id),
            'appointments' => $service->appointments((int) $id),
            'passport' => $service->passport((int) $id),
            'documents' => (new \App\Services\DocumentService($this->app))->forPet((int) $id),
            'insurance' => $service->insurance((int) $id),
            'unvisitedLimit' => $service->unvisitedLimit(),
        ]);
    }

    public function edit(Request $request, string $id): Response
    {
        $service = new PetService($this->app);
        $pet = $service->find((int) $id);

        if ($pet === null) {
            $this->notFound('حیوان یافت نشد.');
        }

        return $this->view('admin/pets/form', [
            'pet' => $pet,
            'types' => $service->types(),
            'breeds' => $service->breeds(),
            'customers' => (new CustomerService($this->app))->paginate('', 1, 200)['items'],
            'preselectedCustomer' => (int) $pet['customer_id'],
        ]);
    }

    public function update(Request $request, string $id): Response
    {
        $data = $this->validate($request, [
            'name' => 'required|string|max:80',
            'pet_type_id' => 'required|integer|exists:pet_types,id',
            'breed_id' => 'nullable|integer',
            'gender' => 'required|in:male,female,unknown',
            'birth_date' => 'nullable|string|max:20',
            'weight' => 'nullable|numeric',
            'color' => 'nullable|string|max:50',
            'microchip_code' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:2000',
        ], '/admin/pets/' . (int) $id . '/edit');

        if ($data instanceof Response) {
            return $data;
        }

        try {
            (new PetService($this->app))->update((int) $id, $data, (int) $this->app->auth()->id());
        } catch (Throwable $e) {
            return $this->redirectWithErrors('/admin/pets/' . (int) $id . '/edit', ['name' => $e->getMessage()], 'ویرایش حیوان انجام نشد.');
        }

        return $this->redirectWithSuccess('/admin/pets/' . (int) $id, 'اطلاعات حیوان به‌روزرسانی شد.');
    }

    public function archive(Request $request, string $id): Response
    {
        try {
            (new PetService($this->app))->archive((int) $id, (int) $this->app->auth()->id());
        } catch (Throwable $e) {
            $this->app->session()->flash('error', $e->getMessage());

            return $this->redirect('/admin/pets/' . (int) $id);
        }

        return $this->redirectWithSuccess('/admin/pets', 'حیوان بایگانی شد.');
    }
}
