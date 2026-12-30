<?php
namespace App\Http\Controllers\Doctor;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
class DashboardController extends Controller
{
    public function __invoke()
    {
        $doctor = Doctor::where('user_id', auth()->id())->firstOrFail();
        $today = now()->toDateString();
        return view('doctor.dashboard', [
            'doctor' => $doctor,
            'todayAppointments' => Appointment::with(['customer','pet'])->where('doctor_id',$doctor->id)
                ->whereDate('appointment_date',$today)->orderBy('start_time')->get(),
            'upcoming' => Appointment::with(['customer','pet'])->where('doctor_id',$doctor->id)
                ->whereDate('appointment_date','>=',$today)->whereIn('status',['pending','confirmed'])
                ->orderBy('appointment_date')->orderBy('start_time')->take(5)->get(),
            'pendingCount' => Appointment::where('doctor_id',$doctor->id)->where('status','pending')
                ->whereDate('appointment_date','>=',$today)->count(),
        ]);
    }
}
