<?php
namespace App\Modules\Settings\Services;
/**
 * Resolves the 13 white-label components with pre-install-safe fallbacks.
 * All reads go through SettingsRepository; any failure (no table yet) yields defaults.
 */
class WhiteLabelService
{
    public function __construct(private SettingsRepository $settings, private ContrastCalculator $contrast) {}

    public function values(): array
    {
        $get = function (string $key, mixed $fallback) {
            try {
                return $this->settings->get($key, $fallback);
            } catch (\Throwable $e) {
                return $fallback;
            }
        };
        $primary = $this->contrast->normalize((string) $get('white_label.primary_color', '#0F766E'));
        if (!$this->contrast->isValidColor($primary)) $primary = '#0F766E';
        $secondary = $this->contrast->normalize((string) $get('white_label.secondary_color', '#1E293B'));
        if (!$this->contrast->isValidColor($secondary)) $secondary = '#1E293B';
        $accent = $this->contrast->normalize((string) $get('white_label.report_accent_color', $primary));
        if (!$this->contrast->isValidColor($accent)) $accent = $primary;

        return [
            'app_name' => (string) $get('general.app_name', 'پتیار'),
            'brand_name' => (string) $get('white_label.brand_name', 'پتیار'),
            'clinic_name' => (string) $get('clinic.name', 'کلینیک دامپزشکی پتیار'),
            'clinic_tagline' => (string) $get('white_label.clinic_tagline', ''),
            'primary_color' => $primary,
            'secondary_color' => $secondary,
            'report_accent_color' => $accent,
            'on_primary' => $this->contrast->onColor($primary),
            'primary_hover' => $this->contrast->hover($primary),
            'primary_soft' => $this->contrast->soft($primary),
            'logo_path' => $get('white_label.logo_path', null),
            'favicon_path' => $get('white_label.favicon_path', null),
            'login_background_path' => $get('white_label.login_background_path', null),
            'page_title_template' => (string) $get('white_label.page_title_template', '{page} | {brand}'),
            'footer_text' => (string) $get('white_label.footer_text', ''),
            'phone' => (string) $get('clinic.phone', ''),
            'email' => (string) $get('clinic.email', ''),
            'address' => (string) $get('clinic.address', ''),
        ];
    }

    public function pageTitle(?string $page): string
    {
        $v = $this->values();
        $brand = $v['brand_name'] !== '' ? $v['brand_name'] : $v['app_name'];
        $template = $v['page_title_template'] !== '' ? $v['page_title_template'] : '{page} | {brand}';
        $title = str_replace(['{page}', '{brand}'], [trim((string) $page), $brand], $template);
        return trim(str_replace(['|', '  '], ['|', ' '], $title), ' |');
    }

    /** CSS custom properties injected into every layout. */
    public function cssVariables(): array
    {
        $v = $this->values();
        return [
            '--color-primary' => $v['primary_color'],
            '--brand' => $v['primary_color'],
            '--color-primary-hover' => $v['primary_hover'],
            '--color-primary-soft' => $v['primary_soft'],
            '--brand-on-primary' => $v['on_primary'],
            '--color-secondary' => $v['secondary_color'],
            '--color-accent' => $v['report_accent_color'],
        ];
    }
}
