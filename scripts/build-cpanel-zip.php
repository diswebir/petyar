<?php
/**
 * Build the two-folder cPanel release package:
 *   dist/Veterinary-Management-v<VERSION>-cPanel.zip
 *     petyar_core/   Laravel core (vendor/, app/, storage/, .env.example ...)
 *     public_html/   front controller shim + assets/fonts/installer
 *     INSTALL.txt
 * Never includes: .env, docs/, tests/, .git/, node_modules/, dist/.
 * Usage: php scripts/build-cpanel-zip.php [--version=0.1.0] [--allow-no-vendor]
 */
declare(strict_types=1);
$args = $argv; array_shift($args);
$version = null; $allowNoVendor = false;
foreach ($args as $a) {
    if (str_starts_with($a, '--version=')) $version = substr($a, strlen('--version='));
    if ($a === '--allow-no-vendor') $allowNoVendor = true;
}
$root = dirname(__DIR__);
if (!$version) {
    $version = trim((string) @file_get_contents($root . '/VERSION'));
    if ($version === '') { fwrite(STDERR, "VERSION file is empty\n"); exit(1); }
}
$version = ltrim($version, 'v');
if (!preg_match('/^\d+\.\d+\.\d+(?:[-+][0-9A-Za-z.\-]+)?$/', $version)) { fwrite(STDERR, "Invalid version: {$version}\n"); exit(1); }

$vendorOk = is_file($root . '/vendor/autoload.php');
if (!$vendorOk && !$allowNoVendor) {
    fwrite(STDERR, "vendor/autoload.php missing. Run: composer install --no-dev --optimize-autoloader\n");
    exit(1);
}

function rrmdir(string $dir): void
{
    if (!is_dir($dir)) return;
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($it as $f) { $f->isDir() ? rmdir($f->getPathname()) : unlink($f->getPathname()); }
    rmdir($dir);
}
function copyTree(string $src, string $dst, array $excludeNames = [], array $excludeSuffixes = []): void
{
    if (!is_dir($src)) return;
    if (!is_dir($dst)) mkdir($dst, 0775, true);
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST);
    foreach ($it as $f) {
        $path = $f->getPathname();
        $name = $f->getFilename();
        $rel = substr($path, strlen($src));
        if (in_array($name, $excludeNames, true)) continue;
        $skip = false;
        foreach ($excludeNames as $ex) { if (str_contains($rel, '/' . $ex . '/') || str_starts_with($rel, '/' . $ex)) { $skip = true; break; } }
        if ($skip) continue;
        foreach ($excludeSuffixes as $suf) { if (str_ends_with($name, $suf)) { $skip = true; break; } }
        if ($skip) continue;
        $target = $dst . $rel;
        if ($f->isDir()) { if (!is_dir($target)) mkdir($target, 0775, true); }
        else { $parent = dirname($target); if (!is_dir($parent)) mkdir($parent, 0775, true); copy($path, $target); }
    }
}

$dist = $root . '/dist';
if (!is_dir($dist)) mkdir($dist, 0775, true);
$stage = $dist . '/staging-v' . $version;
rrmdir($stage);
mkdir($stage, 0775, true);
$core = $stage . '/petyar_core';
$pub = $stage . '/public_html';
mkdir($core, 0775, true); mkdir($pub, 0775, true);

$excludeDirs = ['.git','node_modules','tests','docs','dist','vendor'];
// Core directories
foreach (['app','config','lang','routes'] as $d) copyTree($root . '/' . $d, $core . '/' . $d, $excludeDirs);
copyTree($root . '/bootstrap', $core . '/bootstrap', $excludeDirs, ['.log']);
copyTree($root . '/database', $core . '/database', ['factories'], ['.sqlite', '-journal']);
copyTree($root . '/resources', $core . '/resources', $excludeDirs);
copyTree($root . '/storage', $core . '/storage', [], ['.log']);
copyTree($root . '/vendor', $core . '/vendor', [], []);

// Storage skeleton (writable dirs + deny-all) — fresh, without dev artefacts.
foreach (['storage/app/private','storage/app/backups','storage/framework/cache/data','storage/framework/sessions','storage/framework/views','storage/logs','bootstrap/cache'] as $d) {
    if (!is_dir($core . '/' . $d)) mkdir($core . '/' . $d, 0775, true);
}
if (!is_file($core . '/storage/app/.htaccess')) file_put_contents($core . '/storage/app/.htaccess', "Require all denied\nDeny from all\n");
foreach (glob($core . '/storage/framework/views/*') ?: [] as $f) if (is_file($f)) unlink($f);
foreach (glob($core . '/storage/logs/*') ?: [] as $f) if (is_file($f) && basename($f) !== '.gitignore') unlink($f);
foreach (['storage/framework/cache/data','storage/framework/sessions'] as $junkDir) {
    $jit = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($core . '/' . $junkDir, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($jit as $jf) { $jf->isDir() ? @rmdir($jf->getPathname()) : unlink($jf->getPathname()); }
}
@unlink($core . '/storage/app/installed.lock');
@unlink($core . '/.env');

// Core root files
foreach (['artisan','composer.json','composer.lock','.env.example','VERSION'] as $f) {
    if (is_file($root . '/' . $f)) copy($root . '/' . $f, $core . '/' . $f);
}
// public_html: everything from public/ except index.php (replaced by shim)
copyTree($root . '/public', $pub, [], []);
@unlink($pub . '/index.php');
copy($root . '/scripts/cpanel/index.php', $pub . '/index.php');
copy($root . '/scripts/cpanel/.htaccess', $pub . '/.htaccess');
if (is_file($root . '/scripts/cpanel/INSTALL.txt')) copy($root . '/scripts/cpanel/INSTALL.txt', $stage . '/INSTALL.txt');

// Safety net: never ship secrets/dev trees.
foreach ([$core . '/.env', $stage . '/docs', $stage . '/tests'] as $bad) {
    if (file_exists($bad)) { fwrite(STDERR, "Refusing to package forbidden path: {$bad}\n"); exit(1); }
}

// Manifest
$sha = trim((string) shell_exec('git -C ' . escapeshellarg($root) . ' rev-parse --short HEAD 2>/dev/null')) ?: getenv('GITHUB_SHA') ?: 'unknown';
$manifest = "Petyar Veterinary Management System\nVersion: {$version}\nBuilt: " . gmdate('c') . "\nCommit: {$sha}\nPackage: two-folder cPanel layout (petyar_core/ + public_html/)\nSee INSTALL.txt\n";
file_put_contents($stage . '/VERSION.txt', $manifest);
file_put_contents($core . '/VERSION.txt', $manifest);

$zipName = 'Veterinary-Management-v' . $version . '-cPanel.zip';
$zipPath = $dist . '/' . $zipName;
@unlink($zipPath);
$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) { fwrite(STDERR, "Cannot create zip\n"); exit(1); }
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($stage, FilesystemIterator::SKIP_DOTS));
foreach ($it as $f) {
    if ($f->isDir()) continue;
    $local = $f->getPathname();
    $inZip = substr($local, strlen($stage) + 1);
    $zip->addFile($local, str_replace('\\', '/', $inZip));
}
$zip->close();
$hash = hash_file('sha256', $zipPath);
file_put_contents($zipPath . '.sha256', "{$hash}  {$zipName}\n");
rrmdir($stage);
echo "Built: {$zipPath} (" . filesize($zipPath) . " bytes)\nSHA256: {$hash}\n";
