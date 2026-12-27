<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
class Customer extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['user_id','customer_code','first_name','last_name','national_code','phone_secondary','address','notes','preferred_doctor_id','created_by'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function preferredDoctor(): BelongsTo { return $this->belongsTo(Doctor::class,'preferred_doctor_id'); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class,'created_by'); }
    public function pets(): HasMany { return $this->hasMany(Pet::class); }
    public function appointments(): HasMany { return $this->hasMany(Appointment::class); }
    public function getFullNameAttribute(): string { return trim($this->first_name.' '.$this->last_name); }
    public static function nextCode(): string
    {
        $year = now()->format('Y');
        $count = static::withTrashed()->where('customer_code','like','CUS-'.$year.'-%')->count() + 1;
        do { $code = sprintf('CUS-%s-%05d',$year,$count); $count++; } while (static::withTrashed()->where('customer_code',$code)->exists());
        return $code;
    }
}
