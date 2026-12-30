<?php
namespace App\Modules\Auth\Services;
use App\Modules\Settings\Services\SettingsRepository;
use App\Services\SettingsService;
/** Optional admin IP whitelist (exact IPs and CIDR, IPv4 + IPv6). Disabled by default. */
class IpWhitelistService
{
    public function enabled(): bool
    {
        try {
            $value = app(SettingsRepository::class)->get('security.admin_ip_whitelist_enabled');
            if (is_bool($value)) return $value;
            if ($value !== null) return (bool) $value;
        } catch (\Throwable $e) {
        }
        try {
            $setting = app(SettingsService::class)->get('admin_ip_whitelist_enabled');
            if ($setting !== null && $setting !== '') {
                return in_array(mb_strtolower(trim($setting)), ['1', 'true', 'yes', 'on'], true);
            }
        } catch (\Throwable $e) {
        }
        return (bool) config('petyar.admin_ip_whitelist_enabled', false);
    }

    /** @return string[] */
    public function rules(): array
    {
        try {
            $value = app(SettingsRepository::class)->get('security.admin_ip_whitelist');
            if (is_array($value)) return array_values(array_filter(array_map('trim', $value)));
            if (is_string($value) && $value !== '') return array_values(array_filter(array_map('trim', explode(',', $value))));
        } catch (\Throwable $e) {
        }
        try {
            $raw = app(SettingsService::class)->get('admin_ip_whitelist');
            if ($raw !== null && trim($raw) !== '') {
                return array_values(array_filter(array_map('trim', preg_split('/[\s,]+/', $raw) ?: [])));
            }
        } catch (\Throwable $e) {
        }
        return (array) config('petyar.admin_ip_whitelist', []);
    }

    public function allows(?string $ip): bool
    {
        if (!$this->enabled()) return true;
        if (!$ip) return false;
        foreach ($this->rules() as $rule) {
            if ($this->matches($ip, trim((string) $rule))) return true;
        }
        return false;
    }

    public function matches(string $ip, string $rule): bool
    {
        if ($rule === '') return false;
        if (str_contains($rule, '/')) {
            [$network, $bits] = explode('/', $rule, 2);
            return $this->cidrMatch($ip, trim($network), (int) trim($bits));
        }
        $a = @inet_pton($ip); $b = @inet_pton($rule);
        return $a !== false && $b !== false && $a === $b;
    }

    private function cidrMatch(string $ip, string $network, int $bits): bool
    {
        $ipBin = @inet_pton($ip); $netBin = @inet_pton($network);
        if ($ipBin === false || $netBin === false || strlen($ipBin) !== strlen($netBin)) return false;
        $totalBits = strlen($ipBin) * 8;
        if ($bits < 0 || $bits > $totalBits) return false;
        $fullBytes = intdiv($bits, 8);
        if ($fullBytes > 0 && substr($ipBin, 0, $fullBytes) !== substr($netBin, 0, $fullBytes)) return false;
        $remaining = $bits % 8;
        if ($remaining === 0) return true;
        $mask = (0xFF << (8 - $remaining)) & 0xFF;
        return (ord($ipBin[$fullBytes]) & $mask) === (ord($netBin[$fullBytes]) & $mask);
    }
}
