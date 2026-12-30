<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class ActivityLog extends Model
{
    protected $fillable = ['channel','level','module','status','actor_user_id','actor_role','message','context','user_id','action','subject_type','subject_id','description','ip_address','user_agent','correlation_id'];
    protected $casts = ['context' => 'array'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function actor(): BelongsTo { return $this->belongsTo(User::class, 'actor_user_id'); }
    public function scopeChannel($q, string $channel) { return $q->where('channel', $channel); }
    public function scopeDenied($q) { return $q->where('status', 'denied'); }
}
