<?php
namespace App\Http\Controllers\Doctor;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Doctor;
use App\Models\Pet;
use Illuminate\Http\Request;
class CustomerController extends Controller
{
    private function doctor(): Doctor { return Doctor::where('user_id', auth()->id())->firstOrFail(); }
    private function assertCustomerAccess(Customer $customer): void
    {
        $doctor = $this->doctor();
        $has = Appointment::where('doctor_id',$doctor->id)->where('customer_id',$customer->id)->exists()
            || (int) $customer->preferred_doctor_id === (int) $doctor->id;
        abort_unless($has, 404);
    }
    public function index(Request $request)
    {
        $doctor = $this->doctor();
        $q = trim((string) $request->query('q',''));
        $customerIds = Appointment::where('doctor_id',$doctor->id)->distinct()->pluck('customer_id');
        $customers = Customer::query()->with('user')->whereIn('id', $customerIds)
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('first_name','like',"%{$q}%")->orWhere('last_name','like',"%{$q}%")
                ->orWhereHas('user', fn ($u) => $u->where('mobile','like',"%{$q}%"))))
            ->orderBy('last_name')->paginate(15)->withQueryString();
        return view('doctor.customers.index', compact('customers','q'));
    }
    public function show(Customer $customer)
    {
        $this->assertCustomerAccess($customer);
        $doctor = $this->doctor();
        $customer->load(['user','pets.type']);
        $appointments = $customer->appointments()->with('pet')->where('doctor_id',$doctor->id)
            ->latest('appointment_date')->latest('start_time')->take(20)->get();
        return view('doctor.customers.show', compact('customer','appointments'));
    }
    public function showPet(Pet $pet)
    {
        $doctor = $this->doctor();
        $has = Appointment::where('doctor_id',$doctor->id)->where('pet_id',$pet->id)->exists()
            || ($pet->customer && (int) $pet->customer->preferred_doctor_id === (int) $doctor->id);
        abort_unless($has, 404);
        $pet->load(['customer.user','type']);
        $records = $pet->medicalRecords()->with('doctor.user')->latest('recorded_at')->get();
        $appointments = $pet->appointments()->where('doctor_id',$doctor->id)->latest('appointment_date')->latest('start_time')->take(20)->get();
        return view('doctor.pets.show', compact('pet','records','appointments'));
    }
}
