<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
class Pet extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['customer_id','pet_type_id','pet_code','name','breed','gender','birth_date','color','description','is_archived'];
    protected $casts = ['birth_date'=>'date','is_archived'=>'boolean'];
    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function type(): BelongsTo { return $this->belongsTo(PetType::class,'pet_type_id'); }
    public function appointments(): HasMany { return $this->hasMany(Appointment::class); }
    public function medicalRecords(): HasMany { return $this->hasMany(MedicalRecord::class); }
    public function files(): HasMany { return $this->hasMany(\App\Modules\Core\Models\UploadedFileRecord::class, 'owner_id')->where('owner_type', 'pet'); }
    protected static function booted(): void
    {
        static::creating(function (Pet $pet) {
            if (empty($pet->pet_code)) {
                try { $pet->pet_code = app(\App\Modules\Core\Services\SequenceCodeGenerator::class)->generate('PET'); } catch (\Throwable $e) {}
            }
        });
    }
    public function genderFa(): string { return match($this->gender){'male'=>'نر','female'=>'ماده',default=>'نامشخص'}; }
}
