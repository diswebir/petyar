<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Doctor;
use App\Services\AuditService;
use App\Services\BookingService;
use App\Services\SettingsService;
use Illuminate\Http\Request;
class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status'); $date = $request->query('date'); $doctorId = $request->query('doctor_id');
        $appointments = Appointment::query()->with(['customer','pet','doctor.user'])
            ->when($status, fn ($q) => $q->where('status',$status))
            ->when($date, fn ($q) => $q->whereDate('appointment_date',$date))
            ->when($doctorId, fn ($q) => $q->where('doctor_id',$doctorId))
            ->orderByDesc('appointment_date')->orderBy('start_time')->paginate(20)->withQueryString();
        return view('admin.appointments.index', [
            'appointments' => $appointments, 'status' => $status, 'date' => $date, 'doctorId' => $doctorId,
            'doctors' => Doctor::with('user')->where('is_active',true)->get(),
            'statuses' => Appointment::STATUS_LABELS,
        ]);
    }
    public function create(Request $request, SettingsService $settings)
    {
        return view('admin.appointments.create', [
            'customers' => Customer::with('pets')->orderBy('last_name')->get(),
            'doctors' => Doctor::with('user')->where('is_active',true)->get(),
            'customerId' => $request->query('customer_id'), 'doctorId' => $request->query('doctor_id'),
            'duration' => $settings->durationMinutes(),
        ]);
    }
    public function store(Request $request, BookingService $booking)
    {
        $data = $request->validate([
            'customer_id' => ['required','exists:customers,id'],
            'pet_id' => ['nullable','exists:pets,id'],
            'doctor_id' => ['required','exists:doctors,id'],
            'appointment_date' => ['required','date','after_or_equal:today'],
            'start_time' => ['required','date_format:H:i'],
            'reason' => ['nullable','string','max:255'],
            'notes' => ['nullable','string','max:1000'],
        ]);
        $duration = app(SettingsService::class)->durationMinutes();
        $end = date('H:i', strtotime($data['start_time']) + $duration * 60);
        $data['end_time'] = $end; $data['status'] = 'confirmed';
        // Pet must belong to the chosen customer.
        if (!empty($data['pet_id'])) {
            $pet = \App\Models\Pet::find($data['pet_id']);
            if (!$pet || (int) $pet->customer_id !== (int) $data['customer_id']) {
                throw \Illuminate\Validation\ValidationException::withMessages(['pet_id' => 'حیوان انتخاب‌شده متعلق به این مشتری نیست.']);
            }
        }
        $appointment = $booking->book($data, $request->user()->id);
        AuditService::log('appointment.booked', $appointment);
        return redirect()->route('admin.appointments.show', $appointment)->with('success','نوبت با موفقیت ثبت شد.');
    }
    public function show(Appointment $appointment)
    {
        $appointment->load(['customer.user','pet.type','doctor.user','medicalRecords.doctor.user']);
        return view('admin.appointments.show', compact('appointment'));
    }
    public function edit(Appointment $appointment)
    {
        return view('admin.appointments.edit', ['appointment' => $appointment, 'statuses' => Appointment::STATUS_LABELS]);
    }
    public function update(Request $request, Appointment $appointment)
    {
        $data = $request->validate(['status' => ['required','in:pending,confirmed,cancelled,completed,no_show']]);
        $appointment->update($data);
        AuditService::log('appointment.status_updated', $appointment, 'وضعیت: '.$data['status']);
        return redirect()->route('admin.appointments.show', $appointment)->with('success','وضعیت نوبت به‌روز شد.');
    }
}
