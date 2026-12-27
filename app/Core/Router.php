<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Small regex router with route middleware support.
 */
final class Router
{
    /** @var array<int,array{method:string,pattern:string,regex:string,handler:mixed,middleware:array<int,string>}> */
    private array $routes = [];

    /** @param array<int,string> $middleware */
    public function add(string|array $methods, string $pattern, mixed $handler, array $middleware = []): void
    {
        $methods = is_array($methods) ? $methods : [$methods];

        foreach ($methods as $method) {
            $this->routes[] = [
                'method' => strtoupper($method),
                'pattern' => $pattern,
                'regex' => $this->compile($pattern),
                'handler' => $handler,
                'middleware' => $middleware,
            ];
        }
    }

    /** @param array<int,string> $middleware */
    public function get(string $pattern, mixed $handler, array $middleware = []): void
    {
        $this->add('GET', $pattern, $handler, $middleware);
    }

    /** @param array<int,string> $middleware */
    public function post(string $pattern, mixed $handler, array $middleware = []): void
    {
        $this->add('POST', $pattern, $handler, $middleware);
    }

    /** @param array<int,string> $middleware */
    public function put(string $pattern, mixed $handler, array $middleware = []): void
    {
        $this->add('PUT', $pattern, $handler, $middleware);
    }

    /** @param array<int,string> $middleware */
    public function delete(string $pattern, mixed $handler, array $middleware = []): void
    {
        $this->add('DELETE', $pattern, $handler, $middleware);
    }

    /**
     * @return array{handler:mixed,middleware:array<int,string>,params:array<string,string>}
     */
    public function match(Request $request): array
    {
        foreach ($this->routes as $route) {
            if ($route['method'] !== $request->method) {
                continue;
            }

            if (preg_match($route['regex'], $request->path, $matches)) {
                $params = [];
                foreach ($matches as $key => $value) {
                    if (is_string($key)) {
                        $params[$key] = urldecode($value);
                    }
                }

                return [
                    'handler' => $route['handler'],
                    'middleware' => $route['middleware'],
                    'params' => $params,
                ];
            }
        }

        throw HttpException::notFound();
    }

    public function hasGet(string $path): bool
    {
        foreach ($this->routes as $route) {
            if ($route['method'] === 'GET' && preg_match($route['regex'], $path)) {
                return true;
            }
        }

        return false;
    }

    private function compile(string $pattern): string
    {
        $parts = preg_split('/(\{[a-zA-Z_][a-zA-Z0-9_]*\})/', $pattern, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$pattern];
        $regex = '';

        foreach ($parts as $part) {
            if (preg_match('/^\{([a-zA-Z_][a-zA-Z0-9_]*)\}$/', $part, $m) === 1) {
                $regex .= '(?P<' . $m[1] . '>[^/]+)';
            } else {
                $regex .= preg_quote($part, '#');
            }
        }

        return '#^' . $regex . '$#';
    }
}
