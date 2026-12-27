<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Pet;
use App\Models\PetType;
use App\Services\AuditService;
use Illuminate\Http\Request;
class PetController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q',''));
        $pets = Pet::query()->with(['customer','type'])
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('pets.name','like',"%{$q}%")
                ->orWhereHas('customer', fn ($c) => $c->where('first_name','like',"%{$q}%")->orWhere('last_name','like',"%{$q}%"))))
            ->latest()->paginate(15)->withQueryString();
        return view('admin.pets.index', compact('pets','q'));
    }
    public function create(Request $request)
    {
        return view('admin.pets.create', [
            'pet' => new Pet(),
            'customers' => Customer::orderBy('last_name')->get(),
            'types' => PetType::active()->orderBy('name_fa')->get(),
            'customerId' => $request->query('customer_id'),
        ]);
    }
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $pet = Pet::create($data);
        AuditService::log('pet.created', $pet);
        return redirect()->route('admin.pets.show', $pet)->with('success','حیوان جدید ثبت شد.');
    }
    public function show(Pet $pet)
    {
        $pet->load(['customer.user','customer.preferredDoctor.user','type','medicalRecords.doctor.user','appointments.doctor.user','files']);
        $records = $pet->medicalRecords()->with('doctor.user')->latest('recorded_at')->get();
        return view('admin.pets.show', compact('pet','records'));
    }
    public function edit(Pet $pet)
    {
        return view('admin.pets.edit', [
            'pet' => $pet,
            'customers' => Customer::orderBy('last_name')->get(),
            'types' => PetType::active()->orderBy('name_fa')->get(),
        ]);
    }
    public function update(Request $request, Pet $pet)
    {
        $pet->update($this->validated($request));
        AuditService::log('pet.updated', $pet);
        return redirect()->route('admin.pets.show', $pet)->with('success','تغییرات حیوان ذخیره شد.');
    }
    public function destroy(Pet $pet)
    {
        $pet->update(['is_archived' => true]);
        $pet->delete();
        AuditService::log('pet.archived', $pet);
        return redirect()->route('admin.pets.index')->with('success','حیوان بایگانی شد.');
    }
    private function validated(Request $request): array
    {
        return $request->validate([
            'customer_id' => ['required','exists:customers,id'],
            'pet_type_id' => ['nullable','exists:pet_types,id'],
            'name' => ['required','string','max:100'],
            'breed' => ['nullable','string','max:100'],
            'gender' => ['nullable','in:male,female,unknown'],
            'birth_date' => ['nullable','date','before_or_equal:today'],
            'color' => ['nullable','string','max:60'],
            'description' => ['nullable','string','max:1000'],
        ], ['customer_id.required' => 'مشتری را انتخاب کنید.', 'name.required' => 'نام حیوان را وارد کنید.']);
    }
}
