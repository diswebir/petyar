<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Pet;
use App\Models\PetType;
use App\Services\AuditService;
use Illuminate\Http\Request;
class PetController extends Controller
{
    private function customer(): Customer { return Customer::where('user_id', auth()->id())->firstOrFail(); }
    private function ownPet(Pet $pet): Pet
    {
        abort_unless((int) $pet->customer_id === (int) $this->customer()->id, 404);
        return $pet;
    }
    public function index()
    {
        $pets = $this->customer()->pets()->with('type')->where('is_archived',false)->latest()->get();
        return view('customer.pets.index', compact('pets'));
    }
    public function create()
    {
        return view('customer.pets.create', ['pet' => new Pet(), 'types' => PetType::active()->orderBy('name_fa')->get()]);
    }
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['customer_id'] = $this->customer()->id;
        $pet = Pet::create($data);
        AuditService::log('pet.created', $pet);
        return redirect()->route('customer.pets.show', $pet)->with('success','حیوان جدید ثبت شد.');
    }
    public function show(Pet $pet)
    {
        $this->ownPet($pet);
        $pet->load(['type','files']);
        $records = $pet->medicalRecords()->with('doctor.user')->latest('recorded_at')->get();
        $appointments = $pet->appointments()->with('doctor.user')->latest('appointment_date')->latest('start_time')->take(15)->get();
        return view('customer.pets.show', compact('pet','records','appointments'));
    }
    public function edit(Pet $pet)
    {
        $this->ownPet($pet);
        return view('customer.pets.edit', ['pet' => $pet, 'types' => PetType::active()->orderBy('name_fa')->get()]);
    }
    public function update(Request $request, Pet $pet)
    {
        $this->ownPet($pet);
        $pet->update($this->validated($request));
        AuditService::log('pet.updated', $pet);
        return redirect()->route('customer.pets.show', $pet)->with('success','تغییرات حیوان ذخیره شد.');
    }
    public function destroy(Pet $pet)
    {
        $this->ownPet($pet);
        $hasUpcoming = $pet->appointments()->whereIn('status',['pending','confirmed'])
            ->whereDate('appointment_date','>=',now()->toDateString())->exists();
        if ($hasUpcoming) return back()->withErrors(['pet' => 'این حیوان نوبت فعال آینده دارد؛ ابتدا نوبت را لغو کنید.']);
        $pet->update(['is_archived' => true]); $pet->delete();
        AuditService::log('pet.archived', $pet);
        return redirect()->route('customer.pets.index')->with('success','حیوان بایگانی شد.');
    }
    private function validated(Request $request): array
    {
        return $request->validate([
            'pet_type_id' => ['nullable','exists:pet_types,id'],
            'name' => ['required','string','max:100'],
            'breed' => ['nullable','string','max:100'],
            'gender' => ['nullable','in:male,female,unknown'],
            'birth_date' => ['nullable','date','before_or_equal:today'],
            'color' => ['nullable','string','max:60'],
            'description' => ['nullable','string','max:1000'],
        ], ['name.required' => 'نام حیوان را وارد کنید.']);
    }
}
