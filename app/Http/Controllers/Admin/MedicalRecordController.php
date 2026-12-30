<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;
class MedicalRecordController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q',''));
        $records = MedicalRecord::query()->with(['pet.customer','doctor.user'])
            ->when($q !== '', fn ($w) => $w->whereHas('pet', fn ($p) => $p->where('name','like',"%{$q}%")))
            ->latest('recorded_at')->latest()->paginate(20)->withQueryString();
        return view('admin.medical-records.index', compact('records','q'));
    }
    public function show(MedicalRecord $medicalRecord)
    {
        $medicalRecord->load(['pet.customer','doctor.user','appointment']);
        return view('admin.medical-records.show', compact('medicalRecord'));
    }
}
