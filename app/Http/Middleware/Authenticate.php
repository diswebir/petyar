<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Core\App;
use App\Core\Request;
use App\Core\Response;

final class Authenticate
{
    public function __construct(private App $app)
    {
    }

    public function handle(Request $request, callable $next): Response
    {
        if ($this->app->auth()->check()) {
            return $next($request);
        }

        if ($request->isAjax()) {
            return Response::json(['message' => 'ابتدا وارد سامانه شوید.'], 401);
        }

        $this->app->session()->flash('error', 'برای ادامه ابتدا وارد سامانه شوید.');

        return Response::redirect($this->app->url('/login'));
    }
}
