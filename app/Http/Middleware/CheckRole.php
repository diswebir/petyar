<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Core\App;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;

final class CheckRole
{
    /** @param array<int,string> $roles */
    public function __construct(private App $app, private array $roles)
    {
    }

    public function handle(Request $request, callable $next): Response
    {
        foreach ($this->roles as $role) {
            if ($this->app->auth()->hasRole($role)) {
                return $next($request);
            }
        }

        throw HttpException::forbidden('این بخش برای نقش کاربری شما مجاز نیست.');
    }
}
