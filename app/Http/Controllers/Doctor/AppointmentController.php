<?php
namespace App\Http\Controllers\Doctor;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Modules\Core\Services\NotificationService;
use App\Services\AuditService;
use Illuminate\Http\Request;
class AppointmentController extends Controller
{
    private function doctor(): Doctor { return Doctor::where('user_id', auth()->id())->firstOrFail(); }
    private function ownAppointment(Appointment $appointment): Appointment
    {
        $doctor = $this->doctor();
        abort_unless((int) $appointment->doctor_id === (int) $doctor->id, 404);
        return $appointment;
    }
    public function index(Request $request)
    {
        $doctor = $this->doctor();
        $status = $request->query('status'); $date = $request->query('date');
        $appointments = Appointment::with(['customer','pet'])->where('doctor_id',$doctor->id)
            ->when($status, fn ($q) => $q->where('status',$status))
            ->when($date, fn ($q) => $q->whereDate('appointment_date',$date))
            ->orderByDesc('appointment_date')->orderBy('start_time')->paginate(20)->withQueryString();
        return view('doctor.appointments.index', compact('appointments','status','date') + ['statuses' => Appointment::STATUS_LABELS]);
    }
    public function show(Appointment $appointment)
    {
        $this->ownAppointment($appointment);
        $appointment->load(['customer','pet.type','medicalRecords']);
        return view('doctor.appointments.show', compact('appointment'));
    }
    public function update(Request $request, Appointment $appointment)
    {
        $this->ownAppointment($appointment);
        $data = $request->validate(['status' => ['required','in:confirmed,cancelled,completed,no_show']]);
        if (in_array($appointment->status, ['cancelled','completed','no_show'], true)) {
            return back()->withErrors(['status' => 'نوبت نهایی‌شده قابل تغییر نیست.']);
        }
        $appointment->update($data);
        AuditService::log('appointment.status_updated', $appointment, 'doctor: '.$data['status']);
        if ($appointment->customer?->user) {
            app(NotificationService::class)->notify($appointment->customer->user, 'appointment_status_changed', 'وضعیت نوبت به‌روز شد',
                'وضعیت جدید: ' . (Appointment::STATUS_LABELS[$data['status']] ?? $data['status']),
                route('customer.appointments.show', $appointment));
        }
        return back()->with('success','وضعیت نوبت به‌روز شد.');
    }
}
