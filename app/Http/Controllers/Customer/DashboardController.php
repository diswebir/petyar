<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Customer;
class DashboardController extends Controller
{
    public function __invoke()
    {
        $customer = Customer::where('user_id', auth()->id())->firstOrFail();
        return view('customer.dashboard', [
            'customer' => $customer,
            'petsCount' => $customer->pets()->where('is_archived',false)->count(),
            'upcoming' => Appointment::with(['doctor.user','pet'])->where('customer_id',$customer->id)->upcoming()->take(5)->get(),
            'upcomingCount' => Appointment::where('customer_id',$customer->id)->upcoming()->count(),
            'history' => Appointment::with(['doctor.user','pet'])->where('customer_id',$customer->id)
                ->whereIn('status',['completed','no_show','cancelled'])->latest('appointment_date')->latest('start_time')->take(5)->get(),
        ]);
    }
}
