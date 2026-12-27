<?php
namespace App\Providers;
use App\Modules\Core\Services\NotificationService;
use App\Modules\Core\Services\PrivateStorageService;
use App\Modules\Core\Services\SequenceCodeGenerator;
use Illuminate\Support\ServiceProvider;
/** Registers the MOD-12 Core module services (foundation for all domain modules). */
class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SequenceCodeGenerator::class);
        $this->app->singleton(NotificationService::class);
        $this->app->singleton(PrivateStorageService::class);
    }
}
