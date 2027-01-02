<?php
declare(strict_types=1);
/** Lint all PHP files (syntax check via token_get_all with TOKEN_PARSE). Usage: php scripts/lint.php [dir] */
$roots = $argv[1] ?? __DIR__ . '/..';
$roots = is_array($roots) ? $roots : [$roots];
$excludeDirs = ['vendor', 'node_modules', 'dist', 'tmp-wasm', '.git'];
$files = [];
$walk = static function (string $dir) use (&$walk, &$files, $excludeDirs): void {
    foreach (scandir($dir) ?: [] as $entry) {
        if ($entry === '.' || $entry === '..') {
            continue;
        }
        $path = $dir . DIRECTORY_SEPARATOR . $entry;
        if (is_dir($path)) {
            if (!in_array($entry, $excludeDirs, true)) {
                $walk($path);
            }
        } elseif (str_ends_with($entry, '.php')) {
            $files[] = $path;
        }
    }
};
foreach ($roots as $root) {
    if (is_file($root)) {
        $files[] = $root;
    } elseif (is_dir($root)) {
        $walk($root);
    }
}
sort($files);
$failed = 0;
foreach ($files as $file) {
    $code = file_get_contents($file);
    try {
        token_get_all($code === false ? '' : $code, TOKEN_PARSE);
    } catch (Throwable $e) {
        $failed++;
        fwrite(STDERR, "LINT FAIL: {$file} :: {$e->getMessage()}\n");
    }
}
echo 'Linted ' . count($files) . ' files, ' . $failed . " failed.\n";
exit($failed > 0 ? 1 : 0);
