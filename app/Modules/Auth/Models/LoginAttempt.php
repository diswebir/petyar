<?php
namespace App\Modules\Auth\Models;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class LoginAttempt extends Model
{
    public const UPDATED_AT = null;
    protected $fillable = ['identifier', 'ip_address', 'user_id', 'successful'];
    protected $casts = ['successful' => 'boolean', 'created_at' => 'datetime'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function scopeFailed($q) { return $q->where('successful', false); }
    public function scopeForKey($q, string $identifier, ?string $ip)
    {
        return $q->where('identifier', $identifier)->where('ip_address', $ip);
    }
}
