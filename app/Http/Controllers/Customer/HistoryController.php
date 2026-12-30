<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\MedicalRecord;
class HistoryController extends Controller
{
    public function __invoke()
    {
        $customer = Customer::where('user_id', auth()->id())->firstOrFail();
        $petIds = $customer->pets()->pluck('id');
        return view('customer.history', [
            'appointments' => Appointment::with(['doctor.user','pet'])->where('customer_id',$customer->id)
                ->whereIn('status',['completed','no_show','cancelled'])->latest('appointment_date')->latest('start_time')->paginate(15),
            'records' => MedicalRecord::with(['pet','doctor.user'])->whereIn('pet_id',$petIds)
                ->latest('recorded_at')->latest()->take(20)->get(),
        ]);
    }
}
