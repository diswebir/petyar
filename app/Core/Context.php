<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

/** Per-request context shared by controllers/services. */
final class Context
{
    public function __construct(
        public ?PDO $pdo,
        public Request $request,
        public ?Session $session = null,
        public ?Auth $auth = null,
        public ?SettingsService $settings = null,
        public ?ActivityLogger $logger = null,
        public string $corePath = '',
        public string $publicPath = '',
    ) {}
}
