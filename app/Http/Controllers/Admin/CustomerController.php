<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Customer;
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
class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q',''));
        $customers = Customer::query()->with(['user','preferredDoctor.user'])
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('customers.first_name','like',"%{$q}%")
                ->orWhere('customers.last_name','like',"%{$q}%")
                ->orWhere('customers.customer_code','like',"%{$q}%")
                ->orWhereHas('user', fn ($u) => $u->where('mobile','like',"%{$q}%")->orWhere('full_name','like',"%{$q}%"))
            ))
            ->latest()->paginate(15)->withQueryString();
        return view('admin.customers.index', compact('customers','q'));
    }
    public function create()
    {
        return view('admin.customers.create', ['doctors' => Doctor::with('user')->where('is_active',true)->orderBy('id')->get()]);
    }
    public function store(Request $request)
    {
        $data = $this->validated($request, false);
        $customer = DB::transaction(function () use ($data, $request) {
            $user = User::create([
                'full_name' => $data['first_name'].' '.$data['last_name'],
                'mobile' => $data['mobile'], 'email' => $data['email'] ?? null, 'username' => $data['username'] ?? null,
                'password' => Hash::make($data['password']), 'is_active' => true, 'must_change_password' => true,
            ]);
            $user->assignRole('customer');
            return Customer::create([
                'user_id' => $user->id, 'customer_code' => Customer::nextCode(),
                'first_name' => $data['first_name'], 'last_name' => $data['last_name'],
                'national_code' => $data['national_code'] ?? null, 'phone_secondary' => $data['phone_secondary'] ?? null,
                'address' => $data['address'] ?? null, 'notes' => $data['notes'] ?? null,
                'preferred_doctor_id' => $data['preferred_doctor_id'] ?? null, 'created_by' => $request->user()->id,
            ]);
        });
        AuditService::log('customer.created', $customer);
        app(NotificationService::class)->notify($customer->user, 'account_created', 'حساب کاربری شما ساخته شد',
            'با شماره موبایل ثبت‌شده وارد شوید؛ در اولین ورود رمز عبور باید تغییر کند.', null, 'success');
        return redirect()->route('admin.customers.show', $customer)->with('success','مشتری جدید ثبت شد.');
    }
    public function show(Customer $customer)
    {
        $customer->load(['user','preferredDoctor.user','pets.type','appointments.doctor.user']);
        $appointments = $customer->appointments()->with(['doctor.user','pet'])->latest('appointment_date')->latest('start_time')->take(20)->get();
        return view('admin.customers.show', compact('customer','appointments'));
    }
    public function edit(Customer $customer)
    {
        $customer->load('user');
        return view('admin.customers.edit', ['customer' => $customer, 'doctors' => Doctor::with('user')->orderBy('id')->get()]);
    }
    public function update(Request $request, Customer $customer)
    {
        $data = $this->validated($request, true, $customer);
        DB::transaction(function () use ($data, $customer) {
            $customer->update([
                'first_name' => $data['first_name'], 'last_name' => $data['last_name'],
                'national_code' => $data['national_code'] ?? null, 'phone_secondary' => $data['phone_secondary'] ?? null,
                'address' => $data['address'] ?? null, 'notes' => $data['notes'] ?? null,
                'preferred_doctor_id' => $data['preferred_doctor_id'] ?? null,
            ]);
            $customer->user()->update([
                'full_name' => $data['first_name'].' '.$data['last_name'],
                'mobile' => $data['mobile'], 'email' => $data['email'] ?? null, 'username' => $data['username'] ?? null,
            ]);
        });
        AuditService::log('customer.updated', $customer);
        return redirect()->route('admin.customers.show', $customer)->with('success','تغییرات مشتری ذخیره شد.');
    }
    public function destroy(Customer $customer)
    {
        // Archive (soft delete) only when there is no upcoming active appointment.
        $hasUpcoming = $customer->appointments()->whereIn('status',['pending','confirmed'])
            ->whereDate('appointment_date','>=',now()->toDateString())->exists();
        if ($hasUpcoming) return back()->withErrors(['customer' => 'این مشتری نوبت فعال آینده دارد؛ ابتدا آن‌ها را لغو کنید.']);
        $customer->delete();
        AuditService::log('customer.archived', $customer);
        return redirect()->route('admin.customers.index')->with('success','مشتری بایگانی شد.');
    }
    private function validated(Request $request, bool $isUpdate, ?Customer $customer = null): array
    {
        $userId = $customer?->user_id;
        $rules = [
            'first_name' => ['required','string','max:80'],
            'last_name' => ['required','string','max:80'],
            'mobile' => ['required','string','max:20', Rule::unique('users','mobile')->ignore($userId)->whereNull('deleted_at')],
            'username' => ['nullable','string','max:80','regex:/^[A-Za-z0-9_.\-]+$/', Rule::unique('users','username')->ignore($userId)],
            'email' => ['nullable','email','max:190', Rule::unique('users','email')->ignore($userId)],
            'national_code' => ['nullable','string','max:15'],
            'phone_secondary' => ['nullable','string','max:20'],
            'address' => ['nullable','string','max:1000'],
            'notes' => ['nullable','string','max:2000'],
            'preferred_doctor_id' => ['nullable','exists:doctors,id'],
        ];
        if (!$isUpdate) $rules['password'] = ['required', PasswordRule::min(8)->letters()->numbers()];
        else $rules['password'] = ['nullable', PasswordRule::min(8)->letters()->numbers()];
        $data = $request->validate($rules, [
            'first_name.required' => 'نام را وارد کنید.',
            'last_name.required' => 'نام خانوادگی را وارد کنید.',
            'mobile.required' => 'شماره موبایل را وارد کنید.',
            'mobile.unique' => 'این شماره موبایل قبلاً ثبت شده است.',
            'password.required' => 'رمز عبور اولیه مشتری را وارد کنید.',
        ]);
        $mobile = Fa::normalizeMobile($data['mobile']);
        if (!$mobile) throw \Illuminate\Validation\ValidationException::withMessages(['mobile' => 'شماره موبایل معتبر نیست (مانند 09123456789).']);
        $data['mobile'] = $mobile;
        if ($isUpdate && empty($data['password'])) unset($data['password']);
        return $data;
    }
}
