<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Doctor;
use App\Models\Pet;
class DashboardController extends Controller
{
    public function __invoke()
    {
        $today = now()->toDateString();
        return view('admin.dashboard', [
            'customersCount' => Customer::count(),
            'petsCount' => Pet::where('is_archived', false)->count(),
            'doctorsCount' => Doctor::where('is_active', true)->count(),
            'todayCount' => Appointment::whereDate('appointment_date', $today)->whereIn('status',['pending','confirmed'])->count(),
            'pendingCount' => Appointment::where('status','pending')->whereDate('appointment_date','>=',$today)->count(),
            'todayAppointments' => Appointment::with(['customer','pet','doctor.user'])
                ->whereDate('appointment_date', $today)->orderBy('start_time')->take(10)->get(),
            'upcoming' => Appointment::with(['customer','pet','doctor.user'])
                ->whereDate('appointment_date','>',$today)->whereIn('status',['pending','confirmed'])
                ->orderBy('appointment_date')->orderBy('start_time')->take(5)->get(),
        ]);
    }
}
