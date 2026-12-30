<?php
namespace App\Providers;
use App\Services\SettingsService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingsService::class);
    }
    public function boot(): void
    {
        Paginator::defaultView('pagination.default');
        // Shared clinic name for layouts (guarded so installer/no-DB boots don't fail).
        view()->composer('*', function ($view) {
            $clinic = 'پتیار'; $color = '#0f766e';
            try {
                if (Schema::hasTable('settings')) {
                    $svc = app(SettingsService::class);
                    $clinic = $svc->get('clinic_name') ?: $clinic;
                    if (preg_match('/^#[0-9a-fA-F]{6}$/', (string) $svc->get('brand_color'))) $color = $svc->get('brand_color');
                }
            } catch (\Throwable $e) {}
            $view->with('clinicName', $clinic);
            $view->with('brandColor', $color);
        });
    }
}
