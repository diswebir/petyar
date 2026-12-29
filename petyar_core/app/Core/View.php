<?php
class View
{
    public static function render(string $name, array $data = [], string $layout = 'app'): void
    {
        $viewFile = PETYAR_CORE . '/app/Views/' . $name . '.php';
        if (!is_file($viewFile)) {
            throw new RuntimeException('View not found: ' . $name);
        }
        // Shared data available in every view/layout.
        $data['user'] = current_user();
        $data['flashes'] = array_merge($data['flashes'] ?? [], flash_pull_all());
        $data['settings'] = $data['settings'] ?? setting_all();
        $data['appVersion'] = Config::version();
        $data['title'] = $data['title'] ?? 'پتیار';

        extract($data, EXTR_SKIP);
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout === '') {
            echo $content;
            return;
        }
        $layoutFile = PETYAR_CORE . '/app/Views/layouts/' . $layout . '.php';
        if (!is_file($layoutFile)) {
            echo $content;
            return;
        }
        extract($data, EXTR_SKIP);
        require $layoutFile;
        old_pull_clear();
    }
}
