<?php
namespace App\Http\Controllers\Doctor;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Pet;
use App\Modules\Core\Services\NotificationService;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class MedicalRecordController extends Controller
{
    private function doctor(): Doctor { return Doctor::where('user_id', auth()->id())->firstOrFail(); }
    public function index()
    {
        $doctor = $this->doctor();
        $records = MedicalRecord::with(['pet.customer'])->where('doctor_id',$doctor->id)
            ->latest('recorded_at')->latest()->paginate(20);
        return view('doctor.medical-records.index', compact('records'));
    }
    public function create(Request $request)
    {
        $doctor = $this->doctor();
        $appointment = null; $pet = null;
        if ($request->filled('appointment_id')) {
            $appointment = Appointment::where('doctor_id',$doctor->id)->findOrFail($request->query('appointment_id'));
            abort_if(in_array($appointment->status, ['cancelled'], true), 422, 'این نوبت لغوشده است.');
            $pet = $appointment->pet;
        }
        $pets = Pet::query()->when($appointment, fn ($q) => $q->whereKey($appointment->pet_id))
            ->whereHas('appointments', fn ($q) => $q->where('doctor_id',$doctor->id))
            ->with('customer')->orderBy('name')->get();
        return view('doctor.medical-records.create', compact('appointment','pet','pets','doctor'));
    }
    public function store(Request $request)
    {
        $doctor = $this->doctor();
        $data = $request->validate([
            'appointment_id' => ['nullable','exists:appointments,id'],
            'pet_id' => ['required','exists:pets,id'],
            'chief_complaint' => ['nullable','string','max:1000'],
            'diagnosis' => ['nullable','string','max:2000'],
            'treatment' => ['nullable','string','max:2000'],
            'notes' => ['nullable','string','max:2000'],
        ]);
        $pet = Pet::findOrFail($data['pet_id']);
        $appointment = null;
        if (!empty($data['appointment_id'])) {
            $appointment = Appointment::where('doctor_id',$doctor->id)->findOrFail($data['appointment_id']);
            abort_unless($pet->appointments()->whereKey($appointment->id)->exists() || (int) $appointment->pet_id === (int) $pet->id, 404);
        } else {
            $has = $pet->appointments()->where('doctor_id',$doctor->id)->exists()
                || ((int) ($pet->customer?->preferred_doctor_id ?? 0) === (int) $doctor->id);
            abort_unless($has, 404);
        }
        $record = DB::transaction(function () use ($data, $doctor, $appointment) {
            $record = MedicalRecord::create([
                'appointment_id' => $appointment?->id,
                'pet_id' => $data['pet_id'],
                'doctor_id' => $doctor->id,
                'chief_complaint' => $data['chief_complaint'] ?? null,
                'diagnosis' => $data['diagnosis'] ?? null,
                'treatment' => $data['treatment'] ?? null,
                'notes' => $data['notes'] ?? null,
                'recorded_at' => now(),
                'created_by' => auth()->id(),
            ]);
            if ($appointment && in_array($appointment->status, ['pending','confirmed'], true)) {
                $appointment->update(['status' => 'completed']);
            }
            return $record;
        });
        AuditService::log('medical_record.created', $record);
        $ownerUser = $pet->customer?->user;
        if ($ownerUser) {
            app(NotificationService::class)->notify($ownerUser, 'medical_record_created', 'پرونده پزشکی جدید ثبت شد',
                'برای حیوان ' . $pet->name . ($record->diagnosis ? ' · تشخیص: ' . $record->diagnosis : ''),
                route('customer.pets.show', $pet), 'success');
        }
        return redirect()->route('doctor.medical.show', $record)->with('success','پرونده پزشکی ثبت شد و نوبت مرتبط انجام‌شده علامت خورد.');
    }
    public function show(MedicalRecord $medicalRecord)
    {
        $doctor = $this->doctor();
        abort_unless((int) $medicalRecord->doctor_id === (int) $doctor->id, 404);
        $medicalRecord->load(['pet.customer','appointment.customer']);
        return view('doctor.medical-records.show', compact('medicalRecord'));
    }
}
