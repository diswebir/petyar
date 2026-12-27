<?php
declare(strict_types=1);

namespace App\Core;

/** PHP-template view renderer with layouts. Templates live in resources/views. */
final class View
{
    private static string $viewsPath = '';
    /** @var array<string,mixed> shared data available to all templates */
    private static array $shared = [];

    public static function setViewsPath(string $path): void
    {
        self::$viewsPath = rtrim($path, DIRECTORY_SEPARATOR);
    }

    /** @param array<string,mixed> $data */
    public static function share(array $data): void
    {
        self::$shared = array_merge(self::$shared, $data);
    }

    /**
     * @param array<string,mixed> $data
     */
    public static function render(string $template, array $data = [], ?string $layout = 'app'): string
    {
        $file = self::$viewsPath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $template) . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException('View not found: ' . $template);
        }
        $all = array_merge(self::$shared, $data);
        extract($all, EXTR_SKIP);
        ob_start();
        include $file;
        $content = (string)ob_get_clean();
        if ($layout === null) {
            return $content;
        }
        $layoutFile = self::$viewsPath . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . $layout . '.php';
        if (!is_file($layoutFile)) {
            throw new \RuntimeException('Layout not found: ' . $layout);
        }
        extract($all, EXTR_SKIP);
        ob_start();
        include $layoutFile;
        return (string)ob_get_clean();
    }
}
