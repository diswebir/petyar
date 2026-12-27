<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/**
 * Plain PHP view renderer with layout support (no Blade/Twig dependency).
 */
final class View
{
    public function __construct(private App $app)
    {
    }

    /** @param array<string,mixed> $data */
    public function render(string $view, array $data = [], ?string $layout = 'layouts/app'): string
    {
        $content = $this->renderFile($view, $data);

        if ($layout === null) {
            return $content;
        }

        return $this->renderFile($layout, array_merge($data, ['content' => $content]));
    }

    /** @param array<string,mixed> $data */
    public function renderFile(string $view, array $data = []): string
    {
        $file = $this->resolve($view);
        if ($file === null) {
            throw new RuntimeException('View not found: ' . $view);
        }

        extract($data, EXTR_SKIP);

        ob_start();
        try {
            include $file;
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }

        return (string) ob_get_clean();
    }

    public function exists(string $view): bool
    {
        return $this->resolve($view) !== null;
    }

    private function resolve(string $view): ?string
    {
        $relative = str_replace('.', '/', $view);
        $file = $this->app->path('resources/views/' . $relative . '.php');

        return is_file($file) ? $file : null;
    }
}
