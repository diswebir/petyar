<?php
// Petyar install diagnostic — open ONCE if the wizard does not load, then DELETE this file.
// It reveals only filesystem layout facts (no config values, tokens or credentials).
header('Content-Type: text/plain; charset=utf-8');

function hc_line(string $label, string $value): void
{
    echo str_pad($label, 28) . $value . "\n";
}

echo "Petyar health check\n";
echo str_repeat('-', 60) . "\n";
hc_line('PHP version:', PHP_VERSION);
hc_line('SAPI:', php_sapi_name());

if (function_exists('apache_get_modules')) {
    hc_line('mod_rewrite:', in_array('mod_rewrite', apache_get_modules(), true) ? 'yes' : 'NO');
} else {
    hc_line('mod_rewrite:', 'n/a (apache_get_modules unavailable)');
}

hc_line('.htaccess in web root:', is_file(__DIR__ . '/.htaccess')
    ? 'yes'
    : 'NO — copy .htaccess from package public_html_files/ (enable "Show Hidden Files")');

$candidates = [
    __DIR__ . '/../petyar_core',
    __DIR__ . '/../../petyar_core',
    dirname(__DIR__),
];
$found = null;
foreach ($candidates as $cand) {
    if (is_file($cand . '/app/Core/bootstrap.php')) {
        $found = $cand;
        break;
    }
}
hc_line('Web root (__DIR__):', __DIR__);
hc_line('Core (petyar_core) found:', $found ?: 'NOT FOUND');

if ($found) {
    foreach (['storage/app', 'storage/logs', 'storage/backups', 'storage/private', 'config'] as $dir) {
        $path = $found . '/' . $dir;
        hc_line($dir . ' writable:', is_dir($path) ? (is_writable($path) ? 'yes' : 'NO — chmod 0755') : 'missing directory');
    }
    hc_line('config/config.php:', is_file($found . '/config/config.php') ? 'exists' : 'not yet (normal before install)');
    hc_line('installed.lock:', is_file($found . '/storage/app/installed.lock') ? 'exists (installer locked)' : 'absent (installer open)');
}

echo "\nIf core is NOT FOUND: petyar_core/ must sit next to public_html/ (main domain)\n";
echo "or one level above the subdomain folder (see INSTALL-cPanel.md layouts).\n";
echo "Delete this file after the wizard loads.\n";
