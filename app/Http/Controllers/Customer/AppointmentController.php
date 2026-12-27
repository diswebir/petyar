<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Doctor;
use App\Models\Pet;
use App\Services\AuditService;
use App\Services\BookingService;
use App\Modules\Core\Services\NotificationService;
use App\Services\SettingsService;
use App\Support\Jalali;
use Illuminate\Http\Request;
class AppointmentController extends Controller
{
    private function customer(): Customer { return Customer::where('user_id', auth()->id())->firstOrFail(); }
    public function index(Request $request)
    {
        $customer = $this->customer();
        $filter = $request->query('filter','all');
        $query = Appointment::with(['doctor.user','pet'])->where('customer_id',$customer->id)
            ->orderByDesc('appointment_date')->orderBy('start_time');
        if ($filter === 'upcoming') $query->whereIn('status',['pending','confirmed'])->whereDate('appointment_date','>=',now()->toDateString());
        elseif ($filter === 'history') $query->whereIn('status',['completed','no_show','cancelled']);
        $appointments = $query->paginate(15)->withQueryString();
        return view('customer.appointments.index', compact('appointments','filter'));
    }
    public function create(SettingsService $settings)
    {
        $customer = $this->customer();
        $doctors = Doctor::with('user')->where('is_active',true)->orderBy('id')->get();
        $defaultDoctorId = $customer->preferred_doctor_id;
        return view('customer.appointments.create', [
            'pets' => $customer->pets()->where('is_archived',false)->orderBy('name')->get(),
            'doctors' => $doctors, 'defaultDoctorId' => $defaultDoctorId,
            'duration' => $settings->durationMinutes(),
            'notice' => $settings->get('booking_notice'),
        ]);
    }
    public function availability(Request $request, BookingService $booking)
    {
        $data = $request->validate([
            'doctor_id' => ['required','exists:doctors,id'],
            'date' => ['required','date'],
        ]);
        return response()->json(['busy' => $booking->busyRanges((int) $data['doctor_id'], $data['date'])]);
    }
    public function store(Request $request, BookingService $booking, SettingsService $settings)
    {
        $customer = $this->customer();
        $data = $request->validate([
            'pet_id' => ['nullable','exists:pets,id'],
            'doctor_id' => ['required','exists:doctors,id'],
            'appointment_date' => ['required','date','after_or_equal:today'],
            'start_time' => ['required','date_format:H:i'],
            'reason' => ['nullable','string','max:255'],
        ]);
        if (!empty($data['pet_id'])) {
            $pet = Pet::find($data['pet_id']);
            abort_unless($pet && (int) $pet->customer_id === (int) $customer->id, 404);
        }
        $doctor = Doctor::where('is_active',true)->find($data['doctor_id']);
        abort_unless($doctor, 422, 'پزشک انتخاب‌شده فعال نیست.');
        $duration = $settings->durationMinutes();
        $data['customer_id'] = $customer->id;
        $data['end_time'] = date('H:i', strtotime($data['start_time']) + $duration * 60);
        $data['status'] = 'pending';
        $appointment = $booking->book($data, auth()->id());
        AuditService::log('appointment.booked', $appointment);
        if ($doctor->user) {
            app(NotificationService::class)->notify($doctor->user, 'appointment_created', 'نوبت جدید ثبت شد',
                $customer->full_name . ' · ' . Jalali::formatFa($appointment->appointment_date) . ' ساعت ' . substr((string) $appointment->start_time, 0, 5),
                route('doctor.appointments.show', $appointment));
        }
        return redirect()->route('customer.appointments.show', $appointment)->with('success','نوبت شما ثبت شد و در انتظار تأیید کلینیک است.');
    }
    public function show(Appointment $appointment)
    {
        abort_unless((int) $appointment->customer_id === (int) $this->customer()->id, 404);
        $appointment->load(['doctor.user','pet.type','medicalRecords.doctor.user']);
        return view('customer.appointments.show', compact('appointment'));
    }
    public function cancel(Appointment $appointment)
    {
        abort_unless((int) $appointment->customer_id === (int) $this->customer()->id, 404);
        if (!in_array($appointment->status, ['pending','confirmed'], true)) {
            return back()->withErrors(['status' => 'این نوبت قابل لغو نیست.']);
        }
        $appointment->update(['status' => 'cancelled']);
        AuditService::log('appointment.cancelled', $appointment);
        return back()->with('success','نوبت لغو شد.');
    }
}
