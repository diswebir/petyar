<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Setting extends Model
{
    protected $fillable = ['key','value','type','group','value_type','is_public','is_encrypted','description_fa','updated_by'];
    protected $casts = ['is_public' => 'boolean', 'is_encrypted' => 'boolean'];
    public function updater(): BelongsTo { return $this->belongsTo(User::class, 'updated_by'); }
    public function scopePublic($q) { return $q->where('is_public', true); }
    public function scopeGroup($q, string $group) { return $q->where('group', $group); }
}
