<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
class Role extends Model
{
    protected $fillable = ['slug','name_fa','description','is_system'];
    protected $casts = ['is_system'=>'boolean'];
    public function permissions(): BelongsToMany { return $this->belongsToMany(Permission::class,'role_permission')->withTimestamps(); }
    public function users(): BelongsToMany { return $this->belongsToMany(User::class,'user_role')->withPivot('assigned_at')->withTimestamps(); }
}
