<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class PetType extends Model
{
    protected $fillable = ['name_fa','is_active'];
    protected $casts = ['is_active'=>'boolean'];
    public function pets(): HasMany { return $this->hasMany(Pet::class); }
    public function scopeActive($q) { return $q->where('is_active',true); }
}
