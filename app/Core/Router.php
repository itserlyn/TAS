<?php
/**
 * Registers routes, matches requests, and builds URLs for named routes.
 */

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class Router
{
    /** @var array<int, array{method:string, pattern:string, regex:string, names:array, handler:callable|string|array, middleware:array, name:?string}> */
    private array $routes = [];

    public function get(string $pattern, callable|string|array $handler, array $middleware = [], ?string $name = null): void
    {
        $this->add('GET', $pattern, $handler, $middleware, $name);
    }

    public function post(string $pattern, callable|string|array $handler, array $middleware = [], ?string $name = null): void
    {
        $this->add('POST', $pattern, $handler, $middleware, $name);
    }

    public function put(string $pattern, callable|string|array $handler, array $middleware = [], ?string $name = null): void
    {
        $this->add('PUT', $pattern, $handler, $middleware, $name);
    }

    public function delete(string $pattern, callable|string|array $handler, array $middleware = [], ?string $name = null): void
    {
        $this->add('DELETE', $pattern, $handler, $middleware, $name);
    }

    public function dispatch(Request $request): Response
    {
        foreach ($this->routes as $route) {
            if ($route['method'] !== $request->method()) {
                continue;
            }

            if (preg_match($route['regex'], $request->path(), $matches) !== 1) {
                continue;
            }

            $parameters = [];
            foreach ($route['names'] as $name) {
                $parameters[$name] = rawurldecode($matches[$name]);
            }

            $routedRequest = $request->withRouteParameters($parameters);
            $destination = function (Request $currentRequest) use ($route, $parameters): Response {
                $handler = $route['handler'];
                if (is_string($handler) && str_contains($handler, '@')) {
                    [$controller, $method] = explode('@', $handler, 2);
                    $handler = [new $controller(), $method];
                } elseif (is_array($handler) && isset($handler[0], $handler[1]) && is_string($handler[0]) && !is_callable($handler)) {
                    $handler[0] = new $handler[0]();
                }

                if (!is_callable($handler)) {
                    throw new RuntimeException('The route handler is not callable.');
                }

                $result = $handler($currentRequest, ...array_values($parameters));
                if (!$result instanceof Response) {
                    throw new RuntimeException('A route handler must return a Response instance.');
                }

                return $result;
            };

            return (new Middleware())->run($route['middleware'], $routedRequest, $destination);
        }

        return Response::html(
            View::render('errors/404', ['pageTitle' => 'Page not found'], 'layouts/main'),
            404
        );
    }

    public function url(string $name, array $parameters = []): string
    {
        foreach ($this->routes as $route) {
            if ($route['name'] !== $name) {
                continue;
            }

            $path = preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', function (array $match) use ($parameters): string {
                if (!array_key_exists($match[1], $parameters)) {
                    throw new RuntimeException('Missing route parameter: ' . $match[1]);
                }

                return rawurlencode((string) $parameters[$match[1]]);
            }, $route['pattern']);

            return url((string) $path);
        }

        throw new RuntimeException('Named route not found: ' . $name);
    }

    private function add(string $method, string $pattern, callable|string|array $handler, array $middleware, ?string $name): void
    {
        $pattern = '/' . trim($pattern, '/');
        if ($pattern === '//') {
            $pattern = '/';
        }

        $names = [];
        $quoted = preg_quote($pattern, '~');
        $regex = preg_replace_callback('/\\\\\{([a-zA-Z_][a-zA-Z0-9_]*)\\\\\}/', function (array $match) use (&$names): string {
            $names[] = $match[1];
            return '(?P<' . $match[1] . '>[^/]+)';
        }, $quoted);

        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'regex' => '~^' . $regex . '/?$~',
            'names' => $names,
            'handler' => $handler,
            'middleware' => $middleware,
            'name' => $name,
        ];
    }
}
