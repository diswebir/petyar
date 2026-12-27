<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\PetType;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class PetTypeController extends Controller
{
    public function index() { return view('admin.pet-types.index', ['types' => PetType::withCount('pets')->orderBy('id')->get()]); }
    public function store(Request $request)
    {
        $data = $request->validate(['name_fa' => ['required','string','max:80','unique:pet_types,name_fa']]);
        $type = PetType::create($data + ['is_active' => true]);
        AuditService::log('pet_type.created', $type);
        return back()->with('success','نوع حیوان اضافه شد.');
    }
    public function update(Request $request, PetType $petType)
    {
        $data = $request->validate(['name_fa' => ['required','string','max:80', Rule::unique('pet_types','name_fa')->ignore($petType->id)]]);
        $petType->update($data + ['is_active' => $request->boolean('is_active')]);
        AuditService::log('pet_type.updated', $petType);
        return back()->with('success','تغییرات ذخیره شد.');
    }
}
