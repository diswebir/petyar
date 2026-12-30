<?php
namespace App\Console\Commands;
use App\Modules\Core\Services\CronHealthService;
use Illuminate\Console\Command;
class CronHeartbeatCommand extends Command
{
    protected $signature = 'petyar:cron-heartbeat';
    protected $description = 'ثبت نبض سلامت Cron در تنظیمات سامانه';
    public function handle(CronHealthService $cron): int
    {
        $cron->beat();
        $this->info('Cron heartbeat recorded at ' . now()->toDateTimeString());
        return self::SUCCESS;
    }
}
