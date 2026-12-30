<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Doctor extends Model
{
    use HasFactory;
    protected $fillable = ['user_id','medical_code','specialty_fa','phone','bio','is_active'];
    protected $casts = ['is_active'=>'boolean'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function appointments(): HasMany { return $this->hasMany(Appointment::class); }
    public function assignedCustomers(): HasMany { return $this->hasMany(Customer::class,'preferred_doctor_id'); }
    public function getDisplayNameAttribute(): string { return $this->user?->full_name ?? 'پزشک'; }
    public function scopeActive($q) { return $q->where('is_active',true); }
}
