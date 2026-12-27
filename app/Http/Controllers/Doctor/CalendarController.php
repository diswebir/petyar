<?php
namespace App\Http\Controllers\Doctor;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;
class CalendarController extends Controller
{
    public function __invoke(Request $request)
    {
        $doctor = Doctor::where('user_id', auth()->id())->firstOrFail();
        $date = $request->query('date') ?: now()->toDateString();
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $date)) $date = now()->toDateString();
        $appointments = Appointment::with(['customer','pet'])->where('doctor_id',$doctor->id)
            ->whereDate('appointment_date',$date)->orderBy('start_time')->get();
        return view('doctor.calendar', compact('appointments','date','doctor'));
    }
}
