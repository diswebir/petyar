<?php
namespace App\Modules\Auth\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password as PasswordRule;
class ChangePasswordRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required', 'confirmed',
                PasswordRule::min(8)->letters()->numbers(),
                'different:current_password',
            ],
        ];
    }
    public function messages(): array
    {
        return [
            'current_password.required' => 'رمز عبور فعلی را وارد کنید.',
            'current_password.current_password' => 'رمز عبور فعلی صحیح نیست.',
            'password.confirmed' => 'تکرار رمز عبور مطابق نیست.',
            'password.min' => 'رمز عبور حداقل ۸ حرف باشد و حرف و عدد داشته باشد.',
            'password.different' => 'رمز عبور جدید باید با رمز فعلی متفاوت باشد.',
        ];
    }
}
