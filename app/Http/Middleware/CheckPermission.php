<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Core\App;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;

final class CheckPermission
{
    public function __construct(private App $app, private string $permission)
    {
    }

    public function handle(Request $request, callable $next): Response
    {
        if (!$this->app->auth()->can($this->permission)) {
            throw HttpException::forbidden('مجوز لازم برای این عملیات را ندارید.');
        }

        return $next($request);
    }
}
