<?php

declare(strict_types=1);

define('PET_ROOT', dirname(__DIR__, 2));

require PET_ROOT . '/app/Core/Autoloader.php';
require PET_ROOT . '/app/Core/helpers.php';

\App\Core\Autoloader::register(PET_ROOT . '/app');
\App\Core\Autoloader::register(PET_ROOT . '/database', 'Database\\');
\App\Core\Autoloader::register(dirname(__DIR__), 'Tests\\');
