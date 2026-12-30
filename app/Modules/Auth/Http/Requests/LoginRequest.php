<?php
namespace App\Modules\Auth\Http\Requests;
use App\Support\Fa;
use Illuminate\Foundation\Http\FormRequest;
class LoginRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'identifier' => ['required', 'string', 'max:80'],
            'password' => ['required', 'string'],
        ];
    }
    public function messages(): array
    {
        return [
            'identifier.required' => 'شماره موبایل یا نام کاربری را وارد کنید.',
            'password.required' => 'رمز عبور را وارد کنید.',
        ];
    }
    /** Normalize Persian/Arabic digits to English for a stable throttle/find key. */
    public function normalizedIdentifier(): string
    {
        $v = (string) $this->input('identifier');
        return trim(Fa::toEnglishDigits($v) ?? $v);
    }
}
