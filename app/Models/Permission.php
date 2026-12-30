<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
class Permission extends Model
{
    public $timestamps = false;
    protected $fillable = ['slug','module','action','name_fa','description'];
    public function roles(): BelongsToMany { return $this->belongsToMany(Role::class,'role_permission')->withTimestamps(); }
}
