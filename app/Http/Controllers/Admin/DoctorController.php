<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\User;
use App\Modules\Core\Services\NotificationService;
use App\Services\AuditService;
use App\Support\Fa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;
class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with('user')->withCount('appointments')->orderBy('id')->paginate(15);
        return view('admin.doctors.index', compact('doctors'));
    }
    public function create() { return view('admin.doctors.create'); }
    public function store(Request $request)
    {
        $data = $this->validated($request, false);
        $doctor = DB::transaction(function () use ($data) {
            $user = User::create([
                'full_name' => $data['full_name'], 'mobile' => $data['mobile'],
                'username' => $data['username'] ?? null, 'email' => $data['email'] ?? null,
                'password' => Hash::make($data['password']), 'is_active' => $data['is_active'] ?? true,
                'must_change_password' => true,
            ]);
            $user->assignRole('doctor');
            return Doctor::create([
                'user_id' => $user->id, 'medical_code' => $data['medical_code'] ?? null,
                'specialty_fa' => $data['specialty_fa'] ?? null, 'phone' => $data['phone'] ?? null,
                'bio' => $data['bio'] ?? null, 'is_active' => $data['is_active'] ?? true,
            ]);
        });
        AuditService::log('doctor.created', $doctor);
        app(NotificationService::class)->notify($doctor->user, 'account_created', 'حساب پزشک شما ساخته شد',
            'با شماره موبایل ثبت‌شده وارد شوید؛ در اولین ورود رمز عبور باید تغییر کند.', null, 'success');
        return redirect()->route('admin.doctors.show', $doctor)->with('success','پزشک جدید ثبت شد.');
    }
    public function show(Doctor $doctor)
    {
        $doctor->load('user');
        $appointments = $doctor->appointments()->with(['customer','pet'])->latest('appointment_date')->latest('start_time')->take(20)->get();
        return view('admin.doctors.show', compact('doctor','appointments'));
    }
    public function edit(Doctor $doctor) { $doctor->load('user'); return view('admin.doctors.edit', compact('doctor')); }
    public function update(Request $request, Doctor $doctor)
    {
        $data = $this->validated($request, true, $doctor);
        DB::transaction(function () use ($data, $doctor) {
            $doctor->update([
                'medical_code' => $data['medical_code'] ?? null, 'specialty_fa' => $data['specialty_fa'] ?? null,
                'phone' => $data['phone'] ?? null, 'bio' => $data['bio'] ?? null, 'is_active' => $data['is_active'] ?? true,
            ]);
            $attrs = ['full_name' => $data['full_name'], 'mobile' => $data['mobile'], 'username' => $data['username'] ?? null,
                'email' => $data['email'] ?? null, 'is_active' => $data['is_active'] ?? true];
            if (!empty($data['password'])) { $attrs['password'] = Hash::make($data['password']); }
            $doctor->user()->update($attrs);
        });
        AuditService::log('doctor.updated', $doctor);
        return redirect()->route('admin.doctors.show', $doctor)->with('success','تغییرات پزشک ذخیره شد.');
    }
    private function validated(Request $request, bool $isUpdate, ?Doctor $doctor = null): array
    {
        $userId = $doctor?->user_id;
        $rules = [
            'full_name' => ['required','string','max:150'],
            'mobile' => ['required','string','max:20', Rule::unique('users','mobile')->ignore($userId)->whereNull('deleted_at')],
            'username' => ['nullable','string','max:80','regex:/^[A-Za-z0-9_.\-]+$/', Rule::unique('users','username')->ignore($userId)],
            'email' => ['nullable','email','max:190', Rule::unique('users','email')->ignore($userId)],
            'medical_code' => ['nullable','string','max:60'],
            'specialty_fa' => ['nullable','string','max:120'],
            'phone' => ['nullable','string','max:20'],
            'bio' => ['nullable','string','max:1000'],
            'is_active' => ['nullable','boolean'],
        ];
        $rules['password'] = $isUpdate ? ['nullable', PasswordRule::min(8)->letters()->numbers()] : ['required', PasswordRule::min(8)->letters()->numbers()];
        $data = $request->validate($rules);
        $data['is_active'] = $request->boolean('is_active');
        $mobile = Fa::normalizeMobile($data['mobile']);
        if (!$mobile) throw \Illuminate\Validation\ValidationException::withMessages(['mobile' => 'شماره موبایل معتبر نیست.']);
        $data['mobile'] = $mobile;
        return $data;
    }
}
