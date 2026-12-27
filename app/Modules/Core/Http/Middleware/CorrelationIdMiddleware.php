<?php
namespace App\Modules\Core\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
class CorrelationIdMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $corr = 'ERR-' . strtoupper(substr(Str::uuid()->toString(), 0, 8));
        $request->attributes->set('correlation_id', $corr);
        view()->share('correlationId', $corr);
        if (method_exists(Log::class, 'shareContext')) {
            try { Log::shareContext(['correlation_id' => $corr]); } catch (\Throwable $e) {}
        }
        try {
            $response = $next($request);
        } catch (\Throwable $e) {
            throw $e;
        }
        $response->headers->set('X-Correlation-Id', $corr);
        return $response;
    }
}
