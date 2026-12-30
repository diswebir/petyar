<?php
namespace App\Modules\Auth\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class RoleRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        $isStore = $this->isMethod('POST');
        $roleId = $this->route('role')?->id;
        return [
            'name_fa' => ['required', 'string', 'max:100', Rule::unique('roles', 'name_fa')->ignore($roleId)],
            'slug' => $isStore
                ? ['required', 'string', 'max:60', 'regex:/^[a-z][a-z0-9_-]*$/', Rule::unique('roles', 'slug')]
                : ['nullable', 'string'],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ];
    }
    public function messages(): array
    {
        return [
            'name_fa.required' => 'نام نقش را وارد کنید.',
            'name_fa.unique' => 'نقشی با این نام وجود دارد.',
            'slug.required' => 'شناسه انگلیسی نقش را وارد کنید.',
            'slug.regex' => 'شناسه نقش باید با حرف انگلیسی شروع شود و فقط حرف، عدد، خط تیره و زیرخط داشته باشد.',
            'slug.unique' => 'نقشی با این شناسه وجود دارد.',
        ];
    }
}
