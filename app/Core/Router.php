<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Tiny router. Route definition format:
 * [method, pattern, 'Controller@method', ['auth', 'permission:customers.view']]
 * Patterns support {id} numeric placeholders.
 */
final class Router
{
    /** @var list<array{method:string, regex:string, handler:string, middleware:list<string>}> */
    private array $routes = [];

    /** @param list<array{0:string,1:string,2:string,3?:list<string>}> $definitions */
    public function __construct(array $definitions)
    {
        foreach ($definitions as $def) {
            [$method, $pattern, $handler] = [$def[0], $def[1], $def[2]];
            $middleware = $def[3] ?? [];
            $regex = preg_replace_callback(
                '/\{([A-Za-z_][A-Za-z0-9_]*)\}/',
                static function (array $m): string {
                    $name = $m[1];
                    if ($name === 'uuid') {
                        return '(?P<uuid>[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12})';
                    }
                    return '(?P<' . $name . '>' . ($name === 'id' ? '[0-9]+' : '[^/]+') . ')';
                },
                $pattern
            ) ?? $pattern;
            $this->routes[] = [
                'method' => strtoupper($method),
                'regex' => '#^' . $regex . '$#',
                'handler' => $handler,
                'middleware' => $middleware,
            ];
        }
    }

    /** @return array{handler:string, middleware:list<string>, params:array<string,string>}|null */
    public function match(Request $request): ?array
    {
        foreach ($this->routes as $route) {
            if ($route['method'] !== $request->method) {
                continue;
            }
            if (preg_match($route['regex'], $request->path, $m) === 1) {
                $params = [];
                foreach ($m as $k => $v) {
                    if (is_string($k)) {
                        $params[$k] = $v;
                    }
                }
                return ['handler' => $route['handler'], 'middleware' => $route['middleware'], 'params' => $params];
            }
        }
        return null;
    }
}
