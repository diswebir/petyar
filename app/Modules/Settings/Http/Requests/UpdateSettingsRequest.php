<?php
namespace App\Modules\Settings\Http\Requests;
use App\Modules\Auth\Services\PermissionService;
use Illuminate\Foundation\Http\FormRequest;
class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        return $user !== null && app(PermissionService::class)->userHasPermission($user, 'settings.manage');
    }
    public function rules(): array
    {
        return [
            'settings' => ['nullable', 'array'],
            'settings.*' => ['nullable'],
            // Legacy flat payload (pre-P06 form + existing clients).
            'clinic_name' => ['sometimes', 'string', 'min:2', 'max:150'],
            'clinic_phone' => ['sometimes', 'nullable', 'string', 'max:20'],
            'clinic_address' => ['sometimes', 'nullable', 'string', 'max:500'],
            'brand_color' => ['sometimes', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'appointment_duration_minutes' => ['sometimes', 'in:10,15,20,30,45,60'],
            'booking_notice' => ['sometimes', 'nullable', 'string', 'max:500'],
            'admin_ip_whitelist_enabled' => ['sometimes', 'nullable', 'in:0,1'],
            'admin_ip_whitelist' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ];
    }
    public function messages(): array
    {
        return [
            'clinic_name.min' => 'نام کلینیک حداقل ۲ حرف باشد.',
            'brand_color.regex' => 'رنگ برند باید کد HEX معتبر شش‌رقمی باشد.',
        ];
    }
}
