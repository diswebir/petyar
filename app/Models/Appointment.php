<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Appointment extends Model
{
    use HasFactory;
    public const STATUSES = ['pending','confirmed','cancelled','completed','no_show'];
    public const STATUS_LABELS = ['pending'=>'در انتظار تأیید','confirmed'=>'تأییدشده','cancelled'=>'لغوشده','completed'=>'انجام‌شده','no_show'=>'عدم مراجعه'];
    protected $fillable = ['customer_id','pet_id','doctor_id','appointment_date','start_time','end_time','status','reason','notes','created_by'];
    protected $casts = ['appointment_date'=>'date'];
    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function pet(): BelongsTo { return $this->belongsTo(Pet::class); }
    public function doctor(): BelongsTo { return $this->belongsTo(Doctor::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class,'created_by'); }
    public function medicalRecords(): HasMany { return $this->hasMany(MedicalRecord::class); }
    public function statusFa(): string { return self::STATUS_LABELS[$this->status] ?? $this->status; }
    public function scopeActive($q) { return $q->whereIn('status',['pending','confirmed']); }
    public function scopeUpcoming($q) { return $q->whereDate('appointment_date','>=',now()->toDateString())->whereIn('status',['pending','confirmed'])->orderBy('appointment_date')->orderBy('start_time'); }
}
