<?php
namespace App\Modules\Settings\View\Composers;
use App\Modules\Settings\Services\WhiteLabelService;
class BrandingViewComposer
{
    public function compose($view): void
    {
        try {
            $service = app(WhiteLabelService::class);
            $values = $service->values();
            $view->with('whiteLabel', $values);
            $view->with('brandVars', $service->cssVariables());
            $view->with('brandColor', $values['primary_color']);
            $view->with('clinicName', $values['clinic_name'] !== '' ? $values['clinic_name'] : $values['app_name']);
        } catch (\Throwable $e) {
            $view->with('whiteLabel', []);
            $view->with('brandVars', ['--brand' => '#0F766E', '--color-primary' => '#0F766E']);
        }
    }
}
