<?php

declare(strict_types=1);

define('PET_ROOT', dirname(__DIR__));
define('PET_START', microtime(true));

require PET_ROOT . '/app/Core/Autoloader.php';
require PET_ROOT . '/app/Core/helpers.php';

\App\Core\Autoloader::register(PET_ROOT . '/app');
\App\Core\Autoloader::register(PET_ROOT . '/database', 'Database\\');
\App\Core\Env::load(PET_ROOT . '/.env');

$config = require PET_ROOT . '/config/app.php';

return new \App\Core\App(PET_ROOT, $config);
