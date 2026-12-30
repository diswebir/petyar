<?php
namespace App\Modules\Core\Services;
use App\Modules\Settings\Services\SettingsRepository;
use Carbon\Carbon;
/** Tracks the cPanel cron heartbeat written by `petyar:cron-heartbeat` every 5 minutes. */
class CronHealthService
{
    public const KEY = 'system.cron_last_beat_at';
    public const STALE_MINUTES = 15;

    public function __construct(private SettingsRepository $settings) {}

    public function beat(): void
    {
        $this->settings->set(self::KEY, now()->toDateTimeString(), null, audit: false);
    }

    public function lastBeatAt(): ?Carbon
    {
        try {
            $value = $this->settings->get(self::KEY);
        } catch (\Throwable $e) {
            return null;
        }
        if (!is_string($value) || $value === '') return null;
        try {
            return Carbon::parse($value);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function minutesSinceBeat(): ?int
    {
        $last = $this->lastBeatAt();
        return $last ? (int) abs(now()->diffInMinutes($last)) : null;
    }

    public function isHealthy(): bool
    {
        $mins = $this->minutesSinceBeat();
        return $mins !== null && $mins <= self::STALE_MINUTES;
    }
}
