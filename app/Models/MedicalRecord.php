<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class MedicalRecord extends Model
{
    use HasFactory;
    protected $fillable = ['appointment_id','pet_id','doctor_id','chief_complaint','diagnosis','treatment','notes','recorded_at','created_by'];
    protected $casts = ['recorded_at'=>'datetime'];
    public function appointment(): BelongsTo { return $this->belongsTo(Appointment::class); }
    public function pet(): BelongsTo { return $this->belongsTo(Pet::class); }
    public function doctor(): BelongsTo { return $this->belongsTo(Doctor::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class,'created_by'); }
}
