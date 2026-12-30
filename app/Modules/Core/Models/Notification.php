<?php
namespace App\Modules\Core\Models;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Notification extends Model
{
    public const UPDATED_AT = null;
    protected $fillable = ['user_id','type','title','body','action_url','severity','read_at'];
    protected $casts = ['read_at' => 'datetime', 'created_at' => 'datetime'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function scopeUnread($q) { return $q->whereNull('read_at'); }
    public function isRead(): bool { return $this->read_at !== null; }
}
