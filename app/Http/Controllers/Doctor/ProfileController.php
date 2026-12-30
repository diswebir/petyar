<?php
namespace App\Http\Controllers\Doctor;
use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Services\AuditService;
use Illuminate\Http\Request;
class ProfileController extends Controller
{
    public function edit()
    {
        $doctor = Doctor::where('user_id', auth()->id())->firstOrFail();
        $doctor->load('user');
        return view('doctor.profile.edit', compact('doctor'));
    }
    public function update(Request $request)
    {
        $doctor = Doctor::where('user_id', auth()->id())->firstOrFail();
        $data = $request->validate([
            'full_name' => ['required','string','max:150'],
            'medical_code' => ['nullable','string','max:60'],
            'specialty_fa' => ['nullable','string','max:120'],
            'phone' => ['nullable','string','max:20'],
            'bio' => ['nullable','string','max:1000'],
        ]);
        $doctor->update(\Illuminate\Support\Arr::except($data, ['full_name']));
        $doctor->user()->update(['full_name' => $data['full_name']]);
        AuditService::log('doctor.profile_updated', $doctor);
        return back()->with('success','پروفایل به‌روز شد.');
    }
}
