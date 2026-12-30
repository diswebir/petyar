<?php
namespace App\Modules\Auth\Services;
use App\Modules\Auth\Models\LoginAttempt;
/**
 * Database-backed login throttling keyed by identifier+IP:
 * 5 failed attempts inside the lock window lock the key until
 * (5th failure time + lockMinutes). A successful login resets the counter.
 */
class LoginThrottleService
{
    public function maxAttempts(): int { return (int) config('petyar.login_max_attempts', 5); }
    public function lockMinutes(): int { return (int) config('petyar.login_lock_minutes', 15); }

    public function normalizeKey(string $identifier): string
    {
        return mb_strtolower(trim($identifier));
    }

    public function record(string $identifier, ?string $ip, bool $successful, ?int $userId = null): void
    {
        LoginAttempt::create([
            'identifier' => $this->normalizeKey($identifier),
            'ip_address' => $ip,
            'user_id' => $userId,
            'successful' => $successful,
        ]);
    }

    /** Seconds remaining until unlock; 0 when not locked. */
    public function secondsUntilUnlock(string $identifier, ?string $ip): int
    {
        $key = $this->normalizeKey($identifier);
        $windowStart = now()->subMinutes($this->lockMinutes());
        $lastSuccessAt = LoginAttempt::forKey($key, $ip)->where('successful', true)->latest()->value('created_at');
        $failures = LoginAttempt::forKey($key, $ip)->failed()
            ->where('created_at', '>=', $windowStart)
            ->when($lastSuccessAt, fn ($q) => $q->where('created_at', '>', $lastSuccessAt))
            ->oldest()->get();
        if ($failures->count() < $this->maxAttempts()) {
            return 0;
        }
        $fifth = $failures->get($this->maxAttempts() - 1);
        $unlockAt = $fifth->created_at->addMinutes($this->lockMinutes());
        return max(0, $unlockAt->timestamp - now()->timestamp);
    }

    public function tooManyAttempts(string $identifier, ?string $ip): bool
    {
        return $this->secondsUntilUnlock($identifier, $ip) > 0;
    }
}
