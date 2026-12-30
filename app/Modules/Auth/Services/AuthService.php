<?php
namespace App\Modules\Auth\Services;
use App\Models\User;
use App\Services\AuditService;
use App\Support\Fa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
/**
 * Login/logout orchestration: identifier normalization (Persian/Arabic digits),
 * DB-backed throttling, session rotation, identical failure outcome (anti-enumeration),
 * and instant session invalidation helpers (deactivation / password change / admin reset).
 */
class AuthService
{
    public function __construct(private LoginThrottleService $throttle) {}

    public function findForLogin(string $identifier): ?User
    {
        $mobile = Fa::normalizeMobile($identifier);
        return User::query()
            ->when($mobile, fn ($q) => $q->where('mobile', $mobile))
            ->orWhere('username', $identifier)
            ->first();
    }

    /**
     * @return array{status:'ok'|'failed'|'locked', user:?User, seconds:int}
     */
    public function attempt(string $identifier, string $password, Request $request): array
    {
        $identifier = trim(Fa::toEnglishDigits($identifier) ?? $identifier);
        $ip = $request->ip();
        $user = $this->findForLogin($identifier);

        $seconds = $this->throttle->secondsUntilUnlock($identifier, $ip);
        if ($seconds > 0) {
            $this->throttle->record($identifier, $ip, false, $user?->id);
            AuditService::log('auth.login_locked', null, 'شناسه: ' . $identifier);
            return ['status' => 'locked', 'user' => null, 'seconds' => $seconds];
        }

        $ok = $user && $user->is_active && Hash::check($password, $user->password);
        if (!$ok) {
            $this->throttle->record($identifier, $ip, false, $user?->id);
            AuditService::log('auth.login_failed', null, 'شناسه: ' . $identifier);
            return ['status' => 'failed', 'user' => null, 'seconds' => 0];
        }

        $this->throttle->record($identifier, $ip, true, $user->id);
        $request->session()->regenerate();
        Auth::login($user);
        $user->forceFill(['last_login_at' => now(), 'last_login_ip' => $ip])->save();
        $user->load('roles');
        AuditService::log('auth.login', $user);
        return ['status' => 'ok', 'user' => $user, 'seconds' => 0];
    }

    public function logout(Request $request): void
    {
        AuditService::log('auth.logout', Auth::user());
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    /** Delete all database sessions of a user, optionally keeping one session id. */
    public function invalidateUserSessions(User $user, ?string $exceptSessionId = null): int
    {
        return DB::table('sessions')
            ->where('user_id', $user->id)
            ->when($exceptSessionId, fn ($q) => $q->where('id', '!=', $exceptSessionId))
            ->delete();
    }
}
