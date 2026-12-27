<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Services\AuditService;
use App\Support\Fa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class ProfileController extends Controller
{
    public function edit()
    {
        $customer = Customer::where('user_id', auth()->id())->firstOrFail();
        $customer->load('user');
        return view('customer.profile.edit', compact('customer'));
    }
    public function update(Request $request)
    {
        $customer = Customer::where('user_id', auth()->id())->firstOrFail();
        $data = $request->validate([
            'full_name' => ['required','string','max:150'],
            'mobile' => ['required','string','max:20', Rule::unique('users','mobile')->ignore(auth()->id())],
            'phone_secondary' => ['nullable','string','max:20'],
            'national_code' => ['nullable','string','max:15'],
            'address' => ['nullable','string','max:1000'],
        ]);
        $mobile = Fa::normalizeMobile($data['mobile']);
        if (!$mobile) throw \Illuminate\Validation\ValidationException::withMessages(['mobile' => 'شماره موبایل معتبر نیست.']);
        $parts = preg_split('/\s+/u', trim($data['full_name']), 2) ?: [];
        $customer->update([
            'first_name' => $parts[0] ?? $data['full_name'],
            'last_name' => $parts[1] ?? '',
            'phone_secondary' => $data['phone_secondary'] ?? null,
            'national_code' => $data['national_code'] ?? null,
            'address' => $data['address'] ?? null,
        ]);
        $customer->user()->update(['full_name' => $data['full_name'], 'mobile' => $mobile]);
        AuditService::log('customer.profile_updated', $customer);
        return back()->with('success','پروفایل به‌روز شد.');
    }
}
