<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Services\SettingsService;
use Illuminate\Http\Request;
class SettingController extends Controller
{
    public function index(SettingsService $settings)
    {
        return view('admin.settings.index', ['values' => $settings->all()]);
    }
    public function update(Request $request, SettingsService $settings)
    {
        $data = $request->validate([
            'clinic_name' => ['required','string','max:150'],
            'clinic_phone' => ['nullable','string','max:20'],
            'clinic_address' => ['nullable','string','max:500'],
            'brand_color' => ['required','string','regex:/^#[0-9a-fA-F]{6}$/'],
            'appointment_duration_minutes' => ['required','in:10,15,20,30,45,60'],
            'booking_notice' => ['nullable','string','max:500'],
            'admin_ip_whitelist_enabled' => ['nullable','in:0,1'],
            'admin_ip_whitelist' => ['nullable','string','max:1000'],
        ]);
        $settings->setMany($data);
        AuditService::log('settings.updated');
        return back()->with('success','تنظیمات ذخیره شد.');
    }
}
