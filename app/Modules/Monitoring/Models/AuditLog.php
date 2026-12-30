<?php
namespace App\Modules\Monitoring\Models;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class AuditLog extends Model
{
    public const UPDATED_AT = null;
    protected $fillable = ['auditable_type', 'auditable_id', 'event', 'actor_user_id', 'actor_role', 'old_values', 'new_values', 'reason', 'ip_address', 'correlation_id'];
    protected $casts = ['old_values' => 'array', 'new_values' => 'array', 'created_at' => 'datetime'];
    public function actor(): BelongsTo { return $this->belongsTo(User::class, 'actor_user_id'); }
    public function scopeEvent($q, string $event) { return $q->where('event', $event); }
}
