<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Core\App;
use App\Core\Request;
use App\Core\Response;

final class GuestOnly
{
    public function __construct(private App $app)
    {
    }

    public function handle(Request $request, callable $next): Response
    {
        if ($this->app->auth()->check()) {
            return Response::redirect($this->app->url(home_path()));
        }

        return $next($request);
    }
}
