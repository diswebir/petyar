<?php
namespace App\Providers;
use App\Modules\Core\Services\NotificationService;
use App\Modules\Core\Services\PrivateStorageService;
use App\Modules\Auth\Services\AuthService;
use App\Modules\Core\Services\CronHealthService;
use App\Modules\Monitoring\Services\ActivityLogger;
use App\Modules\Monitoring\Services\AuditLogger;
use App\Modules\Monitoring\Services\SensitiveDataSanitizer;
use App\Modules\Settings\Services\BrandingAssetService;
use App\Modules\Settings\Services\ContrastCalculator;
use App\Modules\Settings\Services\SettingsRepository;
use App\Modules\Settings\Services\WhiteLabelService;
use App\Modules\Settings\View\Composers\BrandingViewComposer;
use App\Modules\Auth\Services\IpWhitelistService;
use App\Modules\Auth\Services\LoginThrottleService;
use App\Modules\Auth\Services\PermissionService;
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
        $this->app->singleton(LoginThrottleService::class);
        $this->app->singleton(PermissionService::class);
        $this->app->singleton(IpWhitelistService::class);
        $this->app->singleton(AuthService::class);
        $this->app->singleton(SensitiveDataSanitizer::class);
        $this->app->singleton(ActivityLogger::class);
        $this->app->singleton(AuditLogger::class);
        $this->app->singleton(SettingsRepository::class);
        $this->app->singleton(ContrastCalculator::class);
        $this->app->singleton(WhiteLabelService::class);
        $this->app->singleton(BrandingAssetService::class);
        $this->app->singleton(CronHealthService::class);
    }

    public function boot(): void
    {
        \Illuminate\Support\Facades\View::composer('layouts.*', BrandingViewComposer::class);
    }
}
